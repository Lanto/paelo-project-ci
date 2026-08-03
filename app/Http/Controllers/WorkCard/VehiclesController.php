<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Models\Vehicles;
use Illuminate\Http\Request;

class VehiclesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $vehicles = Vehicles::latest('created_at')
            ->when($request->has('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10));

        return view('work-card.vehicles.index', [
            'vehicles' => $vehicles
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('work-card.vehicles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Vehicles::create($request->all());

        return redirect()->route('work-card.vehicles.index', ['locale' => app()->getLocale()])->with('success', __('work-card.vehicles.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Vehicles $vehicle)
    {
        return view('work-card.vehicles.show', [
            'vehicle' => $vehicle
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Vehicles $vehicle)
    {
        return view('work-card.vehicles.edit', [
            'vehicle' => $vehicle
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, Vehicles $vehicle, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $vehicle->update($request->all());

        return redirect()->route('work-card.vehicles.index', ['locale' => app()->getLocale()])->with('success', __('work-card.vehicles.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Vehicles $vehicle)
    {
        $vehicle->delete();

        return redirect()->route('work-card.vehicles.index', ['locale' => app()->getLocale()])->with('success', __('work-card.vehicles.deleted'));
    }
}
