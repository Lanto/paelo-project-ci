<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminView;
use App\Models\AdminViewTraining;
use App\Models\RList;
use App\Models\Role;
use App\Models\User;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminViewController extends Controller
{
   /**
     * Labels des préférences company pour les journaux.
     */
    private function preferenceFieldLabels(): array
    {
        return [
            'task_video_restrict_fstforward' => __('admin.restrict_video_fast_forward'),
            'task_video_reminder' => __('admin.video_watching_reminder'),
            'demand_require_team' => __('admin.require_the_team_before_submitting_a_demand'),
            'demand_require_division' => __('admin.require_the_division_location_before_selecting_a_user'),
            'meeting_tile_visible' => __('admin.meeting_tile_visible'),
            'inspection_tile_visible' => __('admin.inspection_tile_visible'),
            'temporary_profil' => __('admin.go_through_2_stages_authorization_approval'),
            'approbation_process' => __('admin.directly_approved_profile'),
            'auto_reassign_training' => __('admin.auto_reassign_training'),
            'expiry_notify_user_ids' => __('admin.expiry_notify_users'),
        ];
    }

    /**
     * Formate une valeur de préférence pour le commentaire du journal.
     */
    private function formatPreferenceValue($key, $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        $yesNoFields = [
            'task_video_restrict_fstforward',
            'demand_require_team',
            'demand_require_division',
            'meeting_tile_visible',
            'inspection_tile_visible',
            'temporary_profil',
            'approbation_process',
            'auto_reassign_training',
        ];

        if (in_array($key, $yesNoFields, true)) {
            $list = RList::where('type', 'yes_or_no')->where('id', $value)->first();
            if ($list) {
                return __("app.{$list->name}");
            }
        }

        if (is_array($value)) {
            if ($key === 'expiry_notify_user_ids') {
                if (empty($value)) {
                    return '-';
                }
                $names = User::whereIn('id', $value)->get()->map(function ($user) {
                    return $user->full_name ?: ('#' . $user->id);
                })->filter()->implode(', ');

                return $names !== '' ? $names : '-';
            }

            return implode(', ', $value);
        }

        return (string) $value;
    }

    /**
     * Construit la liste des changements company pour le journal.
     */
    private function buildCompanyPreferenceChanges(array $newValues, array $oldValues): array
    {
        $labels = $this->preferenceFieldLabels();
        $changes = [];

        foreach ($newValues as $key => $newValue) {
            if (!array_key_exists($key, $labels)) {
                continue;
            }

            $oldValue = $oldValues[$key] ?? null;
            if (is_array($newValue) || is_array($oldValue)) {
                if (json_encode(array_values((array) $oldValue)) === json_encode(array_values((array) $newValue))) {
                    continue;
                }
            } elseif ((string) $oldValue === (string) $newValue) {
                continue;
            }

            $changes[] = [
                'label' => $labels[$key],
                'old' => $this->formatPreferenceValue($key, $oldValue),
                'new' => $this->formatPreferenceValue($key, $newValue),
            ];
        }

        return $changes;
    }

    /**
     * Déduit le libellé de section selon les champs modifiés.
     */
    private function resolvePreferenceSectionLabel(array $keys): string
    {
        $videoKeys = ['task_video_restrict_fstforward', 'task_video_reminder'];
        $demandKeys = ['demand_require_team', 'demand_require_division'];
        $temporaryKeys = ['temporary_profil', 'approbation_process'];
        $meetingKeys = ['meeting_tile_visible', 'inspection_tile_visible'];
        $renewalKeys = ['auto_reassign_training', 'expiry_notify_user_ids'];

        if (count(array_intersect($keys, $videoKeys)) > 0) {
            return __('admin.video_preferences');
        }
        if (count(array_intersect($keys, $demandKeys)) > 0) {
            return __('admin.training_demand_preferences');
        }
        if (count(array_intersect($keys, $temporaryKeys)) > 0) {
            return __('admin.preference_for_temporary_profiles');
        }
        if (count(array_intersect($keys, $meetingKeys)) > 0) {
            return __('admin.meeting_tile_preferences');
        }
        if (count(array_intersect($keys, $renewalKeys)) > 0) {
            return __('admin.training_renewal_preferences');
        }

        return __('menus.preferences');
    }
    /**
     * index
     */
    public function index(Request $request)
    {
        $company_id = $this->company->id;
        
        $admin_views = AdminView::where('company_id', $company_id)->get();
        if ($admin_views->count() == 0)
        {
            $default_admin_views = AdminView::whereNull('company_id')->get();
            foreach ($default_admin_views as $default_admin_view)
            {
                $admin_view = $default_admin_view->replicate();
                $admin_view->company_id = $company_id;
                $admin_view->save();
            }
        }
        $admin_views = AdminView::where('company_id', $company_id)->get();

        $admin_view_trainings = AdminViewTraining::where('company_id', $company_id)->get();
        if ($admin_view_trainings->count() == 0)
        {
            $default_admin_view_trainings = AdminViewTraining::whereNull('company_id')->get();
            foreach ($default_admin_view_trainings as $default_admin_view_training)
            {
                $admin_view_training = $default_admin_view_training->replicate();
                $admin_view_training->company_id = $company_id;
                $admin_view_training->save();
            }
        }
        $admin_view_trainings = AdminViewTraining::where('company_id', $company_id)->get();
        
        $yes_or_no_lists = RList::where('type', 'yes_or_no')->get();

        $active_tab = session()->get("active_tab", "user_field_management");
        $user_field_management_tab = $active_tab == "user_field_management" ? "active" : "fade";
        $training_field_management_tab = $active_tab == "training_field_management" ? "active" : "fade";
        $video_preferences_tab = $active_tab == "video_preferences" ? "active" : "fade";
        $training_demand_preferences_tab = $active_tab == "training_demand_preferences" ? "active" : "fade";
        $preference_for_temporary_profiles_tab = $active_tab == "preference_for_temporary_profiles" ? "active" : "fade";
        $meeting_preferences_tab = $active_tab == "meeting_preferences" ? "active" : "fade";
        $training_renewal_preferences_tab = $active_tab == "training_renewal_preferences" ? "active" : "fade";

        $user_field_management_tab_name = $active_tab == "user_field_management" ? "active" : "";
        $training_field_management_tab_name = $active_tab == "training_field_management" ? "active" : "";
        $video_preferences_tab_name = $active_tab == "video_preferences" ? "active" : "";
        $training_demand_preferences_tab_name = $active_tab == "training_demand_preferences" ? "active" : "";
        $preference_for_temporary_profiles_tab_name = $active_tab == "preference_for_temporary_profiles" ? "active" : "";
        $meeting_preferences_tab_name = $active_tab == "meeting_preferences" ? "active" : "";
        $training_renewal_preferences_tab_name = $active_tab == "training_renewal_preferences" ? "active" : "";
        
        $disabled_columns = ['fname', 'lname', 'uid', 'username'];
        $disabled_columns_full = $disabled_columns;

        $renewal_notify_users = User::withoutGlobalScope('default_order')
            ->join('users_roles', 'users.id', '=', 'users_roles.user_id')
            ->whereIn('users_roles.role_id', [Role::SUPER_TRAINER_ROLE_ID, Role::TRAINER_ROLE_ID])
            ->where('users.company_id', $company_id)
            ->where('users.is_deleted', 0)
            ->where('users.status', '!=', 0)
            ->select('users.id', 'users.fname', 'users.lname')
            ->groupBy('users.id', 'users.fname', 'users.lname')
            ->orderBy('users.fname')
            ->orderBy('users.lname')
            ->get();

        $data = compact(
            'admin_views', 
            'admin_view_trainings', 
            'yes_or_no_lists',
            'user_field_management_tab',
            'training_field_management_tab',
            'video_preferences_tab',
            'training_demand_preferences_tab',
            'preference_for_temporary_profiles_tab',
            'meeting_preferences_tab',
            'training_renewal_preferences_tab',
            'user_field_management_tab_name',
            'training_field_management_tab_name',
            'video_preferences_tab_name',
            'training_demand_preferences_tab_name',
            'preference_for_temporary_profiles_tab_name',
            'meeting_preferences_tab_name',
            'training_renewal_preferences_tab_name',
            'disabled_columns',
            'disabled_columns_full',
            'renewal_notify_users'
        );
        return view('admin.view.index', $data);
    }


    /**
     * store
     */
    public function store(Request $request)
    {
        $request_data = $request->all();
        unset($request_data['_token']);
        $id = $request_data['id'];
        $name = $request_data['name'];
        $is_checked = $request_data['is_checked'];

        $admin_view = AdminView::where('id', $id)->first();
        if (!$admin_view)
        {
           return false;
        }
        $admin_view->$name = $is_checked;
        $admin_view->save();
        
        LogService::logUserFieldPreference($admin_view, $name, (bool) $is_checked, Auth::user());
        
        
        // temporary_profil
        $company = $this->company;
        $company->temporary_profil = $request->temporary_profil;
        $company->approbation_process = $request->approbation_process;
        $company->save();

        return true;
    }

    /**
     * store_training
     */
    public function store_training(Request $request)
    {
        $request_data = $request->all();
        unset($request_data['_token']);
        $id = $request_data['id'];
        $name = $request_data['name'];
        $is_checked = $request_data['is_checked'];

        $admin_view_training = AdminViewTraining::where('id', $id)->first();
        if (!$admin_view_training)
        {
           return false;
        }
        $admin_view_training->$name = $is_checked;
        $admin_view_training->save();
        
        LogService::logTrainingFieldPreference($admin_view_training, $name, (bool) $is_checked, Auth::user());


        return true;
    }

    /**
     * store_company
     */
     public function store_company(Request $request)
    {
        $request_data = $request->except(['_token', 'save']);

        if ($request->has('auto_reassign_training')) {
            $ids = $request->input('expiry_notify_user_ids', []);
            if (!is_array($ids)) {
                $ids = $ids === null || $ids === '' ? [] : [$ids];
            }
            $request_data['expiry_notify_user_ids'] = array_values(array_unique(array_filter(array_map('intval', $ids))));
        }

        $company = $this->company;
        $oldValues = [];
        foreach (array_keys($request_data) as $key) {
            $oldValues[$key] = $company->$key;
        }

        foreach ($request_data as $key => $val)
        {
            $company->$key = $val;
        }
        $company->save();

        $changes = $this->buildCompanyPreferenceChanges($request_data, $oldValues);
        if (!empty($changes)) {
            LogService::logCompanyPreferenceChanges(
                $changes,
                $this->resolvePreferenceSectionLabel(array_keys($request_data)),
                Auth::user()
            );
        }
        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

     public function store_temporary_profil(Request $request)
    {
        $request_data = $request->all();
        unset($request_data['_token']);
        $company = $this->company;

        $newValues = [
            'temporary_profil' => $request->temporary_profil,
            'approbation_process' => $request->approbation_process,
        ];
        $oldValues = [
            'temporary_profil' => $company->temporary_profil,
            'approbation_process' => $company->approbation_process,
        ];

        $company->temporary_profil = $request->temporary_profil;
        $company->approbation_process = $request->approbation_process;
        $company->save();

        $changes = $this->buildCompanyPreferenceChanges($newValues, $oldValues);
        if (!empty($changes)) {
            LogService::logCompanyPreferenceChanges(
                $changes,
                __('admin.preference_for_temporary_profiles'),
                Auth::user()
            );
        }

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

    /**
     * set_active_tab
     */
    public function set_active_tab(Request $request)
    {
        session()->put("active_tab", $request->active_tab);
        
        return session()->get("active_tab");
    }
}
