<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Models\Parkings;
use Illuminate\Http\Request;

class ParkingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $parkings = Parkings::latest('created_at')
            ->when($request->has('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10));

        return view('work-card.parkings.index', [
            'parkings' => $parkings
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('work-card.parkings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Parkings::create($request->all());

        return redirect()->route('work-card.parkings.index', ['locale' => app()->getLocale()])->with('success', __('work-card.parkings.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Parkings $parking)
    {
        return view('work-card.parkings.show', [
            'parking' => $parking
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Parkings $parking)
    {
        return view('work-card.parkings.edit', [
            'parking' => $parking
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, Parkings $parking, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $parking->update($request->all());

        return redirect()->route('work-card.parkings.index', ['locale' => app()->getLocale()])->with('success', __('work-card.parkings.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Parkings $parking)
    {
            $parking->delete();

        return redirect()->route('work-card.parkings.index', ['locale' => app()->getLocale()])->with('success', __('work-card.parkings.deleted'));
    }
}
