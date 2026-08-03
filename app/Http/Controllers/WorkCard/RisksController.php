<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Models\Risks;
use Illuminate\Http\Request;

class RisksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $risks = Risks::latest('created_at')
            ->when($request->has('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10));

        return view('work-card.risks.index', [
            'risks' => $risks
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('work-card.risks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Risks::create($request->all());

        return redirect()->route('work-card.risks.index', ['locale' => app()->getLocale()])->with('success', __('work-card.risks.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Risks $risk)
    {
        return view('work-card.risks.show', [
            'risk' => $risk
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Risks $risk)
    {
        return view('work-card.risks.edit', [
            'risk' => $risk
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, Risks $risk, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $risk->update($request->all());

        return redirect()->route('work-card.risks.index', ['locale' => app()->getLocale()])->with('success', __('work-card.risks.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Risks $risk)
    {
        $risk->delete();

        return redirect()->route('work-card.risks.index', ['locale' => app()->getLocale()])->with('success', __('work-card.risks.deleted'));
    }
}
