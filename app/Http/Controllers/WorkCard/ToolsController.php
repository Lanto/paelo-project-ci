<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WorkCard\Concerns\EnsuresCurrentCompany;
use App\Http\Requests\WorkCard\CatalogItemRequest;
use App\Models\Tools;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ToolsController extends Controller
{
    use EnsuresCurrentCompany;

    public function index(Request $request)
    {
        $tools = Tools::query()
            ->forCurrentCompany()
            ->latest('created_at')
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->name.'%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('work-card.tools.index', [
            'tools' => $tools,
        ]);
    }

    public function create()
    {
        return view('work-card.tools.create');
    }

    public function store(CatalogItemRequest $request)
    {
        $tool = Tools::create($request->validated());
        LogService::logWorkCardCatalog('created', $tool, Auth::user());

        return redirect()->route('work-card.tools.index', ['locale' => app()->getLocale()])->with('success', __('work_card.tools.created'));
    }

    public function show(Tools $tools)
    {
        //
    }

    public function edit($locale, Tools $tool)
    {
        $this->ensureCurrentCompany($tool);

        return view('work-card.tools.edit', [
            'tool' => $tool,
        ]);
    }

    public function update($locale, Tools $tool, CatalogItemRequest $request)
    {
        $this->ensureCurrentCompany($tool);
        $tool->update($request->validated());
        LogService::logWorkCardCatalog('updated', $tool, Auth::user());

        return redirect()->route('work-card.tools.index', ['locale' => app()->getLocale()])->with('success', __('work_card.tools.updated'));
    }

    public function destroy($locale, Tools $tool)
    {
        $this->ensureCurrentCompany($tool);
        LogService::logWorkCardCatalog('deleted', $tool, Auth::user());
        $tool->delete();

        return redirect()->route('work-card.tools.index', ['locale' => app()->getLocale()])->with('success', __('work_card.tools.deleted'));
    }
}
