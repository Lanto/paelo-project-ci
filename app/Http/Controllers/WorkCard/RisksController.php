<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WorkCard\Concerns\EnsuresCurrentCompany;
use App\Http\Requests\WorkCard\CatalogItemRequest;
use App\Models\Risks;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RisksController extends Controller
{
    use EnsuresCurrentCompany;

    public function index(Request $request)
    {
        $risks = Risks::query()
            ->forCurrentCompany()
            ->latest('created_at')
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->name.'%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('work-card.risks.index', [
            'risks' => $risks,
        ]);
    }

    public function create()
    {
        return view('work-card.risks.create');
    }

    public function store(CatalogItemRequest $request)
    {
        $risk = Risks::create($request->validated());
        LogService::logWorkCardCatalog('created', $risk, Auth::user());

        return redirect()->route('work-card.risks.index', ['locale' => app()->getLocale()])->with('success', __('work-card.risks.created'));
    }

    public function show($locale, Risks $risk)
    {
        $this->ensureCurrentCompany($risk);

        return view('work-card.risks.show', [
            'risk' => $risk,
        ]);
    }

    public function edit($locale, Risks $risk)
    {
        $this->ensureCurrentCompany($risk);

        return view('work-card.risks.edit', [
            'risk' => $risk,
        ]);
    }

    public function update($locale, Risks $risk, CatalogItemRequest $request)
    {
        $this->ensureCurrentCompany($risk);
        $risk->update($request->validated());
        LogService::logWorkCardCatalog('updated', $risk, Auth::user());

        return redirect()->route('work-card.risks.index', ['locale' => app()->getLocale()])->with('success', __('work-card.risks.updated'));
    }

    public function destroy($locale, Risks $risk)
    {
        $this->ensureCurrentCompany($risk);
        LogService::logWorkCardCatalog('deleted', $risk, Auth::user());
        $risk->delete();

        return redirect()->route('work-card.risks.index', ['locale' => app()->getLocale()])->with('success', __('work-card.risks.deleted'));
    }
}
