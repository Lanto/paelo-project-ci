<?php

namespace App\Services;

use App\Models\ControlWays;
use App\Models\Logs;
use App\Models\Parkings;
use App\Models\Permits;
use App\Models\Risks;
use App\Models\Rules;
use App\Models\Tools;
use App\Models\User;
use App\Models\Vehicles;
use App\Models\WorkCardQuestion;
use App\Support\StrainerAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LogService
{
    /**
     * Logger une action utilisateur
     */
    public static function log($activityType, $comment, $user)
    {

        try {
            $currentUser = Auth::user();

            if (! $user && ! $currentUser) {
                return false;
            }

            Logs::create([
                'company_id' => $currentUser->company_id ?? $user->company_id,
                'user_id' => $currentUser->id ?? $user->id,
                'activity_type' => $activityType,
                'time' => now()->timestamp,
                'comment' => self::withStrainerOperator($comment, $activityType),
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Erreur lors du logging d\'action: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Logger une action utilisateur avec id
     */
    public static function logWithId($activityType, $comment, $user, $object_id = null)
    {

        try {
            $currentUser = Auth::user();

            if (! $user && ! $currentUser) {
                return false;
            }

            Logs::create([
                'company_id' => $currentUser->company_id ?? $user->company_id,
                'user_id' => $currentUser->id ?? $user->id,
                'activity_type' => $activityType,
                'time' => now()->timestamp,
                'comment' => self::withStrainerOperator($comment, $activityType),
                'object_id' => $object_id,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Erreur lors du logging d\'action: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Ajouter l'opérateur Strainer réel au commentaire lorsqu'une action est
     * effectuée par le compte technique partagé "strainer1" et qu'un opérateur
     * est identifié en session (nom + email).
     *
     * Couvre toutes les actions (activation, désactivation, etc.) sans avoir à
     * modifier chaque méthode de log. Aucun code sensible n'est ajouté.
     */
    protected static function withStrainerOperator($comment, $activityType)
    {
        // Ne pas doubler l'information pour les logs strainer dédiés,
        // qui contiennent déjà l'opérateur dans leur commentaire.
        $dedicatedActions = [
            Logs::ACTION_STRAINER_OPERATOR_IDENTIFIED,
            Logs::ACTION_STRAINER_OPERATOR_ADMIN,
        ];
        if (in_array($activityType, $dedicatedActions, true)) {
            return $comment;
        }

        return StrainerAudit::appendOperator($comment);
    }

    /**
     * Ajouter log sur un objet by id
     */
    public static function getLog($activity_type, $object)
    {
        $currentUser = Auth::user();

        if (! $currentUser) {
            return false;
        }

        $logs = Logs::where('company_id', $currentUser->company_id ?? null)
            ->where('activity_type', $activity_type)
            ->where('object_id', $object->id ?? null)
            ->get();

        return $logs;
    }

    /**
     * Logger une action avec des données structurées
     */
    public static function logWithData($activityType, $data = [], $userId = null)
    {
        $comment = null;

        if (! empty($data)) {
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

    public static function logUserActivation(User $user, $activatedBy = null)
    {
        $email = $user->email ?? $user->email2;

        return self::log(
            Logs::ACTIVITY_TYPES['USER_ACTIVATION'] ?? Logs::ACTION_USER_ACTIVATION,
            "Activation de l'utilisateur: {$user->fname} {$user->lname} ({$email}) [{$user->id}]",
            $activatedBy
        );
    }

    public static function logUserDeactivation(User $user, $deactivatedBy = null)
    {
        $email = $user->email ?? $user->email2;

        return self::log(
            Logs::ACTIVITY_TYPES['USER_DEACTIVATION'] ?? Logs::ACTION_USER_DEACTIVATION,
            "Désactivation de l'utilisateur: {$user->fname} {$user->lname} ({$email}) [{$user->id}]",
            $deactivatedBy
        );
    }

    public static function logUserMassActivation($updated)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['MASS_ACTIVATION'] ?? Logs::ACTION_MASS_ACTIVATION,
            "Activation de {$updated} utilisateurs",
            Auth::user()
        );
    }

    public static function logUserMassDeactivation($updated)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['MASS_DEACTIVATION'] ?? Logs::ACTION_MASS_DEACTIVATION,
            "Désactivation de {$updated} utilisateurs",
            Auth::user()
        );
    }

    public static function logUserRoleModification(User $user, $modifiedBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['USER_ROLE_MODIFICATION'] ?? Logs::ACTION_USER_ROLE_MODIFICATION,
            "Modification du rôle de l'utilisateur: {$user->fname} {$user->lname}",
            $modifiedBy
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
            'Connexion réussie - IP: '.request()->ip(),
            $user->id
        );
    }

    /**
     * Logger une connexion en tant qu'un autre utilisateur
     */
    public static function logLoginAs(User $targetUser, $loggedBy = null)
    {
        $uid = $targetUser->uid ?? '';
        $name = trim(($targetUser->fname ?? '').' '.($targetUser->lname ?? ''));

        return self::log(
            Logs::ACTION_LOGIN_AS,
            "Se connecter comme: {$name} ({$uid}) [{$targetUser->id}] - IP: ".request()->ip(),
            $loggedBy ?? Auth::user()
        );
    }

    /**
     * Logger un échec de connexion
     */
    public static function logLoginFailure($email, $reason = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['LOGIN_FAILURE'] ?? Logs::ACTION_LOGIN_FAILURE,
            "Échec de connexion pour: {$email}".($reason ? " - Raison: {$reason}" : ''),
            Auth::user()
        );
    }

    /**
     * Logger une assignation de formation
     */
    public static function logTrainingAssignment($user, $training, $assignedBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['TRAINING_ASSIGNMENT'] ?? Logs::ACTION_TRAINING_ASSIGNMENT,
            "Assignation de formation '{$training->name}' à {$user->fname} {$user->lname} ({$user->uid})",
            $assignedBy
        );
    }

    public static function logTrainingAssignmentGroup($users, $trainings, $assignedBy = null)
    {
        $trainingNames = $trainings->pluck('name')->implode(', ');
        $trainingCount = $trainings->count();
        if ($users instanceof User) {
            $userCount = 1;
        } else {
            $userCount = $users->count();
        }

        $message = $trainingCount > 1
            ? "Assignation de {$trainingCount} formations ({$trainingNames}) à {$userCount} utilisateurs"
            : "Assignation de la formation '{$trainingNames}' à {$userCount} utilisateurs";

        return self::log(
            Logs::ACTIVITY_TYPES['GROUP_ASSIGNMENT'] ?? Logs::ACTION_GROUP_ASSIGNMENT,
            $message,
            $assignedBy
        );
    }

    public static function logAssignmentDateModification($user_training, $start_date, $modifiedBy = null)
    {
        $user = $user_training->user;
        $training_name = $user_training->training;

        return self::log(
            Logs::ACTIVITY_TYPES['ASSIGNMENT_DATE_MODIFICATION'] ?? Logs::ACTION_ASSIGNMENT_DATE_MODIFICATION,
            "Modification de la date d'assignation de la formation '{$training_name->name} ({$training_name->prefix}) [{$training_name->id}]' à {$start_date} pour {$user->fname} {$user->lname} ({$user->uid})",
            $modifiedBy
        );
    }

    public static function logDueDateModification($user_training, $due_date, $modifiedBy = null)
    {
        $user = $user_training->user;
        $training_name = $user_training->training;

        return self::log(
            Logs::ACTIVITY_TYPES['DUE_DATE_MODIFICATION'] ?? Logs::ACTION_DUE_DATE_MODIFICATION,
            "Modification de la date d'échéance de la formation '{$training_name->name} ({$training_name->prefix}) [{$training_name->id}]' à {$due_date} pour {$user->fname} {$user->lname} ({$user->uid})",
            $modifiedBy
        );
    }

    public static function logTrainingCreation($training, $createdBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['TRAINING_CREATION'] ?? Logs::ACTION_TRAINING_CREATION,
            "Formation : '{$training->name} ({$training->prefix}) [{$training->id}]'",
            $createdBy
        );
    }

    public static function logTrainingModification($training, $modifiedBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['TRAINING_MODIFICATION'] ?? Logs::ACTION_TRAINING_MODIFICATION,
            "Formation : '{$training->name} ({$training->prefix}) [{$training->id}]'",
            $modifiedBy
        );
    }

    public static function logTrainingGroupModification($training_group, $modifiedBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['TRAINING_GROUP_MODIFICATION'] ?? Logs::ACTION_TRAINING_GROUP_MODIFICATION,
            "Modification du groupe de formation '{$training_group->name}'",
            $modifiedBy
        );
    }

    public static function logJobTrainingModification($job_training, $modifiedBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['TRAINING_GROUP_MODIFICATION'] ?? Logs::ACTION_TRAINING_GROUP_MODIFICATION,
            "Modification de l'itinéraire par poste '{$job_training->name}'",
            $modifiedBy
        );
    }

    public static function logTrainingDeletion($training, $deletedBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['TRAINING_DELETION'] ?? Logs::ACTION_TRAINING_DELETION,
            "Suppression de la formation '{$training->name} ({$training->prefix}) [{$training->id}]'",
            $deletedBy
        );
    }

    public static function logUserTrainingDeletion($user_training, $deletedBy = null)
    {
        $user = $user_training->user;

        return self::log(
            Logs::ACTIVITY_TYPES['USER_TRAINING_DELETION'] ?? Logs::ACTION_USER_TRAINING_DELETION,
            "Suppression de la formation utilisateur '{$user_training->training->name} ({$user_training->training->prefix}) [{$user_training->training->id}]' à {$user_training->user->fname} {$user_training->user->lname} ({$user_training->user->uid})",
            $deletedBy
        );
    }

    public static function logLogout(User $user)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['LOGOUT'] ?? Logs::ACTION_LOGOUT,
            "Déconnexion de l'utilisateur: {$user->fname} {$user->lname} - IP: ".request()->ip(),
            $user
        );
    }

    public static function logLoginFailed(User $user, $ip, $reason)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['LOGIN_FAILURE'] ?? Logs::ACTION_LOGIN_FAILURE,
            "Échec de connexion pour: {$user->fname} {$user->lname} - IP: {$ip} - Raison: {$reason}",
            $user
        );
    }

    public static function logAccountBlocked(User $user)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['ACCOUNT_BLOCKED'] ?? Logs::ACTION_ACCOUNT_BLOCKED,
            "Compte bloqué pour: {$user->fname} {$user->lname} - IP: ".request()->ip(),
            $user
        );
    }

    public static function logAccountUnlocked(User $user, $ip)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['ACCOUNT_UNLOCKED'] ?? Logs::ACTION_ACCOUNT_UNLOCKED,
            "Compte débloqué pour: {$user->fname} {$user->lname} - IP: {$ip}",
            $user
        );
    }

    public static function logAccountReinitializedPassword(User $user)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['ACTION_PASSWORD_RESET'] ?? Logs::ACTION_PASSWORD_RESET,
            "Mot de passe réinitialisé pour: {$user->fname} {$user->lname}",
            $user
        );
    }

    public static function logVideothequeDeletion($libraryVideo, $deletedBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['ACTION_VIDEO_LIBRARY_DELETION'] ?? Logs::ACTION_VIDEO_LIBRARY_DELETION,
            "Suppression de la vidéo de la vidéothèque '{$libraryVideo->name}'",
            $deletedBy
        );
    }

    public static function logUserTrainingAttestationDeletion($user_training, $deletedBy = null)
    {
        $user = $user_training->user;

        return self::log(
            Logs::ACTIVITY_TYPES['ACTION_ATTESTATION_DELETION'] ?? Logs::ACTION_ATTESTATION_DELETION,
            "Suppression de l'attestation de la formation utilisateur '{$user_training->training->name}' à {$user->fname} {$user->lname} ({$user->uid})",
            $deletedBy
        );
    }

    public static function logUserTrainingCertificationDeletion($user_training, $deletedBy = null)
    {
        $user = $user_training->user;

        return self::log(
            Logs::ACTIVITY_TYPES['ACTION_CERTIFICATION_DELETION'] ?? Logs::ACTION_CERTIFICATION_DELETION,
            "Suppression de la certification de la formation utilisateur '{$user_training->training->name}' à {$user->fname} {$user->lname} ({$user->uid})",
            $deletedBy
        );
    }

    public static function logUserTrainingAttestation($user_training, $attestedBy = null)
    {
        $user = $user_training->user;

        return self::log(
            Logs::ACTIVITY_TYPES['ACTION_ATTESTATION_GRANTED'] ?? Logs::ACTION_ATTESTATION_GRANTED,
            "Attestation de la formation utilisateur '{$user_training->training->name}' à {$user->fname} {$user->lname} ({$user->uid})",
            $attestedBy
        );
    }

    public static function logUserTrainingCertification($user_training, $certifiedBy = null)
    {
        $user = $user_training->user;

        return self::log(
            Logs::ACTIVITY_TYPES['ACTION_CERTIFICATION_GRANTED'] ?? Logs::ACTION_CERTIFICATION_GRANTED,
            "Certification de la formation utilisateur '{$user_training->training->name}' à {$user->fname} {$user->lname} ({$user->uid})",
            $certifiedBy
        );
    }

    public static function logTrainingDeactivation($training, $deactivatedBy = null)
    {
        return self::logWithId(
            Logs::ACTIVITY_TYPES['ACTION_TRAINING_DEACTIVATION'] ?? Logs::ACTION_TRAINING_DEACTIVATION,
            "Désactivation de la formation '[{$training->prefix}] {$training->name}'",
            $deactivatedBy,
            $training->id
        );
    }

    public static function logUserStatusUpdate($users, $status)
    {
        switch ($status) {
            case 1:
                return self::log(
                    Logs::ACTIVITY_TYPES['BULK_USER_STATUS_UPDATE_ACTIVATION'] ?? Logs::ACTION_BULK_USER_STATUS_UPDATE_ACTIVATION,
                    'Utilisateurs: '.$users->map(function ($user) {
                        $uid = $user->uid ?? '';
                        $name = trim(($user->fname ?? '').' '.($user->lname ?? ''));

                        return "{$name} ({$uid})";
                    })->implode(', '),

                    Auth::user()
                );
                break;
            case 0:
                return self::log(
                    Logs::ACTIVITY_TYPES['BULK_USER_STATUS_UPDATE_DEACTIVATION'] ?? Logs::ACTION_BULK_USER_STATUS_UPDATE_DEACTIVATION,
                    'Utilisateurs: '.$users->map(function ($user) {
                        $uid = $user->uid ?? '';
                        $name = trim(($user->fname ?? '').' '.($user->lname ?? ''));

                        return "{$name} ({$uid})";
                    })->implode(', '),

                    Auth::user()
                );
                break;
        }
    }

    public static function logFormCreation($form, $createdBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['FORM_CREATION'] ?? Logs::ACTION_FORM_CREATION,
            "Création du formulaire '{$form->name} [{$form->id}]'",
            $createdBy
        );
    }

    public static function logFormDeletion($form, $deletedBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['FORM_DELETION'] ?? Logs::ACTION_FORM_DELETION,
            "Suppression du formulaire '{$form->name} [{$form->id}]'",
            $deletedBy
        );
    }

    public static function logModuleDeletion($module, $training = null, $deletedBy = null)
    {
        $trainingInfo = $training
            ? " de la formation '{$training->name} ({$training->prefix}) [{$training->id}]'"
            : '';

        return self::log(
            Logs::ACTIVITY_TYPES['MODULE_DELETION'] ?? Logs::ACTION_MODULE_DELETION,
            "Suppression du module de formation '{$module->name} [{$module->id}]'{$trainingInfo}",
            $deletedBy
        );
    }

    public static function logTaskDeletion($task, $module = null, $training = null, $deletedBy = null)
    {
        $moduleInfo = $module ? " du module '{$module->name} [{$module->id}]'" : '';
        $trainingInfo = $training
            ? " de la formation '{$training->name} ({$training->prefix}) [{$training->id}]'"
            : '';

        return self::log(
            Logs::ACTIVITY_TYPES['TASK_DELETION'] ?? Logs::ACTION_TASK_DELETION,
            "Suppression de la tâche '{$task->title} [{$task->id}]'{$moduleInfo}{$trainingInfo}",
            $deletedBy
        );
    }

    public static function logCompetencyDeletion($competency, $deletedBy = null)
    {
        $competencyLabel = $competency->name
            .(! empty($competency->prefix) ? " ({$competency->prefix})" : '');

        return self::log(
            Logs::ACTIVITY_TYPES['COMPETENCY_CARD_DELETION'] ?? Logs::ACTION_COMPETENCY_CARD_DELETION,
            "Suppression de la carte de compétence '{$competencyLabel} [{$competency->id}]'",
            $deletedBy
        );
    }

    public static function logCompetencyCardDeletion($competencyUser, $deletedBy = null)
    {
        $user = $competencyUser->user;
        $competency = $competencyUser->competency;
        $userLabel = $user
            ? trim(($user->fname ?? '').' '.($user->lname ?? '')).(! empty($user->uid) ? " ({$user->uid})" : '')
            : (string) $competencyUser->user_id;
        $competencyLabel = $competency
            ? "{$competency->name}".(! empty($competency->prefix) ? " ({$competency->prefix})" : '')
            : (string) $competencyUser->competency_id;

        return self::log(
            Logs::ACTIVITY_TYPES['USER_COMPETENCY_CARD_DELETION'] ?? Logs::ACTION_USER_COMPETENCY_CARD_DELETION,
            "Suppression de la carte de compétence '{$competencyLabel} [{$competencyUser->id}]' de {$userLabel}",
            $deletedBy
        );
    }

    public static function logDuplicateUserMerge(User $srcUser, User $dstUser, string $action, $mergedBy = null)
    {
        $actionLabels = [
            'copy_personnal' => 'copie des informations personnelles',
            'move_training' => 'transfert des formations',
            'move_competency' => 'transfert des compétences',
        ];
        $actionLabel = $actionLabels[$action] ?? $action;
        $srcLabel = trim(($srcUser->fname ?? '').' '.($srcUser->lname ?? ''))." ({$srcUser->uid}) [{$srcUser->id}]";
        $dstLabel = trim(($dstUser->fname ?? '').' '.($dstUser->lname ?? ''))." ({$dstUser->uid}) [{$dstUser->id}]";

        return self::log(
            Logs::ACTIVITY_TYPES['DUPLICATE_USER_MERGE'] ?? Logs::ACTION_DUPLICATE_USER_MERGE,
            "Fusion d'utilisateur doublon ({$actionLabel}) de {$srcLabel} vers {$dstLabel}",
            $mergedBy ?? Auth::user()
        );
    }

    public static function logPreferenceModification($comment, $modifiedBy = null)
    {
        return self::log(
            Logs::ACTIVITY_TYPES['PREFERENCE_MODIFICATION'] ?? Logs::ACTION_PREFERENCE_MODIFICATION,
            $comment,
            $modifiedBy ?? Auth::user()
        );
    }

    public static function logUserFieldPreference($adminView, $fieldName, $isChecked, $modifiedBy = null)
    {
        $fieldLabel = __('admin.'.$adminView->column_name);
        $visibilityLabels = [
            'visible' => __('admin.visible_in_supervisor_dashboard'),
            'visible_total' => __('admin.visible_in_total_information_grid'),
            'visible_users' => __('admin.visible_in_users_grid'),
            'visible_results' => __('admin.visible_in_results_page'),
        ];
        $visibilityLabel = $visibilityLabels[$fieldName] ?? $fieldName;
        $status = $isChecked ? __('app.yes') : __('app.no');

        return self::logPreferenceModification(
            __('admin.user_field_management')." - {$fieldLabel} / {$visibilityLabel}: {$status}",
            $modifiedBy
        );
    }

    public static function logTrainingFieldPreference($adminViewTraining, $fieldName, $isChecked, $modifiedBy = null)
    {
        $columnName = str_replace('training_', '', $adminViewTraining->column_name);
        $fieldLabel = __('admin.'.$columnName);
        $visibilityLabels = [
            'visible_trainings' => __('admin.visible_in_view_edit_trainings'),
            'visible_results' => __('admin.visible_in_results_page'),
            'visible_dashboard' => __('admin.visible_in_supervisor_dashboard'),
            'visible_folder' => __('admin.visible_in_training_folder'),
        ];
        $visibilityLabel = $visibilityLabels[$fieldName] ?? $fieldName;
        $status = $isChecked ? __('app.yes') : __('app.no');

        return self::logPreferenceModification(
            __('admin.training_field_management')." - {$fieldLabel} / {$visibilityLabel}: {$status}",
            $modifiedBy
        );
    }

    public static function logCompanyPreferenceChanges(array $changes, $sectionLabel = null, $modifiedBy = null)
    {
        if (empty($changes)) {
            return false;
        }

        $parts = [];
        foreach ($changes as $change) {
            $parts[] = "{$change['label']}: {$change['old']} -> {$change['new']}";
        }

        $prefix = $sectionLabel ?: __('menus.preferences');

        return self::logPreferenceModification(
            $prefix.' - '.implode('; ', $parts),
            $modifiedBy
        );
    }

    public static function logWorkCardCatalog(string $action, Model $item, $user = null)
    {
        $map = [
            Tools::class => [
                'created' => Logs::ACTION_TOOL_CREATION,
                'updated' => Logs::ACTION_TOOL_MODIFICATION,
                'deleted' => Logs::ACTION_TOOL_DELETION,
                'label' => 'du matériel requis',
            ],
            Permits::class => [
                'created' => Logs::ACTION_PERMIT_CREATION,
                'updated' => Logs::ACTION_PERMIT_MODIFICATION,
                'deleted' => Logs::ACTION_PERMIT_DELETION,
                'label' => 'du permis',
            ],
            Vehicles::class => [
                'created' => Logs::ACTION_VEHICLE_CREATION,
                'updated' => Logs::ACTION_VEHICLE_MODIFICATION,
                'deleted' => Logs::ACTION_VEHICLE_DELETION,
                'label' => 'de l\'équipement mobile',
            ],
            Parkings::class => [
                'created' => Logs::ACTION_PARKING_CREATION,
                'updated' => Logs::ACTION_PARKING_MODIFICATION,
                'deleted' => Logs::ACTION_PARKING_DELETION,
                'label' => 'du stationnement',
            ],
            Risks::class => [
                'created' => Logs::ACTION_RISK_CREATION,
                'updated' => Logs::ACTION_RISK_MODIFICATION,
                'deleted' => Logs::ACTION_RISK_DELETION,
                'label' => 'du risque',
            ],
            ControlWays::class => [
                'created' => Logs::ACTION_CONTROL_WAY_CREATION,
                'updated' => Logs::ACTION_CONTROL_WAY_MODIFICATION,
                'deleted' => Logs::ACTION_CONTROL_WAY_DELETION,
                'label' => 'du moyen de contrôle',
            ],
            Rules::class => [
                'created' => Logs::ACTION_RULE_CREATION,
                'updated' => Logs::ACTION_RULE_MODIFICATION,
                'deleted' => Logs::ACTION_RULE_DELETION,
                'label' => 'de la règle d\'or',
            ],
            WorkCardQuestion::class => [
                'created' => Logs::ACTION_WORK_CARD_QUESTION_CREATION,
                'updated' => Logs::ACTION_WORK_CARD_QUESTION_MODIFICATION,
                'deleted' => Logs::ACTION_WORK_CARD_QUESTION_DELETION,
                'label' => 'de la question d\'inspection',
            ],
        ];

        $config = $map[$item::class] ?? null;
        if ($config === null || ! isset($config[$action])) {
            return false;
        }

        $verbs = [
            'created' => 'Création',
            'updated' => 'Modification',
            'deleted' => 'Suppression',
        ];

        $name = $item->name ?? $item->label ?? '';

        return self::logWithId(
            $config[$action],
            "{$verbs[$action]} {$config['label']} '{$name}' [{$item->id}]",
            $user ?? Auth::user(),
            $item->id
        );
    }

    /**
     * Journaliser l'identification nominative réussie d'un opérateur Strainer.
     *
     * Le commentaire est une phrase lisible destinée au responsable (BOSS) :
     * qui, quel compte technique, et depuis quelle IP. Aucun code n'est loggé.
     */
    public static function logStrainerOperatorIdentified($operator, $identifiedBy = null)
    {
        $ip = request()?->ip();
        $comment = __('strainer.log_identified_comment', [
            'name' => $operator?->name ?? '—',
            'email' => $operator?->email ?? '—',
            'ip' => $ip ?? '—',
        ]);

        return self::logWithId(
            Logs::ACTION_STRAINER_OPERATOR_IDENTIFIED,
            $comment,
            $identifiedBy ?? Auth::user(),
            $operator?->id
        );
    }

    /**
     * Journaliser une action d'administration sur un opérateur Strainer
     * (create, update, activate, deactivate, reset_code).
     *
     * Le commentaire est une phrase lisible. Aucun code n'est loggé.
     */
    public static function logStrainerOperatorAdminAction(string $action, $operator, $performedBy = null)
    {
        $actionLabels = [
            'create' => __('strainer.log_admin_action_create'),
            'update' => __('strainer.log_admin_action_update'),
            'activate' => __('strainer.log_admin_action_activate'),
            'deactivate' => __('strainer.log_admin_action_deactivate'),
            'reset_code' => __('strainer.log_admin_action_reset_code'),
        ];

        $actionLabel = $actionLabels[$action] ?? $action;

        $comment = __('strainer.log_admin_comment', [
            'action' => $actionLabel,
            'name' => $operator?->name ?? '—',
            'email' => $operator?->email ?? '—',
        ]);

        return self::logWithId(
            Logs::ACTION_STRAINER_OPERATOR_ADMIN,
            $comment,
            $performedBy ?? Auth::user(),
            $operator?->id
        );
    }
}
