<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WorkCard\Concerns\EnsuresCurrentCompany;
use App\Http\Requests\WorkCard\CatalogItemRequest;
use App\Models\ControlWays;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControlWaysController extends Controller
{
    use EnsuresCurrentCompany;

    public function index(Request $request)
    {
        $controlWays = ControlWays::query()
            ->forCurrentCompany()
            ->latest('created_at')
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->name.'%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('work-card.control-ways.index', [
            'controlWays' => $controlWays,
        ]);
    }

    public function create()
    {
        return view('work-card.control-ways.create');
    }

    public function store(CatalogItemRequest $request)
    {
        $controlWay = ControlWays::create($request->validated());
        LogService::logWorkCardCatalog('created', $controlWay, Auth::user());

        return redirect()->route('work-card.control-ways.index', ['locale' => app()->getLocale()])->with('success', __('work-card.control-ways.created'));
    }

    public function show($locale, ControlWays $controlWay)
    {
        $this->ensureCurrentCompany($controlWay);

        return view('work-card.control-ways.show', [
            'controlWay' => $controlWay,
        ]);
    }

    public function edit($locale, ControlWays $controlWay)
    {
        $this->ensureCurrentCompany($controlWay);

        return view('work-card.control-ways.edit', [
            'controlWay' => $controlWay,
        ]);
    }

    public function update($locale, ControlWays $controlWay, CatalogItemRequest $request)
    {
        $this->ensureCurrentCompany($controlWay);
        $controlWay->update($request->validated());
        LogService::logWorkCardCatalog('updated', $controlWay, Auth::user());

        return redirect()->route('work-card.control-ways.index', ['locale' => app()->getLocale()])->with('success', __('work-card.control-ways.updated'));
    }

    public function destroy($locale, ControlWays $controlWay)
    {
        $this->ensureCurrentCompany($controlWay);
        LogService::logWorkCardCatalog('deleted', $controlWay, Auth::user());
        $controlWay->delete();

        return redirect()->route('work-card.control-ways.index', ['locale' => app()->getLocale()])->with('success', __('work-card.control-ways.deleted'));
    }
}
