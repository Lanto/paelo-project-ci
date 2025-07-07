<?php

namespace App\Services;

use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LogService
{
    /**
     * Logger une action utilisateur
     */
    public static function log($activityType, $comment = null, $userId = null)
    {

        try {
            $user = Auth::user();
            
            if (!$user) {
                return false;
            }

            Logs::create([
                'company_id' => $user->company_id,
                'user_id' => $userId ?? $user->id,
                'activity_type' => $activityType,
                'time' => now(),
                'comment' => $comment
            ]);

            return true;
        } catch (\Exception $e) {
            \Log::error('Erreur lors du logging d\'action: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Logger une action avec des données structurées
     */
    public static function logWithData($activityType, $data = [], $userId = null)
    {
        $comment = null;
        
        if (!empty($data)) {
            $comment = json_encode($data, JSON_UNESCAPED_UNICODE);
        }

        return self::log($activityType, $comment, $userId);
    }

    /**
     * Logger une création d'utilisateur
     */
    public static function logUserCreation(User $user, $createdBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['USER_CREATION'] ?? Logs::ACTION_USER_CREATION,
            "Création de l'utilisateur: {$user->fname} {$user->lname} ({$user->email})",
            $createdBy
        );
    }

    /**
     * Logger une modification d'utilisateur
     */
    public static function logUserModification(User $user, $modifiedBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['USER_MODIFICATION'] ?? Logs::ACTION_USER_MODIFICATION,
            "Modification de l'utilisateur: {$user->fname} {$user->lname}",
            $modifiedBy
        );
    }

    /**
     * Logger une connexion
     */
    public static function logLogin(User $user)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['LOGIN'] ?? Logs::ACTION_LOGIN,
            "Connexion réussie - IP: " . request()->ip(),
            $user->id
        );
    }

    /**
     * Logger un échec de connexion
     */
    public static function logLoginFailure($email, $reason = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['LOGIN_FAILURE'] ?? Logs::ACTION_LOGIN_FAILURE,
            "Échec de connexion pour: {$email}" . ($reason ? " - Raison: {$reason}" : "")
        );
    }

    /**
     * Logger une assignation de formation
     */
    public static function logTrainingAssignment($trainingName, $userName, $assignedBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['TRAINING_ASSIGNMENT'] ?? Logs::ACTION_TRAINING_ASSIGNMENT,
            "Assignation de formation '{$trainingName}' à {$userName}",
            $assignedBy
        );
    }
} 