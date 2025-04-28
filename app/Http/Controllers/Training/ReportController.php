<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $data;

    /**
     * contruct
     */
    public function __construct(Request $request)
    {
        parent::__construct($request);

        parent::__construct($request);

        $data = array();
        
        $data['category'] = Category::find(8);

        $this->data = $data;
    }

    /**
     * create
     */
    public function create(Request $request)
    {
        $data = $this->data;

        return view('training.report-edit', $data);
    }

    /**
     * edit
     */
    public function edit(Request $request)
    {
        $data = $this->data;

        $report = Report::find($request->id);
        if ($report) 
        {
            $this->check_company($report);
            
            $data['report'] = $report;
        }
        else
        {
            $this->not_found();
        }

        return view('training.report-edit', $data);
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        $id = $request->input('id');
        $report = Report::find($id);

        $validation = [
            'name' => 'required'
        ];

        $validated = $request->validate($validation);

        $data = $request->all();
        unset($data['_token']);
        unset($data['id']);

        if (!$report)
        {
            $data['company_id'] = $this->company->id;
        }

        $data = $this->get_not_null($data);
        if ($report) 
        {
            $this->check_company($report);
            
            $report->update($data);
        }
        else
        {
            $report = Report::create($data);
        }
        
        return redirect()->route('training.index', $locale)->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $report = Report::find($id);

        if ($report) 
        {
            $this->check_company($report);

            foreach ($report->report_entries as $report_entry)
            {
                $report_entry->delete();
            }

            $report->delete();

            return redirect()->route('training.index', $locale)->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->route('training.index', $locale)->with('error', __('message.error_deleting'));
        }
    }

    /**
     * view
     */
    public function view(Request $request)
    {
        $data = $this->data;

        $report = Report::find($request->id);
        if ($report) 
        {
            $this->check_company($report);
            
            $data['report'] = $report;

            $report_entries_modules = [];
            foreach ($report->report_entries as $report_entry)
            {
                if ($report_entry->module && $report_entry->module_note)
                {
                    $name = $report_entry->module . " => " . $report_entry->module_note;
                }
                else
                {
                    if ($report_entry->module)
                    {
                        $name = $report_entry->module;
                    }
                    else
                    {
                        $name = $report_entry->module_note;
                    }
                }
                $report_entries_modules[$name][$report_entry->id] = $report_entry;
            }

            $data['report_entries_modules'] = $report_entries_modules;
        }
        else
        {
            $this->not_found();
        }

        return view('training.report-view', $data);
    }

    /**
     * archive
     */
    public function archive(Request $request, $locale)
    {
        $report_id = $request->input('training_id') ?? $request->training_id;
        $report = Report::find($report_id);
        
        if ($report)
        {
            $report->is_archived = 1;
            $report->save();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * unarchive
     */
    public function unarchive(Request $request, $locale)
    {
        $report_id = $request->input('training_id') ?? $request->training_id;
        $report = Report::find($report_id);
        
        if ($report)
        {
            $report->is_archived = 0;
            $report->save();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }
}
