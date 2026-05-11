<?php

namespace App\Http\Controllers;

use App\Models\TimeBank;
use App\Models\TimeBankGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;

class TimeBankController extends Controller
{
    /**
     * index
     */
    public function index(Request $request)
    {
        $qb_time_banks_groups = TimeBankGroup::where('company_id', $this->company->id);
        $name = $request->input('name') ?? $request->name;
        $request_data = $request->all();
        Session::put('time_bank_filter', $request_data);
        
        if ($name)
        {
            $qb_time_banks_groups = $qb_time_banks_groups->where('name', 'like', '%' . $name . '%');
            $qb_time_banks_groups = $qb_time_banks_groups->orWhere('description', 'like', '%' . $name . '%');
        }

        $time_banks_groups = $qb_time_banks_groups->paginate($this->setting->paginate);

        $result = TimeBank::selectRaw('
            SUM(spent) AS total_spent,
            SUM(estimated) AS total_estimated
        ')->where('company_id', $this->company->id)->first();
        $total_spent = $result->total_spent;
        $total_estimated = $result->total_estimated;

        $result = TimeBankGroup::selectRaw('
            SUM(global) AS total_global
        ')->where('company_id', $this->company->id)->first();
        $total_global = $result->total_global;
        $total_remaining = $total_global - $total_spent;

        $states = [1 => __('other.to_do'), 2 => __('other.in_progress'), 3 => __('other.completed')];

        $data = compact('time_banks_groups', 'states', 'name', 'total_spent', 'total_estimated', 'total_global', 'total_remaining');

        return view('other.time-bank', $data);
    }

    /**
     * edit
     */
    public function edit(Request $request)
    {
        $id = $request->id;

        $time_bank = TimeBank::find($id);
        if ($time_bank)
        {
            $this->check_company($time_bank);
            $time_bank->name_group = $time_bank->time_bank_group->name;
        }
        else
        {
            $this->not_found();
        }

        return $time_bank;
    }

    /**
     * edit_group
     */
    public function edit_group(Request $request)
    {
        $id = $request->id;

        $time_bank_group = TimeBankGroup::find($id);
        if ($time_bank_group)
        {
            $this->check_company($time_bank_group);
        }
        else
        {
            $this->not_found();
        }

        return $time_bank_group;
    }

    /**
     * store
     */
    public function store(Request $request)
    {
        $id = $request->input('id') ?? null;
        $group_id = $request->input('group_id') ?? null;
        $name = $request->input('name') ?? null;
        $state = $request->input('state') ?? null;
        $spent = $request->input('spent') ?? null;
        $estimated = $request->input('estimated') ?? null;

        if ($id)
        {
            $time_bank = TimeBank::find($id);
            if ($time_bank)
            {
                $this->check_company($time_bank);
            }
            else
            {
                $this->not_found();
            }
        }
        else 
        {
            $time_bank = new TimeBank();
            $time_bank->company_id = $this->company->id;
            $time_bank->time_bank_group_id = $group_id;
        }

        $time_bank->name = $name;
        $time_bank->state = $state;
        $time_bank->spent = $spent;
        $time_bank->estimated = $estimated;
        $time_bank->save();

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }
    
    /**
     * store_group
     */
    public function store_group(Request $request)
    {
        $id = $request->input('id') ?? null;
        $name = $request->input('name') ?? null;
        $description = $request->input('description') ?? null;
        $global = $request->input('global') ?? null;

        if ($id)
        {
            $time_bank_group = TimeBankGroup::find($id);
            if ($time_bank_group)
            {
                $this->check_company($time_bank_group);
            }
            else
            {
                $this->not_found();
            }
        }
        else 
        {
            $time_bank_group = new TimeBankGroup();
            $time_bank_group->company_id = $this->company->id;
        }

        $time_bank_group->name = $name;
        $time_bank_group->description = $description;
        $time_bank_group->global = $global;
        $time_bank_group->save();

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        $time_bank = TimeBank::find($id);
        if ($time_bank) 
        {
            $this->check_company($time_bank);
            $time_bank->delete();
            return redirect()->back()->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->back()->with('error', __('message.error_deleting'));
        }
    }

    /**
     * destroy_group
     */
    public function destroy_group(Request $request)
    {
        $id = $request->id;
        $time_bank_group = TimeBankGroup::find($id);
        if ($time_bank_group) 
        {
            $this->check_company($time_bank_group);
            $time_bank_group->delete();
            return redirect()->back()->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->back()->with('error', __('message.error_deleting'));
        }
    }

    /**
     * export
     */
    public function export(Request $request)
    {
        $qb_time_banks_groups = TimeBankGroup::where('company_id', $this->company->id);
        $request_data = Session::get('time_bank_filter', []);
        $name = $request_data['name'] ?? '';

        $states = [1 => __('other.to_do'), 2 => __('other.in_progress'), 3 => __('other.completed')];

        if ($name)
        {
            $qb_time_banks_groups = $qb_time_banks_groups->where('name', 'like', '%' . $name . '%');
            $qb_time_banks_groups = $qb_time_banks_groups->orWhere('description', 'like', '%' . $name . '%');
        }

        $time_banks_groups = $qb_time_banks_groups->get();

        $data = [
            [
                __("other.task_name"),
                __("other.state"),
                __("other.time_spent"),
                __("other.estimated_time"),
                __("other.remaining_time")
            ]
        ];
        
        $group_total_spent = 0;
        $group_total_estimated = 0;
        $group_total_remaining = 0;
        foreach ($time_banks_groups as $time_bank_group)
        {
            $data['group' . $time_bank_group->id] = [
                $time_bank_group->name,
                '',
                '',
                '',
                ''
            ];
            $total_spent = 0;
            $total_estimated = 0;
            foreach ($time_bank_group->time_banks as $time_bank)
            {
                $data[$time_bank->id] = [
                    $time_bank->name,
                    $states[$time_bank->state] ?? '',
                    $time_bank->spent,
                    $time_bank->estimated,
                    ''
                ];
                $total_spent += $time_bank->spent;
                $total_estimated = $time_bank->estimated;
            }
            $total_remaining = $time_bank_group->global - $total_spent;

            $data['group' . $time_bank_group->id] = [
                $time_bank_group->name,
                '',
                $total_spent,
                $total_estimated,
                $total_remaining
            ];

            $group_total_spent += $total_spent;
            $group_total_estimated += $total_estimated;
            $group_total_remaining += $total_remaining;
        }

        $data['total'] = [
                strtoupper(__('app.total')),
                '',
                $group_total_spent,
                $group_total_estimated,
                $group_total_remaining
            ];

        $filename = "export_time_bank_" . date('Ymd_His') . ".csv";

        $handle = fopen($filename, 'w+');
        foreach ($data as $row) 
        {
            fputcsv($handle, $row);
        }
        fclose($handle);

        return Response::download($filename)->deleteFileAfterSend();
    }
}
