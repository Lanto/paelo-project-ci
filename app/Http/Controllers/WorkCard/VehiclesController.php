<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WorkCard\Concerns\EnsuresCurrentCompany;
use App\Http\Requests\WorkCard\CatalogItemRequest;
use App\Models\Vehicles;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehiclesController extends Controller
{
    use EnsuresCurrentCompany;

    public function index(Request $request)
    {
        $vehicles = Vehicles::query()
            ->forCurrentCompany()
            ->latest('created_at')
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->name.'%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('work-card.vehicles.index', [
            'vehicles' => $vehicles,
        ]);
    }

    public function create()
    {
        return view('work-card.vehicles.create');
    }

    public function store(CatalogItemRequest $request)
    {
        $vehicle = Vehicles::create($request->validated());
        LogService::logWorkCardCatalog('created', $vehicle, Auth::user());

        return redirect()->route('work-card.vehicles.index', ['locale' => app()->getLocale()])->with('success', __('work_card.vehicles.created'));
    }

    public function show($locale, Vehicles $vehicle)
    {
        $this->ensureCurrentCompany($vehicle);

        return view('work-card.vehicles.show', [
            'vehicle' => $vehicle,
        ]);
    }

    public function edit($locale, Vehicles $vehicle)
    {
        $this->ensureCurrentCompany($vehicle);

        return view('work-card.vehicles.edit', [
            'vehicle' => $vehicle,
        ]);
    }

    public function update($locale, Vehicles $vehicle, CatalogItemRequest $request)
    {
        $this->ensureCurrentCompany($vehicle);
        $vehicle->update($request->validated());
        LogService::logWorkCardCatalog('updated', $vehicle, Auth::user());

        return redirect()->route('work-card.vehicles.index', ['locale' => app()->getLocale()])->with('success', __('work_card.vehicles.updated'));
    }

    public function destroy($locale, Vehicles $vehicle)
    {
        $this->ensureCurrentCompany($vehicle);
        LogService::logWorkCardCatalog('deleted', $vehicle, Auth::user());
        $vehicle->delete();

        return redirect()->route('work-card.vehicles.index', ['locale' => app()->getLocale()])->with('success', __('work_card.vehicles.deleted'));
    }
}
