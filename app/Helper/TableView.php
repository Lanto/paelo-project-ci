<?php 

namespace App\Helper;

use App\Models\AdminView;
use App\Models\AdminViewTraining;
use Illuminate\Support\Facades\Auth;

class TableView 
{
    /**
     * add_sorter
     */
    public static function add_sorter($column, $label, $route, $sort_by, $sort_order)
    {
        $request_body = request()->all();
        $request_route = request()->route()->parameters();
        $request_data = array_merge($request_body, $request_route);
        unset($request_data['sort_by']);
        unset($request_data['sort_order']);
        $locale = app()->getLocale();

        $route_param = ['locale' => $locale, 'sort_by' => $column, 'sort_order' => $sort_by === $column && $sort_order === 'asc' ? 'desc' : 'asc'];
        $route_param = array_merge($route_param, $request_data);
        $route = route($route, $route_param);

        $label = __($label);

        $sort_icon = "";
        if ($sort_by === $column)
        {
            $sort_icon = '<i class="fa fa-' . ($sort_order === "asc" ? "arrow-up" : "arrow-down") . '"></i>';
        }
        
        $result = '<a href="' . $route . '"> ' . $label . ' ' . $sort_icon . '</a>';

        return $result;
    }

    /**
     * add_sort
     */
    public static function add_sort($column, $label, $data_sort)
    {
        $route = $data_sort['route']?? false;
        $sort_by = $data_sort['sort_by'] ?? false;
        $sort_order = $data_sort['sort_order'] ?? false;
        
        return self::add_sorter($column, $label, $route, $sort_by, $sort_order);
    }

    /**
     * is_visible
     */
    public static function is_visible($visible_name, $column_name=false)
    {
        $user = Auth::user();
        $admin_views = AdminView::where('company_id', $user->company->id)->get()->keyBy('column_name')->toArray();
        
        if (!count($admin_views))
        {
            $default_admin_views = AdminView::whereNull('company_id')->get();
            foreach ($default_admin_views as $default_admin_view)
            {
                $admin_view = $default_admin_view->replicate();
                $admin_view->company_id = $user->company->id;
                $admin_view->save();
            }

            $admin_views = AdminView::where('company_id', $user->company->id)->get()->keyBy('column_name')->toArray();
        }
        
        if ($column_name)
        {
            $is_visible = $admin_views[$column_name][$visible_name] ?? 0;
            return $is_visible;
        }
        else 
        {
            $list_admin_views = [];
            foreach ($admin_views as $admin_view)
            {
                $list_admin_views['is_visible_' . $admin_view['column_name']] = $admin_view[$visible_name];
            }
            return $list_admin_views;
        }
    }

    /**
     * is_visible_training
     */
    public static function is_visible_training($visible_name, $column_name=false)
    {
        $user = Auth::user();
        $companyId = $user->company->id;
        $admin_view_trainings = AdminViewTraining::where('company_id', $companyId)->get()->keyBy('column_name');

        $missing = false;
        foreach (AdminViewTraining::whereNull('company_id')->get() as $default_admin_view_training) {
            if ($admin_view_trainings->has($default_admin_view_training->column_name)) {
                continue;
            }

            $admin_view_training = $default_admin_view_training->replicate();
            $admin_view_training->company_id = $companyId;
            $admin_view_training->save();
            $missing = true;
        }

        if ($missing) {
            $admin_view_trainings = AdminViewTraining::where('company_id', $companyId)->get()->keyBy('column_name');
        }

        $admin_view_trainings = $admin_view_trainings->toArray();

        if ($column_name)
        {
            $is_visible = $admin_view_trainings[$column_name][$visible_name] ?? 0;
            return $is_visible;
        }
        else 
        {
            $list_admin_view_trainings = [];
            foreach ($admin_view_trainings as $admin_view_training)
            {
                $list_admin_view_trainings['is_visible_' . $admin_view_training['column_name']] = $admin_view_training[$visible_name];
            }
            return $list_admin_view_trainings;
        }
    }
}

?>