<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportEntry;
use Illuminate\Http\Request;

class ReportEntryController extends Controller
{
    /**
     * create
     */
    public function create(Request $request)
    {
        $data = [];

        $report_id = $request->report_id;
        $report = Report::find($report_id);
        if ($report) 
        {
            $this->check_company($report);
            
            $data['report'] = $report;
        }
        else
        {
            $this->not_found();
        }

        return view('training.report-entry-edit', $data);
    }

    /**
     * edit
     */
    public function edit(Request $request)
    {
        $data = [];

        $id = $request->id;
        $report_id = $request->report_id;
        $report = Report::find($report_id);
        if ($report)
        {
            $this->check_company($report);
            
            $report_entry = ReportEntry::find($id);

            $data['report'] = $report;
            $data['report_entry'] = $report_entry;
        }
        else
        {
            $this->not_found();
        }

        return view('training.report-entry-edit', $data);
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        $id = $request->input('id');
        $report_id = $request->input('report_id');

        $validation = [
            'task' => 'required'
        ];
        $validated = $request->validate($validation);

        $report = Report::find($report_id);
        if ($report) 
        {
            $this->check_company($report);

            $report_entry = ReportEntry::find($id);

            $data = $request->all();
            unset($data['_token']);
            unset($data['id']);

            $data = $this->get_not_null($data);
            if ($report_entry)
            {
                $report_entry->update($data);
            }
            else
            {
                $last_report_field = ReportEntry::where('report_id', $report_id)->orderBy('order', 'DESC')->limit(1)->first();
                $order = 0;
                if ($last_report_field)
                {
                    $order = $last_report_field->order;
                }
                $data['order'] = $order + 1;
                
                $report_entry = ReportEntry::create($data);
            }
        }
        else
        {
            $this->not_found();
        }
        
        return redirect()->route('report.view', [$locale, $report_id])->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $report_id = $request->report_id;
        $report_entry = ReportEntry::find($id);

        if ($report_entry) 
        {
            $report_entry->delete();

            return redirect()->route('report.view', [$locale, $report_id])->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->route('report.view', [$locale, $report_id])->with('error', __('message.error_deleting'));
        }
    }

    /**
     * move
     */
    public function move(Request $request)
    {
        $id = $request->id;
        $type = $request->type;
        
        $report_entry = ReportEntry::find($id);
        if ($report_entry)
        {
            $report_entries = $report_entry->report->report_entries;
            
            $report_entries_ordered = [];
            $position = 0;
            foreach ($report_entries as $i => $report_entry_line)
            {
                if ($report_entry_line->id == $report_entry->id)
                {
                    $position = $i;
                }
                $report_entries_ordered[$i] = $report_entry_line;
            }

            if ($type == 'up')
            {
                $report_entry_prev = $report_entries_ordered[$position - 1];
                $report_entry_curr = $report_entries_ordered[$position];
                $report_entries_ordered[$position - 1] = $report_entry_curr;
                $report_entries_ordered[$position] = $report_entry_prev;
            }
            if ($type == 'down')
            {
                $report_entry_curr = $report_entries_ordered[$position];
                $report_entry_next = $report_entries_ordered[$position + 1];
                $report_entries_ordered[$position] = $report_entry_next;
                $report_entries_ordered[$position + 1] = $report_entry_curr;
            }

            foreach ($report_entries_ordered as $i=> $report_entry)
            {
                $report_entry->order = $i + 1;
                $report_entry->save();
            }
        }

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }
}
