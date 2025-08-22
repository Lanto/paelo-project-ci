<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use App\Models\UserReport;
use App\Models\UserReportTask;
use Illuminate\Http\Request;

class UserReportController extends Controller
{
    /**
     * create
     */
    public function create(Request $request)
    {
        $data = [];

        $user_id = $request->user_id;
        $category_id = $request->category_id;

        $user = User::find($user_id);
        $category = Category::find($category_id);
        if ($user && $category)
        {
            $this->check_company($user);
            $data["user"] = $user;
            $data["category"] = $category;
            $reports = Report::select('reports.*')
                            ->leftJoin('user_reports', function ($join) use ($user_id) {
                                $join->on('user_reports.report_id', '=', 'reports.id')
                                    ->where('user_reports.user_id', '=', $user_id);
                            })
                            ->whereNull('user_reports.id')
                            ->where('reports.company_id', $this->company->id)
                            ->orderBy('reports.name', 'ASC')
                            ->get();
            $data["reports"] = $reports;
        }
        else
        {
            $this->not_found();
        }

        return view('training.user-report.create', $data);
    }

    /**
     * view
     */
    public function view(Request $request)
    {
        $data = [];
        $id = $request->id ?? false;
        if ($id)
        {
            $user_report = UserReport::find($id);
            if ($user_report)
            {
                $user_report_tasks = [];

                foreach ($user_report->user_report_tasks as $user_report_task)
                {
                    if ($user_report_task->module && $user_report_task->module_note)
                    {
                        $name = $user_report_task->module . " => " . $user_report_task->module_note;
                    }
                    else
                    {
                        if ($user_report_task->module)
                        {
                            $name = $user_report_task->module;
                        }
                        else
                        {
                            $name = $user_report_task->module_note;
                        }
                    }
                    $user_report_tasks[$name][$user_report_task->id] = $user_report_task;
                }

                $data['user_report_tasks'] = $user_report_tasks;
                $data['user_report'] = $user_report;
                
                return view('training.user-report.view', $data);
            }
        }
        
        $this->not_found();
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        $user_id = $request->user_id;
        $report_id = $request->report_id;
        
        $user = User::find($user_id);
        if ($user)
        {
            $this->check_company($user);

            $reports = Report::whereIn('id', $report_id)->get();
            foreach ($reports as $report)
            {
                $user_report = new UserReport();
                $user_report->user_id = $user->id;
                $user_report->report_id = $report->id;
                $user_report->responsible = $this->user->id;
                $user_report->date = date('Y-m-d');
                $user_report->hour = date('H:i:s');
                $user_report->save();

                foreach ($report->report_entries as $report_entry)
                {
                    $user_report_task = new UserReportTask();
                    $user_report_task->report_id = $report->id;
                    $user_report_task->task_id = $report_entry->id;
                    $user_report_task->name = $report_entry->task;
                    $user_report_task->reference = $report_entry->reference;
                    $user_report_task->order = $report_entry->order;
                    $user_report_task->module = $report_entry->module;
                    $user_report_task->module_note = $report_entry->module_note;
                    $user_report_task->user_report_id = $user_report->id;
                    $user_report_task->save();
                }
            }
        }
        else
        {
            $this->not_found();
        }
        return redirect()->route('assign-users.view', [$locale, $user_id])->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $user_report = UserReport::find($id);

        if ($user_report) 
        {
            $this->check_company($user_report);

            $user_id = $user_report->user_id;

            foreach ($user_report->user_report_tasks as $user_report_task)
            {
                $user_report_task->delete();
            }
            
            $user_report->delete();
            
            return redirect()->route('assign-users.view', [$locale, $user_id])->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            $this->not_found();
        }
    }

    /**
     * enable
     */
    public function enable(Request $request)
    {
        $id = $request->id;
        $user_report = UserReport::find($id);
        
        if ($user_report)
        {
            $this->check_company($user_report);

            $user_report->active = 1;
            $user_report->save();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * disable
     */
    public function disable(Request $request)
    {
        $id = $request->id;
        $user_report = UserReport::find($id);
        
        if ($user_report)
        {
            $this->check_company($user_report);

            $user_report->active = 0;
            $user_report->save();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }
}
