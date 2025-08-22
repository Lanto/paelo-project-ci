<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\WorkStatus;
use Illuminate\Http\Request;

class WorkStatusController extends Controller
{
    public function index($locale)
    {
        $workStatuses = WorkStatus::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.work_status', compact('workStatuses', 'locale'));
    }

    public function create($locale)
    {
        return view('management.clasify_and_organise.work_status_create', compact('locale'));
    }

    public function store($locale, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $workStatus = WorkStatus::create([
            'name' => $request->name,
            'company_id' => auth()->user()->company_id,
        ]);

        if ($request->ajax()) {
            return response()->json($workStatus);
        }

        return redirect()->route('work-status.index', $locale)->with('success', 'Work status created successfully.');
    }

    public function edit($locale, $id)
    {
        $workStatus = WorkStatus::where('company_id', auth()->user()->company_id)->findOrFail($id);
        return view('management.clasify_and_organise.work_status_edit', compact('workStatus', 'locale'));
    }

    public function update($locale, Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $workStatus = WorkStatus::where('company_id', auth()->user()->company_id)->findOrFail($id);
        $workStatus->update(['name' => $request->name]);

        if ($request->ajax()) {
            return response()->json($workStatus);
        }

        return redirect()->route('work-status.index', $locale)->with('success', 'Work status updated successfully.');
    }

    public function destroy($locale, $id)
    {
        $workStatus = WorkStatus::where('company_id', auth()->user()->company_id)->findOrFail($id);
        $workStatus->delete();

        return redirect()->route('work-status.index', $locale)->with('success', 'Work status deleted successfully.');
    }
}