<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Models\Permits;
use Illuminate\Http\Request;

class PermitsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $permits = Permits::latest('created_at')
            ->when($request->has('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10));

        return view('work-card.permits.index', [
            'permits' => $permits
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('work-card.permits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($locale, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Permits::create($request->all());

        return redirect()->route('work-card.permits.index', ['locale' => app()->getLocale()])->with('success', __('work-card.permits.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Permits $permit)
    {
        return view('work-card.permits.show', [
            'permit' => $permit
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(   $locale, Permits $permit)
    {
        return view('work-card.permits.edit', [
            'permit' => $permit
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, Permits $permit, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $permit->update($request->all());

        return redirect()->route('work-card.permits.index', ['locale' => app()->getLocale()])->with('success', __('work-card.permits.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Permits $permit)
    {
        $permit->delete();

        return redirect()->route('work-card.permits.index', ['locale' => app()->getLocale()])->with('success', __('work-card.permits.deleted'));
    }
}
