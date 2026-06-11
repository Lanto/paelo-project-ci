<?php

namespace App\Services;

use App\Models\TrackRecord;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class XAPIService
{
    /**
     * Parse an xAPI statement from the request
     */
    public static function parseStatement($data) 
    {
        try {
            // If it's a JSON string, decode it
            if (is_string($data)) {
                $data = json_decode($data, true);
            }

            if (!is_array($data)) {
                throw new \Exception('Invalid statement format');
            }

            $statement = [
                'actor' => $data['actor'] ?? null,
                'verb' => $data['verb'] ?? null,
                'object' => $data['object'] ?? null,
                'result' => $data['result'] ?? null,
                'context' => $data['context'] ?? null,
                'timestamp' => $data['timestamp'] ?? Carbon::now()->toIso8601String(),
                'stored' => $data['stored'] ?? Carbon::now()->toIso8601String(),
            ];

            return $statement;
        } catch (\Exception $e) {
            Log::error('Error parsing xAPI statement: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Store xAPI statement to database
     */
    public static function storeStatement(TrackRecord $trackRecord, $statement)
    {
        try {
            $xapi_statements = $trackRecord->xapi_statements ?? '[]';
            
            if (is_string($xapi_statements)) {
                $xapi_statements = json_decode($xapi_statements, true);
            }

            if (!is_array($xapi_statements)) {
                $xapi_statements = [];
            }

            $xapi_statements[] = $statement;

            $trackRecord->xapi_statements = json_encode($xapi_statements);
            $trackRecord->save();

            return true;
        } catch (\Exception $e) {
            Log::error('Error storing xAPI statement: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Extract learning data from xAPI statement for track record
     */
    public static function extractLearningData($statement)
    {
        $data = [];

        // Extract score/result information
        if (isset($statement['result'])) {
            $result = $statement['result'];
            
            if (isset($result['score'])) {
                if (isset($result['score']['raw'])) {
                    $data['score_raw'] = $result['score']['raw'];
                }
                if (isset($result['score']['min'])) {
                    $data['score_min'] = $result['score']['min'];
                }
                if (isset($result['score']['max'])) {
                    $data['score_max'] = $result['score']['max'];
                }
                if (isset($result['score']['scaled'])) {
                    $data['score_scaled'] = $result['score']['scaled'];
                }
            }

            if (isset($result['completion'])) {
                $data['completion_status'] = $result['completion'] ? 'completed' : 'incomplete';
            }

            if (isset($result['success'])) {
                $data['success_status'] = $result['success'] ? 'passed' : 'failed';
            }

            if (isset($result['duration'])) {
                $data['session_time'] = $result['duration'];
            }

            if (isset($result['response'])) {
                $data['last_response'] = $result['response'];
            }
        }

        // Extract verb information
        if (isset($statement['verb'])) {
            $verb = $statement['verb'];
            if (isset($verb['id'])) {
                $data['verb'] = $verb['id'];
            }
            if (isset($verb['display'])) {
                $data['verb_display'] = $verb['display'];
            }
        }

        return $data;
    }

    /**
     * Get all statements for a track record
     */
    public static function getStatements(TrackRecord $trackRecord)
    {
        $statements = $trackRecord->xapi_statements ?? '[]';
        
        if (is_string($statements)) {
            $statements = json_decode($statements, true);
        }

        return $statements ? $statements : [];
    }

    /**
     * Get summary statistics from statements
     */
    public static function getStatementsSummary(TrackRecord $trackRecord)
    {
        $statements = self::getStatements($trackRecord);
        $summary = [
            'total_statements' => count($statements),
            'completed' => false,
            'passed' => false,
            'total_time_ms' => 0,
            'score_raw' => 0,
            'score_scaled' => 0,
            'last_activity' => null,
        ];

        // Count completion verbs - but only for course-level statements (not individual questions)
        $completion_count = 0;
        $passed_count = 0;
        
        // Get the main activity_id from scorm_data to identify course-level statements
        $scorm_data = json_decode($trackRecord->scorm_data, true);
        $main_activity_id = $scorm_data['xapi']['activity_id'] ?? null;

        foreach ($statements as $statement) {
            $verbId = $statement['verb']['id'] ?? null;
            
            // Determine if this statement is about the course (not a sub-activity/question)
            $objectId = $statement['object']['id'] ?? null;
            $objectType = $statement['object']['definition']['type'] ?? '';
            $isCourseLevel = ($objectId === $main_activity_id) 
                || str_contains($objectType, 'course')
                || str_contains($objectType, 'module')
                || $objectId === null;

            if (is_string($verbId) && $verbId !== '') {
                $verbIdLower = strtolower($verbId);
                if (str_contains($verbIdLower, 'completed')) {
                    // completed verb counts even at question level
                    $completion_count++;
                }
                if (str_contains($verbIdLower, 'passed') && $isCourseLevel) {
                    // passed verb only counts at course level
                    $passed_count++;
                }
                if (str_contains($verbIdLower, 'failed')) {
                    $passed_count = 0;
                }
            }

            if (isset($statement['result'])) {
                $result = $statement['result'];

                if (isset($result['completion']) && $result['completion']) {
                    $completion_count++;
                }

                if (isset($result['success']) && $result['success']) {
                    $passed_count++;
                }

                if (isset($result['duration'])) {
                    $duration_ms = self::parseISO8601Duration($result['duration']);
                    $summary['total_time_ms'] += $duration_ms;
                }

                if (isset($result['score'])) {
                    if (isset($result['score']['raw'])) {
                        $summary['score_raw'] = $result['score']['raw'];
                    }
                    if (isset($result['score']['scaled'])) {
                        $summary['score_scaled'] = $result['score']['scaled'];
                    }
                }
            }

            if (isset($statement['timestamp'])) {
                $summary['last_activity'] = $statement['timestamp'];
            }
        }

        // Only mark as completed if we have completion statements
        if ($completion_count >= 1) {
            $summary['completed'] = true;
        }

        // Only mark as passed if we have a passed verb AND (score >= 100% OR completion is also true)
        // This prevents marking as passed when only a single question is answered correctly
        if ($passed_count >= 1 && ($summary['score_scaled'] >= 1.0 || $summary['score_raw'] >= 100 || $completion_count >= 1)) {
            $summary['passed'] = true;
        }

        return $summary;
    }

    /**
     * Convert ISO 8601 duration to milliseconds
     * e.g. PT1H30M45S -> 5445000
     */
    public static function parseISO8601Duration($duration)
    {
        if (!preg_match('/^P(?:(\d+)Y)?(?:(\d+)M)?(?:(\d+)W)?(?:(\d+)D)?(?:T(?:(\d+)H)?(?:(\d+)M)?(?:(\d+(?:\.\d+)?)S)?)?$/i', $duration, $matches)) {
            return 0;
        }

        $years = intval($matches[1] ?? 0);
        $months = intval($matches[2] ?? 0);
        $weeks = intval($matches[3] ?? 0);
        $days = intval($matches[4] ?? 0);
        $hours = intval($matches[5] ?? 0);
        $minutes = intval($matches[6] ?? 0);
        $seconds = floatval($matches[7] ?? 0);

        // Approximation for years and months
        $totalSeconds = ($years * 365.25 * 24 * 3600) + 
                       ($months * 30.44 * 24 * 3600) + 
                       ($weeks * 7 * 24 * 3600) + 
                       ($days * 24 * 3600) + 
                       ($hours * 3600) + 
                       ($minutes * 60) + 
                       $seconds;

        return intval($totalSeconds * 1000); // Convert to milliseconds
    }

    /**
     * Check if a statement indicates successful completion
     */
    public static function isSuccessful($statement)
    {
        if (!isset($statement['result'])) {
            return false;
        }

        $result = $statement['result'];

        return (isset($result['success']) && $result['success']) ||
               (isset($result['completion']) && $result['completion']);
    }

    /**
     * Get statement count by verb
     */
    public static function getStatementCountByVerb(TrackRecord $trackRecord)
    {
        $statements = self::getStatements($trackRecord);
        $counts = [];

        foreach ($statements as $statement) {
            if (isset($statement['verb']['id'])) {
                $verb = $statement['verb']['id'];
                $counts[$verb] = ($counts[$verb] ?? 0) + 1;
            }
        }

        return $counts;
    }

    /**
     * Create a statement object from learner data
     */
    public static function createStatement($actor, $verb, $object, $result = null, $context = null)
    {
        return [
            'actor' => $actor,
            'verb' => $verb,
            'object' => $object,
            'result' => $result,
            'context' => $context,
            'timestamp' => Carbon::now()->toIso8601String(),
            'stored' => Carbon::now()->toIso8601String(),
        ];
    }

    /**
     * Format a score value from xAPI to percentage if needed
     */
    public static function formatScore($score, $maxScore = 100)
    {
        if ($maxScore == 0) {
            return 0;
        }

        return min(100, max(0, round(($score / $maxScore) * 100, 2)));
    }
}
