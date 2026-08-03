<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Models\Tools;
use Illuminate\Http\Request;

class ToolsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tools = Tools::latest('created_at')
            ->when($request->has('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10));

        return view('work-card.tools.index', [
            'tools' => $tools
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('work-card.tools.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Tools::create($validated);

        return redirect()->route('work-card.tools.index', ['locale' => app()->getLocale()])->with('success', __('work_card.tools.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Tools $tools)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Tools $tool)
    {
        return view('work-card.tools.edit', [
            'tool' => $tool
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, Tools $tool, Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $tool->update($validated);

        return redirect()->route('work-card.tools.index', ['locale' => app()->getLocale()])->with('success', __('work_card.tools.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Tools $tool)
    {
        $tool->delete();

        return redirect()->route('work-card.tools.index', ['locale' => app()->getLocale()])->with('success', __('work_card.tools.deleted'));
    }
}
