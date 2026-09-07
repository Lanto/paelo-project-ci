<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WorkCard\Concerns\EnsuresCurrentCompany;
use App\Http\Requests\WorkCard\CatalogItemRequest;
use App\Models\Parkings;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParkingsController extends Controller
{
    use EnsuresCurrentCompany;

    public function index(Request $request)
    {
        $parkings = Parkings::query()
            ->forCurrentCompany()
            ->latest('created_at')
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->name.'%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('work-card.parkings.index', [
            'parkings' => $parkings,
        ]);
    }

    public function create()
    {
        return view('work-card.parkings.create');
    }

    public function store(CatalogItemRequest $request)
    {
        $parking = Parkings::create($request->validated());
        LogService::logWorkCardCatalog('created', $parking, Auth::user());

        return redirect()->route('work-card.parkings.index', ['locale' => app()->getLocale()])->with('success', __('work_card.parkings.created'));
    }

    public function show($locale, Parkings $parking)
    {
        $this->ensureCurrentCompany($parking);

        return view('work-card.parkings.show', [
            'parking' => $parking,
        ]);
    }

    public function edit($locale, Parkings $parking)
    {
        $this->ensureCurrentCompany($parking);

        return view('work-card.parkings.edit', [
            'parking' => $parking,
        ]);
    }

    public function update($locale, Parkings $parking, CatalogItemRequest $request)
    {
        $this->ensureCurrentCompany($parking);
        $parking->update($request->validated());
        LogService::logWorkCardCatalog('updated', $parking, Auth::user());

        return redirect()->route('work-card.parkings.index', ['locale' => app()->getLocale()])->with('success', __('work_card.parkings.updated'));
    }

    public function destroy($locale, Parkings $parking)
    {
        $this->ensureCurrentCompany($parking);
        LogService::logWorkCardCatalog('deleted', $parking, Auth::user());
        $parking->delete();

        return redirect()->route('work-card.parkings.index', ['locale' => app()->getLocale()])->with('success', __('work_card.parkings.deleted'));
    }
}
