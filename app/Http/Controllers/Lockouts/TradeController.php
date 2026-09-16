<?php

namespace App\Http\Controllers\Lockouts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lockouts\ExportTradesRequest;
use App\Models\LockoutHistory;
use App\Models\Trades;
use App\Services\SpreadsheetExportService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $trades = $this->buildIndexQuery($request)
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('trades.index', [
            'trades' => $trades,
            'exportColumns' => $this->getExportColumns(),
        ]);
    }

    public function export(ExportTradesRequest $request, SpreadsheetExportService $exportService)
    {
        $format = $request->validated('format');
        $selectedColumns = $request->validated('columns');
        $columnLabels = array_intersect_key($this->getExportColumns(), array_flip($selectedColumns));

        $rows = [array_values($columnLabels)];
        foreach ($this->buildIndexQuery($request)->get() as $trade) {
            $row = [];
            foreach (array_keys($columnLabels) as $column) {
                $row[] = match ($column) {
                    'id' => (string) $trade->id,
                    'name' => (string) ($trade->name ?? ''),
                    'details' => (string) ($trade->details ?? ''),
                    default => '',
                };
            }
            $rows[] = $row;
        }

        return $exportService->download($rows, 'trades', $format, 'Trades');
    }

    private function buildIndexQuery(Request $request): Builder
    {
        $sortable = ['id', 'name', 'details'];
        $sortBy = in_array($request->input('sort_by'), $sortable, true) ? $request->input('sort_by') : 'id';
        $sortDir = $request->input('sort_dir') === 'asc' ? 'asc' : 'desc';

        return Trades::query()
            ->where('company_id', auth()->user()->company_id)
            ->when($request->filled('id'), fn ($q) => $q->where('id', $request->integer('id')))
            ->when($request->filled('name'), fn ($q) => $q->where('name', 'like', '%'.$request->input('name').'%'))
            ->when($request->filled('details'), fn ($q) => $q->where('details', 'like', '%'.$request->input('details').'%'))
            ->orderBy($sortBy, $sortDir);
    }

    /**
     * @return array<string, string>
     */
    private function getExportColumns(): array
    {
        return [
            'id' => __('trades.table.id'),
            'name' => __('trades.table.name'),
            'details' => __('trades.table.details'),
        ];
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('trades.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'required|string',
        ]);

        if ($validatedData) {
            $trade = new Trades;
            $trade->name = $validatedData['name'];
            $trade->details = $validatedData['details'];
            $trade->company_id = auth()->user()->company_id;
            $trade->save();

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_CREATE,
                LockoutHistory::OBJECT_TRADE,
                $trade->id,
                'Création d\'un trade'
            );
        }

        return redirect()->route('trades.index', app()->getLocale())->with('success', __('trades.create_success'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Trades $trade)
    {
        return view('trades.show', compact('trade'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Trades $trade)
    {
        return view('trades.edit', compact('trade'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $locale, Trades $trade)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'required|string',
        ]);

        if ($validatedData) {
            $trade->name = $validatedData['name'];
            $trade->details = $validatedData['details'];
            $trade->save();

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_UPDATE,
                LockoutHistory::OBJECT_TRADE,
                $trade->id,
                'Mise à jour d\'un trade'
            );
        }

        return redirect()->route('trades.index', app()->getLocale())->with('success', __('trades.update_success'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Trades $trade)
    {
        $trade->delete();

        LockoutHistory::logAction(
            auth()->user()->id,
            LockoutHistory::ACTION_DELETE,
            LockoutHistory::OBJECT_TRADE,
            $trade->id,
            'Suppression d\'un trade'
        );

        return redirect()->route('trades.index', app()->getLocale())->with('success', __('trades.delete_success'));
    }
}
