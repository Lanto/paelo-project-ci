<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\XAPIController;
use App\Models\TrackRecord;
use App\Services\XAPIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use function Pest\version;

class ScromController extends XAPIController
{
    private function findTrackRecordIncludingSession($track_record_id): ?TrackRecord
    {
        $id = intval($track_record_id);

        $track_record = TrackRecord::find($id);
        if ($track_record)
        {
            return $track_record;
        }

        if ($id < 0)
        {
            $sessionTrackRecords = session()->get('track_records', []);
            $maybe = $sessionTrackRecords[$id] ?? null;
            return $maybe instanceof TrackRecord ? $maybe : null;
        }

        return null;
    }
    /**
     * parse_manifest
     */
    public static function parse_manifest($manifest_path)
    {
        $manifest_web_path = ScromController::get_manifest_path($manifest_path);
        $manifest_path_dir = $manifest_web_path;
        $manifest_file_path = ScromController::resolve_package_path(rtrim($manifest_web_path, '/') . '/imsmanifest.xml');

        if (!file_exists($manifest_file_path)) 
        {
            // Fallback for xAPI/TinCan packages without imsmanifest.xml
            $xapi_launch_path = ScromController::get_xapi_launch_path($manifest_path_dir);
            if ($xapi_launch_path)
            {
                $xapi_package_data = ScromController::get_xapi_package_data($manifest_path_dir);
                return [
                    'title' => $xapi_package_data['title'] ?? __('app.xapi_package'),
                    'schema' => 'xAPI',
                    'schemaversion' => 'xAPI',
                    'version' => 2004,
                    'sco' => [
                        [
                            'id' => $xapi_package_data['activity_id'] ?? 'xapi-package',
                            'launch' => $xapi_launch_path,
                            'scormType' => 'sco',
                        ]
                    ],
                    'preview_image' => null,
                    'manifest_path' => $manifest_path_dir,
                    'xapi' => $xapi_package_data,
                ];
            }

            return ['error' => 'error_stay', 'message' => __('message.imsmanifest_xml_not_found')];
        }
    
        // Nettoyer le BOM UTF-8 et les caractères parasites avant la déclaration XML
        $xml_content = file_get_contents($manifest_file_path);
        $xml_content = preg_replace('/^\xEF\xBB\xBF/', '', $xml_content); // Remove UTF-8 BOM
        $xml_content = ltrim($xml_content); // Remove leading whitespace/newlines
        
        $xml = simplexml_load_string($xml_content);
        if (!$xml) {
            return ['error' => 'error_stay', 'message' => __('message.imsmanifest_xml_not_found')];
        }
        $ns = $xml->getNamespaces(true);
        
        if (!$xml->resources->resource)
        {
            return ['error' => 'error_stay', 'message' => __('message.imsmanifest_xml_sco_not_detected')];
        }
        
        $scorm_data = [];
        $scorm_data['title'] = (string) $xml->organizations->organization->title;
        $scorm_data['schema'] = (string) $xml->metadata->schema;
        $scorm_data['schemaversion'] = (string) $xml->metadata->schemaversion;
        $scorm_data['version'] = $scorm_data['schemaversion'] == "1.2" ? 1 : 2004;
        $files = [];
        $all_sco = [];
        foreach ($xml->resources->resource as $resource) 
        {
            $all_sco[] = [
                'id' => (string) $resource['identifier'],
                'launch' => (string) $resource['href'],
                'scormType' => (string) $resource['scormType']
            ];
            foreach ($resource->file as $file) 
            {
                $file_path = (string) $file['href'];
                if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $file_path)) 
                {
                    $files[] = $file_path;
                }
            }
        }

        // Si index.html est présent parmi les launchers, l'utiliser exclusivement
        $index_sco = array_filter($all_sco, function($sco) {
            return basename($sco['launch']) === 'index.html';
        });
        if (!empty($index_sco)) {
            $scorm_data['sco'] = [array_values($index_sco)[0]];
        } else {
            $scorm_data['sco'] = $all_sco;
        }
        $preview_image = $files[0] ?? null;
        if ($preview_image && strpos($preview_image, 'thumbnail') !== false) $preview_image = $preview_image;
        else $preview_image = null;
        $scorm_data['preview_image'] = $preview_image;
        $scorm_data['manifest_path'] = $manifest_path_dir;

        return $scorm_data;
    }
    
    /**
     * get_manifest_path
     */
    public static function get_manifest_path($manifest_path)
    {
        $manifest_path_real = ScromController::resolve_package_path($manifest_path);

        if (!file_exists($manifest_path_real))
        {
            if (str_starts_with($manifest_path_real, '/')) {
                $manifest_path_real = public_path(ltrim($manifest_path_real, '/'));
            } elseif (str_starts_with($manifest_path_real, 'storage/')) {
                $manifest_path_real = public_path($manifest_path_real);
            }
        }

        if (!file_exists($manifest_path_real))
        {
            $manifest_path_real = rtrim($manifest_path_real, '/');
        }

        if (file_exists($manifest_path_real))
        {
            foreach (File::allFiles($manifest_path_real) as $file)
            {
                if ($file->getFilename() === "imsmanifest.xml")
                {
                    $manifest_dir = $file->getPath();
                    $public_path = public_path();
                    if (str_starts_with($manifest_dir, $public_path)) {
                        return '/' . trim(str_replace($public_path, '', $manifest_dir), '/') . '/';
                    }
                    return '/' . ltrim($manifest_dir, '/') . '/';
                }
            }
        }

        $public_path = public_path();
        if (str_starts_with($manifest_path_real, $public_path)) {
            return '/' . trim(str_replace($public_path, '', $manifest_path_real), '/') . '/';
        }
        if (str_starts_with($manifest_path_real, '/storage/')) {
            return $manifest_path_real;
        }
        if (str_starts_with($manifest_path_real, 'storage/')) {
            return '/' . ltrim($manifest_path_real, '/');
        }

        return $manifest_path;
    }

    /**
     * Resolve a storage or URL path to a real filesystem path
     */
    public static function resolve_package_path($path)
    {
        if (!$path)
        {
            return $path;
        }

        $path = trim($path);

        // If the path starts with http or https, only keep the path portion
        if (preg_match('/^https?:\/\//', $path))
        {
            $path = parse_url($path, PHP_URL_PATH) ?: $path;
        }

        // If the path is a storage URL, convert it to the public filesystem path
        if (str_starts_with($path, '/storage/'))
        {
            return public_path(ltrim($path, '/'));
        }

        if (str_starts_with($path, 'storage/'))
        {
            return public_path($path);
        }

        return $path;
    }

    /**
 * Detect xAPI/TinCan launch path from a package folder
 */
public static function get_xapi_launch_path($package_path)
{
    $package_path_real = ScromController::resolve_package_path($package_path);
    if (!file_exists($package_path_real)) {
        return false;
    }

    // Normaliser le chemin de base : supprimer les slashes de fin pour éviter les problèmes de concaténation
    $base_path = rtrim($package_path_real, '/\\');

    $candidates = [
        'index_lms.html',
        'story.html',
        'story_content/story_html5.html',
        'html5/story_html5.html',
        'index.html',
        'launch.html',
    ];

    foreach (File::allFiles($package_path_real) as $file)
    {
        $pathname = $file->getPathname();
        
        // Supprimer le chemin de base avec les deux types de séparateurs possibles
        $relative = str_replace([$base_path . '/', $base_path . '\\'], '', $pathname);
        
        // Normaliser les séparateurs vers des slashes avant et supprimer les slashes en tête
        $relative = str_replace('\\', '/', $relative);
        $relative = ltrim($relative, '/');
        
        foreach ($candidates as $candidate)
        {
            if (stripos($relative, $candidate) !== false)
            {
                return $relative; // Retourne un chemin relatif propre : "index_lms.html"
            }
        }
    }

    return false;
}

    /**
     * Read xAPI metadata from tincan.xml when available.
     */
    public static function get_xapi_package_data($package_path)
    {
        $package_path_real = ScromController::resolve_package_path($package_path);
        $tincan_path = rtrim($package_path_real, '/\\') . DIRECTORY_SEPARATOR . 'tincan.xml';

        if (!file_exists($tincan_path))
        {
            return [];
        }

        try
        {
            $xml = simplexml_load_file($tincan_path);

            if (!$xml)
            {
                return [];
            }

            $xml->registerXPathNamespace('tc', 'http://projecttincan.com/tincan.xsd');
            $activity = $xml->xpath('//tc:activity[tc:launch][1]');

            if (!$activity || !isset($activity[0]))
            {
                return [];
            }

            $activity = $activity[0];

            return [
                'activity_id' => trim((string) $activity['id']),
                'title' => trim((string) ($activity->name ?? '')),
                'launch' => trim((string) ($activity->launch ?? '')),
            ];
        }
        catch (\Throwable $e)
        {
            Log::warning('Unable to parse tincan.xml: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * get_data_path
     */
    public static function get_data_path($data_path)
    {
        if (strpos($data_path, '/scorms/') !== false && str_ends_with($data_path, '.zip'))
        {
            $data_path = str_replace('/scorms/', '/directories/', $data_path);
            $data_path = substr($data_path, 0, -4);
            $data_path .= "/";

            return $data_path;
        }

        return false;
    }

    /**
     * get_scorm_data
     */
    public static function get_scorm_data($scorm_manifest, $track_record)
    {
        $scorm_data = $track_record->scorm_data;
        if (!$scorm_data)
        {
            $version = $scorm_manifest['version'];
            $scorm_data = [];

            $user_id = $track_record->user_training->user->id;
            $user_name = $track_record->user_training->user->fname . ' ' . $track_record->user_training->user->lname;

            // SCORM 1.2
            if ($version == 1)
            {
                $scorm_data["cmi"] = [
                    "cmi.core.student_id" => $user_id, // ID unique de l’apprenant
                    "cmi.core.student_name" => $user_name, // Nom de l’apprenant
                    "cmi.core.lesson_location" => "", // Dernière position visitée
                    "cmi.core.lesson_status" => "", // Statut du module (passed, completed, failed, incomplete, browsed, not attempted)
                    "cmi.core.score.raw" => "", // Score brut de l’apprenant
                    "cmi.core.score.min" => "", // Score minimum requis
                    "cmi.core.score.max" => "", // Score maximum possible
                    "cmi.core.total_time" => "", // Temps total passé dans le module
                    "cmi.core.session_time" => "", // Temps de session actuel
                    "cmi.core.exit" => "", // Mode de sortie (logout, suspend, normal)
                    "cmi.suspend_data" => "", // Données stockées pour reprise
                    "cmi.launch_data" => "", // Données envoyées par le LMS au lancement
                    "cmi.interactions._count" => "", // Nombre d'interactions enregistrées
                    "cmi.interactions.n.id" => "", // ID de la question
                    "cmi.interactions.n.type" => "", // Type de question (true-false, choice, fill-in, etc.)
                    "cmi.interactions.n.student_response" => "", // Réponse de l'utilisateur
                    "cmi.interactions.n.result" => "", // Résultat (correct, wrong, % de réussite)
                ];
                $scorm_data["adl"] = [];
            }
            
            // SCORM 2004
            if ($version == 2004)
            {
                $scorm_data["cmi"] = [
                    "cmi.learner_id" => $user_id, // ID unique de l’apprenant
                    "cmi.learner_name" => $user_name, // Nom de l’apprenant
                    "cmi.location" => "", // Dernière position visitée
                    "cmi.completion_status" => "", // Statut du module (passed, completed, failed, incomplete, unknown)
                    "cmi.success_status" => "", // Succès (passed, failed, unknown)
                    "cmi.score.raw" => "", // Score brut
                    "cmi.score.min" => "", // Score minimum
                    "cmi.score.max" => "", // Score maximum
                    "cmi.score.scaled" => "", // Score entre 0 et 1
                    "cmi.total_time" => "", // Temps total passé
                    "cmi.session_time" => "", // Temps de session
                    "cmi.exit" => "", // Mode de sortie (time-out, suspend, logout, normal)
                    "cmi.suspend_data" => "", // Données stockées pour reprise
                    "cmi.interactions._count" => "", // Nombre d'interactions enregistrées
                    "cmi.interactions.n.id" => "", // ID de la question
                    "cmi.interactions.n.type" => "", // Type de question (true-false, choice, fill-in, etc.)
                    "cmi.interactions.n.timestamp" => "", // Date de l'interaction
                    "cmi.interactions.n.correct_responses._count" => "", // Nombre de réponses correctes
                    "cmi.interactions.n.correct_responses.n.pattern" => "", // Réponse correcte attendue
                    "cmi.interactions.n.learner_response" => "", // Réponse de l'apprenant
                    "cmi.interactions.n.result" => "", // Résultat (correct, incorrect, neutral, % de réussite)
                    "cmi.interactions.n.latency" => "", // Temps de réponse (PT5S)
                ];

                $scorm_data["adl"] = [
                    "adl.nav.request" => "", // Détermine l’action de navigation demandée (continue, previous, choice, exit, exitAll, suspendAll, abandon, abandonAll, _none_).
                    "adl.nav.request_valid.continue" => "", // Indique si la navigation vers l’élément suivant (continue) est valide.
                    "adl.nav.request_valid.previous" => "", // Indique si la navigation vers l’élément précédent (previous) est valide.
                    "adl.nav.request_valid.choice" => "", // Liste des identifiants des éléments vers lesquels l’utilisateur peut naviguer directement.
                    "adl.nav.request_valid.jump" => "", // Liste des identifiants vers lesquels un jump est possible.
                    "adl.nav.request_valid.exit" => "", // Indique si un exit du module est possible.
                    "adl.nav.request_valid.exitAll" => "", // Indique si un exitAll (sortie de tout le cours) est possible.
                    "adl.nav.request_valid.suspendAll" => "", // Indique si suspendAll (pause et sauvegarde de session) est possible.
                    "adl.nav.request_valid.abandon" => "", // Indique si abandon (quitter ce SCO) est possible.
                    "adl.nav.request_valid.abandonAll" => "", // Indique si abandonAll (quitter tout le module) est possible.
                ];
            }

            $scorm_data = json_encode($scorm_data);
        }
        else
        {
            $scorm_data = json_decode($scorm_data, true);

            // --- DÉBUT DE LA CORRECTION ---
            // Si json_decode échoue ou renvoie null, on initialise un tableau vide pour éviter l'erreur
            if (!is_array($scorm_data)) {
                $scorm_data = [];
            }

            if (!array_key_exists("cmi", $scorm_data)) {
                $new_scorm_data = [
                    "cmi" => $scorm_data,
                    "adl" => []
                ];
                
                $scorm_data = json_encode($new_scorm_data);

                $track_record->scorm_data = $scorm_data;
                $track_record->save();
            }
            // --- FIN DE LA CORRECTION ---
            
            // S'assurer que la variable finale est bien une chaîne JSON avant les str_replace
            if (is_array($scorm_data)) {
                $scorm_data = json_encode($scorm_data);
            }
        }

        $scorm_data = str_replace("'", "\'", $scorm_data);
        $scorm_data = str_replace('\"', '', $scorm_data);

        return $scorm_data;
    }

    /**
     * Build a standard xAPI launch context for Articulate/Rise packages.
     */
    public static function get_xapi_launch_context(TrackRecord $track_record, array $scorm_manifest)
    {
        $user = $track_record->user_training->user;
        $actor = [
            'objectType' => 'Agent',
            'name' => trim(($user->fname ?? '') . ' ' . ($user->lname ?? '')),
            'mbox' => 'mailto:' . ($user->email ?? ('user-' . $user->id . '@paelo.local')),
        ];

        $scorm_data = json_decode($track_record->scorm_data, true);
        if (!is_array($scorm_data))
        {
            $scorm_data = [];
        }

        if (!isset($scorm_data['xapi']) || !is_array($scorm_data['xapi']))
        {
            $scorm_data['xapi'] = [];
        }

        if (empty($scorm_data['xapi']['registration']))
        {
            $scorm_data['xapi']['registration'] = (string) Str::uuid();
        }

        $activityId = $scorm_data['xapi']['activity_id']
            ?? $scorm_manifest['xapi']['activity_id']
            ?? ($scorm_manifest['sco'][0]['id'] ?? ('paelo-track-record-' . $track_record->id));

        $scorm_data['xapi']['activity_id'] = $activityId;

        $encodedScormData = json_encode($scorm_data);
        if ($track_record->scorm_data !== $encodedScormData)
        {
            $track_record->scorm_data = $encodedScormData;
            self::persistTrackRecordState($track_record);
        }

        $token = hash_hmac('sha256', 'xapi-launch|' . $track_record->id, (string) config('app.key'));

        return [
            'track_record_id' => $track_record->id,
            'endpoint' => rtrim(route('track-record.xapi.lrs.root'), '/') . '/',
            'auth' => 'Basic ' . base64_encode($track_record->id . ':' . $token),
            'actor' => json_encode($actor, JSON_UNESCAPED_SLASHES),
            'registration' => $scorm_data['xapi']['registration'],
            'activity_id' => $activityId,
        ];
    }

    /**
     * store
     */
    public function store(Request $request)
    {
        $request_data = $request->all();
        $track_record_id = $request_data["_id"];
        unset($request_data["_id"]);
        unset($request_data["_token"]);

        if ($track_record_id < 0)
        {
            return true;
        }
        
        $track_record = TrackRecord::find($track_record_id);
        $scorm_data = json_decode($track_record->scorm_data, true);
        
        foreach($request_data as $key => $val)
        {
            if (strpos($key, "cmi.") === 0)
            {
                $scorm_data["cmi"][$key] = $val;
            }
            if (strpos($key, "adl.") === 0)
            {
                $scorm_data["adl"][$key] = $val;
            }

            if ($key == "cmi.core.total_time" || $key == "cmi.total_time")
            {
                $session_time = 0;
                $total_time = 0;

                if ($key == "cmi.core.total_time")
                {
                    $session_time = isset($scorm_data["cmi"]["cmi.core.session_time"]) 
                        ? $this->scormTimeToSecondsWithMilliseconds($scorm_data["cmi"]["cmi.core.session_time"])
                        : 0;
                    $total_time = isset($scorm_data["cmi"]["cmi.core.total_time"])
                        ? $this->scormTimeToSeconds($scorm_data["cmi"]["cmi.core.total_time"])
                        : 0;
                }
                if ($key == "cmi.total_time")
                {
                    $session_time = isset($scorm_data["cmi"]["cmi.session_time"])
                        ? $this->scorm2004TimeToSecondsWithMilliseconds($scorm_data["cmi"]["cmi.session_time"])
                        : 0;
                    $total_time = isset($scorm_data["cmi"]["cmi.total_time"])
                        ? $this->scormTimeToSeconds($scorm_data["cmi"]["cmi.total_time"])
                        : 0;
                }
                $total_time += $session_time;
                $total_time = $this->secondsToScormTimeWithMilliseconds($total_time);
                $request_data[$key] = $total_time;
                $scorm_data["cmi"][$key] = $total_time;
            }
        }
        $scorm_data = json_encode($scorm_data);
        $track_record->scorm_data = $scorm_data;
        $track_record->save();
        
        echo json_encode($request_data);
    }

    // scormTimeToSeconds
    public function scormTimeToSeconds($scormTime) 
    {
        // Vérifie si le format est correct
        if (!preg_match('/^(\d{2,4}):(\d{2}):(\d{2})(\.\d+)?$/', $scormTime, $matches)) 
        {
            return false; // Format invalide
        }
    
        $hours = intval($matches[1]); // Les heures (peuvent être 2, 3 ou 4 chiffres)
        $minutes = intval($matches[2]); // Les minutes
        $seconds = intval($matches[3]); // Les secondes
    
        return ($hours * 3600) + ($minutes * 60) + $seconds;
    }

    // scormTimeToSecondsWithMilliseconds
    public function scormTimeToSecondsWithMilliseconds($scormTime) 
    {
        if (!preg_match('/^(\d{2,4}):(\d{2}):(\d{2})(\.(\d{1,2}))?$/', $scormTime, $matches)) 
        {
            return false;
        }
    
        $hours = intval($matches[1]);
        $minutes = intval($matches[2]);
        $seconds = intval($matches[3]);
        $milliseconds = isset($matches[5]) ? intval($matches[5]) / 100 : 0; // Converti .CC en fraction de seconde
    
        return ($hours * 3600) + ($minutes * 60) + $seconds + $milliseconds;
    }

    // secondsToScormTime
    public function secondsToScormTime($seconds) {

        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $seconds = $seconds % 60;
    
        // Format SCORM avec 4 chiffres pour les heures
        return sprintf("%04d:%02d:%02d", $hours, $minutes, $seconds);
    }

    // secondsToScormTimeWithMilliseconds    
    public function secondsToScormTimeWithMilliseconds($seconds) 
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $sec = floor($seconds % 60);
        $milliseconds = round(($seconds - floor($seconds)) * 100); // Convertit la fraction en .CC
    
        return sprintf("%04d:%02d:%02d.%02d", $hours, $minutes, $sec, $milliseconds);
    }

    // secondsToScorm2004Time
    public function secondsToScorm2004Time($seconds) 
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $sec = $seconds % 60;
    
        return sprintf("PT%01dH%02dM%02dS", $hours, $minutes, $sec);
    }

    // secondsToScorm2004TimeWithMilliseconds
    public function secondsToScorm2004TimeWithMilliseconds($seconds) 
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $sec = floor($seconds % 60);
        $milliseconds = round(($seconds - floor($seconds)) * 1000); // Convertit la fraction en millisecondes
    
        return sprintf("PT%01dH%02dM%02d.%03dS", $hours, $minutes, $sec, $milliseconds);
    }

    // scorm2004TimeToSeconds
    public function scorm2004TimeToSeconds($scormTime) 
    {
        // Vérifie si le format SCORM 2004 est valide
        if (!preg_match('/PT((\d+)H)?((\d+)M)?((\d+)(\.\d+)?S)?/', $scormTime, $matches)) 
        {
            return false; // Format invalide
        }
    
        $hours = isset($matches[2]) ? intval($matches[2]) : 0;
        $minutes = isset($matches[4]) ? intval($matches[4]) : 0;
        $seconds = isset($matches[6]) ? floatval($matches[6]) : 0;
    
        return ($hours * 3600) + ($minutes * 60) + $seconds;
    }

    // scorm2004TimeToSecondsWithMilliseconds
    public function scorm2004TimeToSecondsWithMilliseconds($scormTime) 
    {
        if (!preg_match('/PT((\d+)H)?((\d+)M)?((\d+)(\.\d+)?S)?/', $scormTime, $matches)) 
        {
            return false;
        }
    
        $hours = isset($matches[2]) ? intval($matches[2]) : 0;
        $minutes = isset($matches[4]) ? intval($matches[4]) : 0;
        $seconds = isset($matches[6]) ? floatval($matches[6]) : 0;
    
        return ($hours * 3600) + ($minutes * 60) + $seconds;
    }

    /**
     * ========== xAPI METHODS ==========
     * Handle xAPI (TinCan) SCORM format
     */

    /**
     * Store an xAPI statement
     * POST /scrom/xapi/statement
     */
    public function storeXAPIStatement(Request $request)
    {
        try {
            Log::info('storeXAPIStatement called');
            $track_record_id = $request->input('track_record_id');
            $statement = $request->input('statement');
            
            Log::info('storeXAPIStatement: track_record_id=' . ($track_record_id ?? 'null') . ', statement verb=' . ($statement['verb']['id'] ?? 'null'));
            
            if (!$track_record_id || $track_record_id < 0) {
                Log::warning('storeXAPIStatement: Invalid track record ID');
                return response()->json(['success' => false, 'error' => 'Invalid track record ID'], 400);
            }

            $track_record = TrackRecord::find($track_record_id);
            if (!$track_record) {
                return response()->json(['success' => false, 'error' => 'Track record not found'], 404);
            }

            // Get the statement from request
            $statement_data = $request->input('statement');
            if (!$statement_data) {
                return response()->json(['success' => false, 'error' => 'No statement provided'], 400);
            }

            // Parse and store the statement
            $statement = XAPIService::parseStatement($statement_data);
            if (!$statement) {
                return response()->json(['success' => false, 'error' => 'Invalid statement format'], 400);
            }

            // Store the statement in database
            XAPIService::storeStatement($track_record, $statement);

            // Extract and update learning data
            $learning_data = XAPIService::extractLearningData($statement);
            $this->updateTrackRecordFromXAPI($track_record, $learning_data);

            // Update last activity
            $track_record->xapi_last_activity = now();
            $track_record->save();

            return response()->json(['success' => true, 'message' => 'Statement stored successfully']);
        } catch (\Exception $e) {
            Log::error('Error storing xAPI statement: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => 'Server error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get all xAPI statements for a track record
     * GET /scrom/xapi/statements/{track_record_id}
     */
    public function getXAPIStatements($track_record_id)
    {
        try {
            $track_record = $this->findTrackRecordIncludingSession($track_record_id);
            if (!$track_record) {
                return response()->json(['success' => false, 'error' => 'Track record not found'], 404);
            }

            $statements = XAPIService::getStatements($track_record);
            $summary = XAPIService::getStatementsSummary($track_record);

            return response()->json([
                'success' => true,
                'statements' => $statements,
                'summary' => $summary,
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting xAPI statements: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => 'Server error'], 500);
        }
    }

    /**
     * Initialize xAPI data for a track record
     * Called when loading a SCORM xAPI package
     */
    public function initializeXAPI(Request $request)
    {
        try {
            Log::info('initializeXAPI called');
            $track_record_id = $request->input('track_record_id');
            $scorm_manifest = $request->input('manifest');
            
            Log::info('initializeXAPI: track_record_id=' . ($track_record_id ?? 'null') . ', manifest=' . (is_array($scorm_manifest) ? 'array' : 'null'));
            
            if (!$track_record_id || $track_record_id < 0) {
                Log::warning('initializeXAPI: Invalid track record ID');
                return response()->json(['success' => false, 'error' => 'Invalid track record ID'], 400);
            }

            $track_record = TrackRecord::find($track_record_id);
            if (!$track_record) {
                return response()->json(['success' => false, 'error' => 'Track record not found'], 404);
            }

            $user = $track_record->user_training->user;
            $manifest = $request->input('manifest') ?? [];
            $xapi_data = self::get_xapi_launch_context($track_record, is_array($manifest) ? $manifest : []);
            $actor = json_decode($xapi_data['actor'], true) ?? [];

            $track_record->xapi_statements = json_encode([]);
            $track_record->xapi_standard = 'xAPI';
            $track_record->xapi_actor_id = $user->id;
            $track_record->save();

            return response()->json([
                'success' => true,
                'actor' => $actor,
                'registration' => $xapi_data['registration'],
                'message' => 'xAPI initialized successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error initializing xAPI: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => 'Server error'], 500);
        }
    }

    /**
     * Record a completion statement (common xAPI verb)
     * POST /scrom/xapi/completed
     */
    /**
     * Record a completion statement (common xAPI verb)
     * CORRECTION : Ne plus forcer 'success' => true par défaut
     */
    public function recordCompletion(Request $request)
    {
        try {
            $track_record_id = $request->input('track_record_id');
            $object = $request->input('object') ?? [];
            $result = $request->input('result') ?? [];

            if (!$track_record_id || $track_record_id < 0) {
                return response()->json(['success' => false, 'error' => 'Invalid track record ID'], 400);
            }

            $track_record = TrackRecord::find($track_record_id);
            if (!$track_record) {
                return response()->json(['success' => false, 'error' => 'Track record not found'], 404);
            }

            $actor = json_decode($track_record->xapi_statements, true)[0]['actor'] ?? [];
            if (empty($actor)) {
                $user = $track_record->user_training->user;
                $actor = [
                    'objectType' => 'Agent',
                    'mbox' => 'mailto:' . ($user->email ?? 'unknown@example.com'),
                    'name' => $user->fname . ' ' . $user->lname,
                ];
            }

            // CORRECTION : On ne force plus 'success' => true. On utilise ce que le module envoie, 
            // ou on met des valeurs neutres si rien n'est fourni.
            $default_result = [
                'completion' => true,
                'duration' => 'PT' . $this->secondsToScorm2004Time($track_record->duration ?? 0),
            ];
            
            // Si le module n'envoie pas de score, on ne prétend pas qu'il a réussi
            $final_result = array_merge($default_result, $result);

            $statement = XAPIService::createStatement(
                actor: $actor,
                verb: [
                    'id' => 'http://adlnet.gov/expapi/verbs/completed',
                    'display' => ['en-US' => 'completed'],
                ],
                object: $object ?: [
                    'id' => url('/') . '/scrom/' . $track_record->id,
                    'objectType' => 'Activity',
                    'definition' => [
                        'name' => ['en-US' => $track_record->task_title ?? 'SCORM Module'],
                        'description' => ['en-US' => 'SCORM xAPI Module'],
                    ],
                ],
                result: $final_result
            );

            XAPIService::storeStatement($track_record, $statement);
            
            // On réévalue l'état après l'ajout de cette statement
            $learning_data = XAPIService::extractLearningData($statement);
            $this->updateTrackRecordFromXAPI($track_record, $learning_data);

            $track_record->xapi_last_activity = now();
            $track_record->save();

            return response()->json([
                'success' => true,
                'statement' => $statement,
                'message' => 'Completion recorded successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error recording completion: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => 'Server error'], 500);
        }
    }

    /**
     * Update track record from extracted xAPI learning data
     * CORRECTION FINALE : Alignement avec XAPIService::extractLearningData et gestion stricte des tentatives
     */
    private function updateTrackRecordFromXAPI(TrackRecord $track_record, $learning_data)
    {
        try {
            $scorm_data = json_decode($track_record->scorm_data, true) ?? [];
            if (!isset($scorm_data['cmi'])) {
                $scorm_data['cmi'] = [];
            }

            $version = $track_record->xapi_standard === 'SCORM2004' ? 2004 : 1;
            
            // 1. Récupération des données (Notez l'utilisation de 'verb' et non 'verb_id')
            $score_scaled = $learning_data['score_scaled'] ?? null;
            $score_raw = $learning_data['score_raw'] ?? null;
            $score_max = $learning_data['score_max'] ?? 100;
            $score_min = $learning_data['score_min'] ?? 0;
            $success_status = $learning_data['success_status'] ?? null;
            $completion_status = $learning_data['completion_status'] ?? '';
            $verb = $learning_data['verb'] ?? ''; // ✅ CORRECTION ICI

            // 2. DÉTECTION NOUVELLE TENTATIVE (Reset)
            // Quand l'utilisateur clique sur "Réessayer", le module envoie le verbe "attempted"
            if ($verb === 'http://adlnet.gov/expapi/verbs/attempted') {
                Log::info('[xAPI] Nouvelle tentative détectée (attempted). Réinitialisation de l\'état.');
                $scorm_data['last_known_score_scaled'] = null;
                $scorm_data['calculated_score_percentage'] = 0;
                $scorm_data['can_submit'] = false;
                $scorm_data['cmi']['cmi.core.lesson_status'] = 'unknown';
                $scorm_data['cmi']['cmi.completion_status'] = 'unknown';
                $scorm_data['cmi']['cmi.success_status'] = 'unknown';
                $track_record->answer_points = -1; // Réinitialisation du flag de validation
            }

            // 3. MÉMOIRE DU SCORE
            $last_known_score_scaled = $scorm_data['last_known_score_scaled'] ?? null;
            if ($score_scaled !== null && is_numeric($score_scaled)) {
                $last_known_score_scaled = (float) $score_scaled;
            }
            $scorm_data['last_known_score_scaled'] = $last_known_score_scaled;

            // 4. Calcul du score
            $has_score_in_this_statement = ($score_scaled !== null || $score_raw !== null);
            $calculated_score = 0.0;
            
            if ($has_score_in_this_statement) {
                if ($score_scaled !== null && is_numeric($score_scaled)) {
                    $calculated_score = max(0.0, min(1.0, (float) $score_scaled));
                } elseif ($score_raw !== null && is_numeric($score_raw)) {
                    $raw = (float) $score_raw;
                    $min = (float) ($score_min ?? 0);
                    $max = (float) ($score_max ?? 100);
                    
                    if ($max > $min) {
                        $calculated_score = max(0.0, min(1.0, ($raw - $min) / ($max - $min)));
                    }
                }
            } else {
                $calculated_score = $last_known_score_scaled ?? 0.0;
            }

            $scorm_data['calculated_score_percentage'] = round($calculated_score * 100, 2);
            $scorm_data['can_submit'] = false; // Sécurité par défaut

            // 5. Détermination du seuil requis
            $required_score = $track_record->passing_score ?? 0.8;

            // 6. LOGIQUE DE VALIDATION
            $is_completed = in_array($completion_status, ['completed', 'passed']);
            
            if ($success_status === 'failed') {
                $scorm_data['can_submit'] = false;
                Log::info('[xAPI] Échec explicite détecté. can_submit = false. Score: ' . $scorm_data['calculated_score_percentage'] . '%');
            } else {
                $score_condition_met = false;
                $score_to_check = $calculated_score;

                if ($score_to_check === 0.0 && !$has_score_in_this_statement && $last_known_score_scaled === null) {
                    // CAS 01 : Contenu sans score (Vidéo, PDF)
                    if ($is_completed) {
                        $score_condition_met = true;
                    }
                } else {
                    // CAS 02 & 03 : Un score existe
                    if ($required_score <= 0) {
                        // Cas 03 : Pas de score requis
                        if ($is_completed) {
                            $score_condition_met = true;
                        }
                    } else {
                        // Cas 02 : Score requis (ex: 80%) avec tolérance flottante
                        $score_rounded = round($score_to_check, 2);
                        $required_rounded = round($required_score, 2);
                        
                        if ($score_rounded >= $required_rounded && $is_completed) {
                            $score_condition_met = true;
                        }
                    }
                }

                if ($score_condition_met) {
                    $scorm_data['can_submit'] = true;
                    Log::info('[xAPI] Conditions de réussite remplies ! can_submit = true. Score: ' . $scorm_data['calculated_score_percentage'] . '%');
                    
                    if ($track_record->answer_points == -1) {
                        $track_record->answer_points = $track_record->task_id;
                    }
                } else {
                    Log::info('[xAPI] Conditions non remplies. can_submit = false. Score: ' . $scorm_data['calculated_score_percentage'] . '% / Requis: ' . ($required_rounded ?? $required_score) . '. Completed: ' . ($is_completed ? 'oui' : 'non'));
                }
            }

            // 7. Mise à jour des champs SCORM standards
            if ($score_raw !== null) {
                if ($version == 1) {
                    $scorm_data['cmi']['cmi.core.score.raw'] = $score_raw;
                    $scorm_data['cmi']['cmi.core.score.max'] = $score_max;
                } else {
                    $scorm_data['cmi']['cmi.score.raw'] = $score_raw;
                    $scorm_data['cmi']['cmi.score.scaled'] = $score_scaled ?? $calculated_score;
                }
            }

            if ($is_completed) {
                if ($version == 1) {
                    $scorm_data['cmi']['cmi.core.lesson_status'] = $completion_status;
                } else {
                    $scorm_data['cmi']['cmi.completion_status'] = $completion_status;
                }
            }

            if ($success_status !== null && $version == 2004) {
                $scorm_data['cmi']['cmi.success_status'] = $success_status;
            }

            if (isset($learning_data['session_time'])) {
                if ($version == 1) {
                    $scorm_data['cmi']['cmi.core.session_time'] = $learning_data['session_time'];
                } else {
                    $scorm_data['cmi']['cmi.session_time'] = $learning_data['session_time'];
                }
            }

            $track_record->scorm_data = json_encode($scorm_data);
            $track_record->save();
            
        } catch (\Exception $e) {
            Log::error('Error updating track record from xAPI: ' . $e->getMessage());
        }
    }

    /**
     * Get xAPI statements summary with statistics
     * GET /scrom/xapi/summary/{track_record_id}
     */
    public function getXAPISummary($track_record_id)
    {
        try {
            Log::info('getXAPISummary called with track_record_id: ' . $track_record_id);
            
            $track_record = $this->findTrackRecordIncludingSession($track_record_id);
            
            if (!$track_record) {
                $track_record = TrackRecord::find($track_record_id);
                if (!$track_record) {
                    return response()->json([
                        'success' => true,
                        'summary' => [
                            'total_statements' => 0,
                            'completed' => false,
                            'passed' => false,
                            'total_time_ms' => 0,
                            'score_raw' => 0,
                            'score_scaled' => 0,
                            'last_activity' => null,
                            'can_submit' => false, // Ajouté
                            'calculated_score_percentage' => 0, // Ajouté
                        ],
                        'verb_counts' => [],
                    ]);
                }
            }

            $summary = XAPIService::getStatementsSummary($track_record);
            $verb_counts = XAPIService::getStatementCountByVerb($track_record);
            
            // Récupérer les flags calculés dynamiquement par updateTrackRecordFromXAPI
            $scorm_data = json_decode($track_record->scorm_data, true) ?? [];

            return response()->json([
                'success' => true,
                'summary' => array_merge($summary, [
                    'can_submit' => $scorm_data['can_submit'] ?? false,
                    'calculated_score_percentage' => $scorm_data['calculated_score_percentage'] ?? 0,
                ]),
                'verb_counts' => $verb_counts,
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting xAPI summary: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => true,
                'summary' => [
                    'total_statements' => 0,
                    'completed' => false,
                    'passed' => false,
                    'total_time_ms' => 0,
                    'score_raw' => 0,
                    'score_scaled' => 0,
                    'last_activity' => null,
                    'can_submit' => false,
                    'calculated_score_percentage' => 0,
                ],
                'verb_counts' => [],
            ]);
        }
    }

    public function lrsRoot()
    {
        return response()->json(['version' => ['1.0.3']])
            ->header('X-Experience-API-Version', '1.0.3');
    }

    public function lrsStatements(Request $request)
    {
        Log::info('LRS Statements: method=' . $request->method() . ', path=' . $request->path());
        
        $track_record = $this->resolveLrsTrackRecord($request);
        if (!$track_record)
        {
            // For GET requests without auth, return empty statements (EasyGenerator "ping" check)
            if ($request->isMethod('get'))
            {
                Log::info('LRS Statements: GET without auth - returning empty statements (LRS availability check)');
                return response()->json([
                    'statements' => [],
                    'more' => '',
                ])->header('X-Experience-API-Version', '1.0.3');
            }
            
            Log::warning('LRS Statements: Unauthorized - no track_record resolved');
            return response()->json(['error' => 'Unauthorized'], 401)
                ->header('X-Experience-API-Version', '1.0.3');
        }

        Log::info('LRS Statements: track_record_id=' . $track_record->id . ', method=' . $request->method());

        if ($request->isMethod('get'))
        {
            return response()->json([
                'statements' => XAPIService::getStatements($track_record),
                'more' => '',
            ])->header('X-Experience-API-Version', '1.0.3');
        }

        $payload = json_decode($request->getContent(), true);
        $statements = isset($payload[0]) ? $payload : [$payload];

        foreach ($statements as $statement)
        {
            if (!is_array($statement))
            {
                continue;
            }

            if (empty($statement['id']))
            {
                $statement['id'] = (string) Str::uuid();
            }

            XAPIService::storeStatement($track_record, $statement);
            $learning_data = XAPIService::extractLearningData($statement);
            $this->updateTrackRecordFromXAPI($track_record, $learning_data);

            $verbId = $statement['verb']['id'] ?? null;
            if (is_string($verbId) && $verbId !== '')
            {
                Log::info('LRS Statements STORE: track_record_id=' . $track_record->id . ', verb=' . $verbId);
            }
        }

        $track_record->xapi_last_activity = now();
        self::persistTrackRecordState($track_record);

        return response('', 204)->header('X-Experience-API-Version', '1.0.3');
    }

    public function lrsState(Request $request)
    {
        Log::info('LRS State method called: method=' . $request->method() . ', path=' . $request->path());
        
        $track_record = $this->resolveLrsTrackRecord($request);
        if (!$track_record)
        {
            Log::warning('LRS State: Unauthorized access attempt');
            return response()->json(['error' => 'Unauthorized'], 401)
                ->header('X-Experience-API-Version', '1.0.3');
        }

        $stateId = (string) $request->query('stateId', '');
        $activityId = (string) ($request->query('activityId') ?? $request->query('activity_id') ?? '');
        $registration = (string) $request->query('registration', '');
        $agent = $this->parseXapiAgent($request->query('agent'));

        // Some players always send agent; some don't. Use a stable fallback to avoid key mismatches.
        if (!$agent)
        {
            $user = $track_record->user_training->user;
            $email = $user->email ?? null;
            if ($email)
            {
                $agent = ['mbox' => 'mailto:' . $email];
            }
            else
            {
                $agent = ['name' => 'user-' . ($user->id ?? $track_record->id)];
            }
        }

        if ($activityId === '')
        {
            return response()->json(['error' => 'Missing activityId'], 400)
                ->header('X-Experience-API-Version', '1.0.3');
        }

        $scorm_data = json_decode($track_record->scorm_data, true);
        if (!is_array($scorm_data))
        {
            $scorm_data = [];
        }

        if (!isset($scorm_data['xapi']) || !is_array($scorm_data['xapi']))
        {
            $scorm_data['xapi'] = [];
        }
        if (!isset($scorm_data['xapi']['state']) || !is_array($scorm_data['xapi']['state']))
        {
            $scorm_data['xapi']['state'] = [];
        }

        $states = $scorm_data['xapi']['state'];
        $stateKey = $this->computeXapiStateKey($activityId, $registration, $stateId, $agent);
        $agentId = $this->computeXapiAgentId($agent);

        if ($request->isMethod('get'))
        {
            if ($stateId === '')
            {
                // Minimal support: list all stateIds for this (activity, registration, agent)
                $prefix = $this->computeXapiStateKeyPrefix($activityId, $registration, $agent);
                $stateIds = [];
                foreach ($states as $k => $doc)
                {
                    if (!is_string($k) || !str_starts_with($k, $prefix))
                    {
                        continue;
                    }
                    $sid = substr($k, strlen($prefix));
                    if ($sid !== '')
                    {
                        $stateIds[] = $sid;
                    }
                }

                return response()->json($stateIds)
                    ->header('X-Experience-API-Version', '1.0.3');
            }

            $doc = $states[$stateKey] ?? null;
            if (!is_array($doc) || !isset($doc['body_b64']))
            {
                // Per spec: missing state doc should be 404 (do not return fake JSON).
                Log::info('LRS State GET 404: track_record_id=' . $track_record->id . ', activityId=' . $activityId . ', registration=' . $registration . ', stateId=' . $stateId . ', agent=' . $agentId);
                return response('', 404)->header('X-Experience-API-Version', '1.0.3');
            }

            $body = base64_decode((string) $doc['body_b64'], true);
            if ($body === false)
            {
                $body = '';
            }

            $contentType = (string) ($doc['content_type'] ?? 'application/octet-stream');
            $etag = (string) ($doc['etag'] ?? '');
            $lastModified = (string) ($doc['updated_at'] ?? '');

            $resp = response($body, 200)
                ->header('Content-Type', $contentType)
                ->header('X-Experience-API-Version', '1.0.3');

            if ($etag !== '')
            {
                $resp->header('ETag', $etag);
            }
            if ($lastModified !== '')
            {
                $ts = strtotime($lastModified);
                if ($ts !== false)
                {
                    $resp->header('Last-Modified', gmdate('D, d M Y H:i:s', $ts) . ' GMT');
                }
            }

            Log::info('LRS State GET 200: track_record_id=' . $track_record->id . ', activityId=' . $activityId . ', registration=' . $registration . ', stateId=' . $stateId . ', agent=' . $agentId . ', content_type=' . $contentType . ', bytes=' . strlen($body));
            return $resp;
        }

        if ($request->isMethod('delete'))
        {
            if ($stateId === '')
            {
                // Delete all docs for this (activity, registration, agent)
                $prefix = $this->computeXapiStateKeyPrefix($activityId, $registration, $agent);
                foreach (array_keys($states) as $k)
                {
                    if (is_string($k) && str_starts_with($k, $prefix))
                    {
                        unset($states[$k]);
                    }
                }
            }
            else
            {
                unset($states[$stateKey]);
            }

            $scorm_data['xapi']['state'] = $states;
            $track_record->scorm_data = json_encode($scorm_data);
            self::persistTrackRecordState($track_record);

            Log::info('LRS State DELETE 204: track_record_id=' . $track_record->id . ', activityId=' . $activityId . ', registration=' . $registration . ', stateId=' . ($stateId ?: '*') . ', agent=' . $agentId);
            return response('', 204)->header('X-Experience-API-Version', '1.0.3');
        }

        if ($stateId === '')
        {
            return response()->json(['error' => 'Missing stateId'], 400)
                ->header('X-Experience-API-Version', '1.0.3');
        }

        $incomingBody = $request->getContent();
        $incomingContentType = (string) ($request->header('Content-Type') ?: 'application/octet-stream');
        $incomingEtag = 'W/"' . sha1($incomingBody) . '"';

        $existing = $states[$stateKey] ?? null;
        $existingEtag = is_array($existing) ? (string) ($existing['etag'] ?? '') : '';

        // Basic optimistic concurrency support (often ignored by clients, but harmless)
        $ifMatch = (string) $request->header('If-Match', '');
        if ($ifMatch !== '' && $existingEtag !== '' && $ifMatch !== $existingEtag)
        {
            return response('', 412)->header('X-Experience-API-Version', '1.0.3');
        }
        $ifNoneMatch = (string) $request->header('If-None-Match', '');
        if ($ifNoneMatch === '*' && $existingEtag !== '')
        {
            return response('', 412)->header('X-Experience-API-Version', '1.0.3');
        }

        if ($request->isMethod('post') && is_array($existing))
        {
            // Spec POST semantics: attempt to merge JSON objects if both sides are JSON objects.
            $maybeExisting = null;
            $maybeIncoming = null;
            $existingBodyRaw = base64_decode((string) ($existing['body_b64'] ?? ''), true);
            if ($existingBodyRaw !== false)
            {
                $maybeExisting = json_decode($existingBodyRaw, true);
            }
            $maybeIncoming = json_decode($incomingBody, true);

            if (is_array($maybeExisting) && is_array($maybeIncoming))
            {
                $merged = array_replace_recursive($maybeExisting, $maybeIncoming);
                $incomingBody = json_encode($merged);
                $incomingContentType = 'application/json';
                $incomingEtag = 'W/"' . sha1($incomingBody) . '"';
            }
        }

        $states[$stateKey] = [
            'content_type' => $incomingContentType,
            'body_b64' => base64_encode($incomingBody),
            'etag' => $incomingEtag,
            'updated_at' => now()->toIso8601String(),
        ];

        $scorm_data['xapi']['state'] = $states;
        $track_record->xapi_last_activity = now();
        $track_record->scorm_data = json_encode($scorm_data);
        self::persistTrackRecordState($track_record);

        Log::info('LRS State ' . strtoupper($request->method()) . ' 204: track_record_id=' . $track_record->id . ', activityId=' . $activityId . ', registration=' . $registration . ', stateId=' . $stateId . ', agent=' . $agentId . ', content_type=' . $incomingContentType . ', bytes=' . strlen($incomingBody));
        return response('', 204)
            ->header('X-Experience-API-Version', '1.0.3')
            ->header('ETag', $incomingEtag);
    }

    private function parseXapiAgent($agentParam): array
    {
        if (!$agentParam)
        {
            return [];
        }

        // agent is usually a JSON string, URL-encoded in query string
        $raw = is_string($agentParam) ? $agentParam : '';
        $decoded = json_decode($raw, true);
        if (!is_array($decoded))
        {
            // Some clients send it already decoded or double-encoded; try a second pass
            $decoded = json_decode(urldecode($raw), true);
        }

        return is_array($decoded) ? $decoded : [];
    }

    private function computeXapiStateKeyPrefix(string $activityId, string $registration, array $agent): string
    {
        $agentId = $this->computeXapiAgentId($agent);
        return sha1($activityId . '|' . $registration . '|' . $agentId) . '|';
    }

    private function computeXapiStateKey(string $activityId, string $registration, string $stateId, array $agent): string
    {
        return $this->computeXapiStateKeyPrefix($activityId, $registration, $agent) . $stateId;
    }

    private function computeXapiAgentId(array $agent): string
    {
        if (isset($agent['mbox']) && is_string($agent['mbox']) && $agent['mbox'] !== '')
        {
            return strtolower($agent['mbox']);
        }

        if (isset($agent['account']) && is_array($agent['account']))
        {
            $homePage = (string) ($agent['account']['homePage'] ?? '');
            $name = (string) ($agent['account']['name'] ?? '');
            if ($homePage !== '' || $name !== '')
            {
                return strtolower($homePage . '|' . $name);
            }
        }

        if (isset($agent['openid']) && is_string($agent['openid']) && $agent['openid'] !== '')
        {
            return strtolower($agent['openid']);
        }

        if (isset($agent['name']) && is_string($agent['name']) && $agent['name'] !== '')
        {
            return strtolower($agent['name']);
        }

        // Fallback: still make it stable so we don't collide across "unknown" users.
        return 'unknown';
    }

    private function resolveLrsTrackRecord(Request $request): ?TrackRecord
    {
        $authHeader = (string) $request->header('Authorization', '');
        Log::info('resolveLrsTrackRecord: authHeader=' . substr($authHeader, 0, 20) . '...');
        
        // Try to resolve from Authorization header first
        if (str_starts_with($authHeader, 'Basic '))
        {
            $decoded = base64_decode(substr($authHeader, 6), true);
            if ($decoded && str_contains($decoded, ':'))
            {
                [$trackRecordId, $token] = explode(':', $decoded, 2);
                $track_record = TrackRecord::find($trackRecordId);

                if (!$track_record && intval($trackRecordId) < 0)
                {
                    $sessionTrackRecords = session()->get('track_records', []);
                    $track_record = $sessionTrackRecords[$trackRecordId] ?? null;
                }

                if ($track_record)
                {
                    $expected = hash_hmac('sha256', 'xapi-launch|' . $track_record->id, (string) config('app.key'));
                    if (hash_equals($expected, $token))
                    {
                        Log::info('resolveLrsTrackRecord: Resolved from Authorization header');
                        return $track_record;
                    }
                }
            }
        }

        // Fallback: try to resolve from query parameters (for SCORM players that don't send Authorization header)
        $trackRecordId = $request->query('track_record_id');
        Log::info('resolveLrsTrackRecord: query track_record_id=' . ($trackRecordId ?? 'null'));
        
        if ($trackRecordId)
        {
            Log::info('resolveLrsTrackRecord: Attempting to resolve from query parameter: ' . $trackRecordId);
            $track_record = TrackRecord::find($trackRecordId);

            if (!$track_record && intval($trackRecordId) < 0)
            {
                $sessionTrackRecords = session()->get('track_records', []);
                $track_record = $sessionTrackRecords[$trackRecordId] ?? null;
            }

            if ($track_record)
            {
                Log::info('resolveLrsTrackRecord: Resolved from query parameter');
                return $track_record;
            }
        }

        Log::warning('resolveLrsTrackRecord: Could not resolve track record');
        return null;
    }

    private static function persistTrackRecordState(TrackRecord $track_record): void
    {
        if ((int) $track_record->id < 0)
        {
            $track_records = session()->get('track_records', []);
            $track_records[$track_record->id] = $track_record;
            session()->put('track_records', $track_records);
            return;
        }

        $track_record->save();
    }
}
