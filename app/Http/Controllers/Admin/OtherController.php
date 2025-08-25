<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Update;
use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtherController extends Controller
{
    /**
     * info
     */
    public function info()
    {
        $data = array();
        return view('other.info', $data);
    }

    /**
     * update
     */
    public function update()
    {
        $data = array();

        $update_installed = Update::where('status', '=', 'Installed')
            ->orderBy('date', 'desc')
            ->get();
        $update_comming = Update::where('status', '=', 'Comming')
            ->orderBy('date', 'desc')
            ->get();
        
        $data['update_installed'] = $update_installed;
        $data['update_comming'] = $update_comming;
        return view('other.update', $data);
    }

    /**
     * save setting theme
     */
    public function save_setting(Request $request)
    {
        $name = $request->input("name");
        $value = $request->input("value");
        $user_id = Auth::user()->id;
        $user_setting = UserSetting::where('user_id', '=', $user_id)
            ->first();
        $user_setting->$name = $value;
        $user_setting->save();
        echo "$user_setting->id : $name => $value";
    }

    /**
     * apply_setting
     */
    public function apply_setting(Request $request)
    {
        $users = User::where('company_id', $this->company->id)->get();
        foreach ($users as $user)
        {
            if ($this->user->id != $user->id)
            {
                $user_setting = UserSetting::where('user_id', $user->id)->first();
                if ($user_setting)
                {
                    $user_setting->delete();
                }
                OtherController::create_user_setting($user);
            }
        }
    }

    /**
     * create_user_setting
     */
    public static function create_user_setting($user)
    {
        $user_id = $user->id;
        $company_id = $user->company->id;

        $user_setting_model = UserSetting::select('users_settings.*')
            ->leftJoin('users', 'users.id', '=', 'users_settings.user_id')
            ->leftJoin('users_roles', 'users_roles.user_id', '=', 'users.id')
            ->where('users.company_id', $company_id)
            ->whereIn('users_roles.role_id', [1, 7])
            ->orderBy('users_roles.role_id', 'asc')
            ->orderBy('users_settings.user_id', 'asc')
            ->first();
        if ($user_setting_model)
        {
            $user_setting = $user_setting_model->replicate();
            $user_setting->id = $user_id;
            $user_setting->user_id = $user_id;
        }
        else 
        {
            $user_setting = new UserSetting([
                'id' => $user_id,
                'user_id' => $user_id,
                'layout' => 'vertical',
                'sidebar_type' => 'full',
                'boxed_layout' => false,
                'direction' => 'ltr',
                'theme' => 'light',
                'color_theme' => 'Blue_Theme',
                'card_border' => false,
            ]);
        }
        $user_setting->save();

        return $user_setting;
    }

    /**
     * save_custom_color
     */
    public function save_custom_color(Request $request)
    {
        $color_picker_primary = $request->input('color-picker-primary');
        $color_picker_secondary = $request->input('color-picker-secondary');
        $custom_theme_colors = $color_picker_primary . ',' . $color_picker_secondary;
        
        $company = Company::find($this->company->id);
        if (!$company)
        {
            $this->not_found();
        }
        $company->custom_theme_colors = $custom_theme_colors;
        $company->save();

        $user_setting = UserSetting::where('user_id', '=', $this->user->id)->first();
        if (!$user_setting)
        {
            $this->not_found();
        }
        $user_setting->color_theme = 'Custom_Theme';
        $user_setting->save();

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }
}
