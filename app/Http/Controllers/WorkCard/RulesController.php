<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WorkCard\Concerns\EnsuresCurrentCompany;
use App\Http\Requests\WorkCard\CatalogItemRequest;
use App\Models\Rules;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RulesController extends Controller
{
    use EnsuresCurrentCompany;

    public function index(Request $request)
    {
        $rules = Rules::query()
            ->forCurrentCompany()
            ->latest('created_at')
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->name.'%');
            })
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('work-card.rules.index', [
            'rules' => $rules,
        ]);
    }

    public function create()
    {
        return view('work-card.rules.create');
    }

    public function store(CatalogItemRequest $request)
    {
        $rule = Rules::create($request->validated());
        LogService::logWorkCardCatalog('created', $rule, Auth::user());

        return redirect()->route('work-card.rules.index', ['locale' => app()->getLocale()])->with('success', __('work-card.rules.created'));
    }

    public function show($locale, Rules $rule)
    {
        $this->ensureCurrentCompany($rule);

        return view('work-card.rules.show', [
            'rule' => $rule,
        ]);
    }

    public function edit($locale, Rules $rule)
    {
        $this->ensureCurrentCompany($rule);

        return view('work-card.rules.edit', [
            'rule' => $rule,
        ]);
    }

    public function update($locale, Rules $rule, CatalogItemRequest $request)
    {
        $this->ensureCurrentCompany($rule);
        $rule->update($request->validated());
        LogService::logWorkCardCatalog('updated', $rule, Auth::user());

        return redirect()->route('work-card.rules.index', ['locale' => app()->getLocale()])->with('success', __('work-card.rules.updated'));
    }

    public function destroy($locale, Rules $rule)
    {
        $this->ensureCurrentCompany($rule);
        LogService::logWorkCardCatalog('deleted', $rule, Auth::user());
        $rule->delete();

        return redirect()->route('work-card.rules.index', ['locale' => app()->getLocale()])->with('success', __('work-card.rules.deleted'));
    }
}
