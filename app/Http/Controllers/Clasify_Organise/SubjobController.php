<?php

namespace App\Http\Controllers\Clasify_Organise;

use App\Http\Controllers\Controller;
use App\Models\Subjob;
use Illuminate\Http\Request;

class SubjobController extends Controller
{
    public function index($locale)
    {
        $subjobs = Subjob::where('company_id', auth()->user()->company_id)->get();
        return view('management.clasify_and_organise.subjobs', compact('subjobs', 'locale'));
    }

    public function store($locale, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $subjob = Subjob::create([
            'name' => $request->name,
            'company_id' => auth()->user()->company_id,
        ]);

        return redirect()->route('subjobs.index', $locale)->with('success', 'Subjob created successfully.');
    }

    public function update($locale, Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $subjob = Subjob::where('company_id', auth()->user()->company_id)->findOrFail($id);
        $subjob->update(['name' => $request->name]);

        return redirect()->route('subjobs.index', $locale)->with('success', 'Subjob updated successfully.');
    }

    public function destroy($locale, $id)
    {
        $subjob = Subjob::where('company_id', auth()->user()->company_id)->findOrFail($id);
        $subjob->delete();

        return redirect()->route('subjobs.index', $locale)->with('success', 'Subjob deleted successfully.');
    }
}
