<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Models\ControlWays;
use Illuminate\Http\Request;

class ControlWaysController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $controlWays = ControlWays::latest('created_at')
            ->when($request->has('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10));

        return view('work-card.control-ways.index', [
            'controlWays' => $controlWays
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('work-card.control-ways.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        ControlWays::create($request->all());

        return redirect()->route('work-card.control-ways.index', ['locale' => app()->getLocale()])->with('success', __('work-card.control-ways.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, ControlWays $controlWay)
    {
        return view('work-card.control-ways.show', [
            'controlWay' => $controlWay
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, ControlWays $controlWay)
    {
        return view('work-card.control-ways.edit', [
            'controlWay' => $controlWay
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, ControlWays $controlWay, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $controlWay->update($request->all());

        return redirect()->route('work-card.control-ways.index', ['locale' => app()->getLocale()])->with('success', __('work-card.control-ways.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, ControlWays $controlWay)
    {
        $controlWay->delete();

        return redirect()->route('work-card.control-ways.index', ['locale' => app()->getLocale()])->with('success', __('work-card.control-ways.deleted'));
    }
}
