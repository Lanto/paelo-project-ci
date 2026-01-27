<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminView;
use App\Models\AdminViewTraining;
use App\Models\RList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminViewController extends Controller
{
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

        $user_field_management_tab_name = $active_tab == "user_field_management" ? "active" : "";
        $training_field_management_tab_name = $active_tab == "training_field_management" ? "active" : "";
        $video_preferences_tab_name = $active_tab == "video_preferences" ? "active" : "";
        $training_demand_preferences_tab_name = $active_tab == "training_demand_preferences" ? "active" : "";
        $preference_for_temporary_profiles_tab_name = $active_tab == "preference_for_temporary_profiles" ? "active" : "";
        $meeting_preferences_tab_name = $active_tab == "meeting_preferences" ? "active" : "";
        
        $disabled_columns = ['fname', 'lname', 'uid'];
        $disabled_columns_full = array_merge($disabled_columns, ['username']);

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
            'user_field_management_tab_name',
            'training_field_management_tab_name',
            'video_preferences_tab_name',
            'training_demand_preferences_tab_name',
            'preference_for_temporary_profiles_tab_name',
            'meeting_preferences_tab_name',
            'disabled_columns',
            'disabled_columns_full'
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

        return true;
    }

    /**
     * store_company
     */
    public function store_company(Request $request)
    {
        $request_data = $request->all();
        unset($request_data['_token']);
        $save = $request_data['save'];
        unset($request_data['save']);

        $company = $this->company;
        foreach ($request_data as $key => $val)
        {
            $company->$key = $val;
        }
        $company->save();

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

    public function store_temporary_profil(Request $request)
    {
        $request_data = $request->all();
        unset($request_data['_token']);
        $company = $this->company;
        $company->temporary_profil = $request->temporary_profil;
        $company->approbation_process = $request->approbation_process;
        $company->save();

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
