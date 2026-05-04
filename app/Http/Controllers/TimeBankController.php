<?php

namespace App\Http\Controllers;

use App\Models\TimeBank;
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
        $qb_time_banks = TimeBank::where('company_id', $this->company->id);
        $name = $request->input('name') ?? $request->name;
        $state = $request->input('state') ?? $request->state;
        $request_data = $request->all();
        Session::put('time_bank_filter', $request_data);
        
        if ($name)
        {
            $qb_time_banks = $qb_time_banks->where('name', 'like', '%' . $name . '%');
        }
        if ($state != "")
        {
            $qb_time_banks = $qb_time_banks->where('state', '=', $state);
        }

        $total_spent = 0;
        $total_estimated = 0;
        foreach ($qb_time_banks->get() as $time_bank)
        {
            $total_spent += $time_bank->spent;
            $total_estimated += $time_bank->estimated;
        }

        $time_banks = $qb_time_banks->paginate($this->setting->paginate);

        $states = [1 => __('other.to_do'), 2 => __('other.in_progress'), 3 => __('other.completed')];

        $data = compact('time_banks', 'states', 'name', 'state', 'total_spent', 'total_estimated');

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
        }
        else
        {
            $this->not_found();
        }

        return $time_bank;
    }

    /**
     * store
     */
    public function store(Request $request)
    {
        $id = $request->input('id') ?? null;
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
        }

        $time_bank->name = $name;
        $time_bank->state = $state;
        $time_bank->spent = $spent;
        $time_bank->estimated = $estimated;
        $time_bank->save();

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
     * export
     */
    public function export(Request $request)
    {
        $request_data = Session::get('time_bank_filter', []);
        $name = $request_data['name'] ?? '';
        $state = $request_data['state'] ?? '';

        $states = [1 => __('other.to_do'), 2 => __('other.in_progress'), 3 => __('other.completed')];

        $qb_time_banks = TimeBank::where('company_id', $this->company->id);
        if ($name)
        {
            $qb_time_banks = $qb_time_banks->where('name', 'like', '%' . $name . '%');
        }
        if ($state != "")
        {
            $qb_time_banks = $qb_time_banks->where('state', '=', $state);
        }
        $time_banks = $qb_time_banks->get();

        $total_spent = 0;
        $total_estimated = 0;
        foreach ($time_banks as $time_bank)
        {
            $total_spent += $time_bank->spent;
            $total_estimated += $time_bank->estimated;
        }

        $data = [
            [
                __("other.task_name"),
                __("other.state"),
                __("other.time_spent"),
                __("other.estimated_time")
            ]
        ];
        
        foreach ($time_banks as $time_bank)
        {
            $data[$time_bank->id] = [
                $time_bank->name,
                $states[$time_bank->state] ?? '',
                $time_bank->spent,
                $time_bank->estimated
            ];
        }

        $data['total'] = [
                strtoupper(__('app.total')),
                '',
                $total_spent,
                $total_estimated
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
