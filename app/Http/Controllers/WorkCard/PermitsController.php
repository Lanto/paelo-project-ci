<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WorkCard\Concerns\EnsuresCurrentCompany;
use App\Http\Requests\WorkCard\CatalogItemRequest;
use App\Models\Permits;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermitsController extends Controller
{
    use EnsuresCurrentCompany;

    public function index(Request $request)
    {
        $permits = Permits::query()
            ->forCurrentCompany()
            ->latest('created_at')
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->name.'%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('work-card.permits.index', [
            'permits' => $permits,
        ]);
    }

    public function create()
    {
        return view('work-card.permits.create');
    }

    public function store($locale, CatalogItemRequest $request)
    {
        $permit = Permits::create($request->validated());
        LogService::logWorkCardCatalog('created', $permit, Auth::user());

        return redirect()->route('work-card.permits.index', ['locale' => app()->getLocale()])->with('success', __('work_card.permits.created'));
    }

    public function show($locale, Permits $permit)
    {
        $this->ensureCurrentCompany($permit);

        return view('work-card.permits.show', [
            'permit' => $permit,
        ]);
    }

    public function edit($locale, Permits $permit)
    {
        $this->ensureCurrentCompany($permit);

        return view('work-card.permits.edit', [
            'permit' => $permit,
        ]);
    }

    public function update($locale, Permits $permit, CatalogItemRequest $request)
    {
        $this->ensureCurrentCompany($permit);
        $permit->update($request->validated());
        LogService::logWorkCardCatalog('updated', $permit, Auth::user());

        return redirect()->route('work-card.permits.index', ['locale' => app()->getLocale()])->with('success', __('work_card.permits.updated'));
    }

    public function destroy($locale, Permits $permit)
    {
        $this->ensureCurrentCompany($permit);
        LogService::logWorkCardCatalog('deleted', $permit, Auth::user());
        $permit->delete();

        return redirect()->route('work-card.permits.index', ['locale' => app()->getLocale()])->with('success', __('work_card.permits.deleted'));
    }
}
