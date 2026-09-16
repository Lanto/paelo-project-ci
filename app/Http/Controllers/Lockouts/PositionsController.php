<?php

namespace App\Http\Controllers\Lockouts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lockouts\ExportPositionsRequest;
use App\Models\LockoutHistory;
use App\Models\Positions;
use App\Services\SpreadsheetExportService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PositionsController extends Controller
{
    private function labelValidationRules(): array
    {
        return [
            'label_fr' => ['nullable', 'string', 'required_without:label_en'],
            'label_en' => ['nullable', 'string', 'required_without:label_fr'],
        ];
    }

    private function labelValidationMessages(): array
    {
        return [
            'label_fr.required_without' => __('positions.validation.label_required'),
            'label_en.required_without' => __('positions.validation.label_required'),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $positions = $this->buildIndexQuery($request)
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('lockouts.positions.index', [
            'positions' => $positions,
            'exportColumns' => $this->getExportColumns(),
        ]);
    }

    public function export(ExportPositionsRequest $request, SpreadsheetExportService $exportService)
    {
        $format = $request->validated('format');
        $selectedColumns = $request->validated('columns');
        $columnLabels = array_intersect_key($this->getExportColumns(), array_flip($selectedColumns));

        $rows = [array_values($columnLabels)];
        foreach ($this->buildIndexQuery($request)->get() as $position) {
            $row = [];
            foreach (array_keys($columnLabels) as $column) {
                $row[] = match ($column) {
                    'id' => (string) $position->id,
                    'label_fr' => (string) ($position->label_fr ?? ''),
                    'label_en' => (string) ($position->label_en ?? ''),
                    default => '',
                };
            }
            $rows[] = $row;
        }

        return $exportService->download($rows, 'positions', $format, 'Positions');
    }

    private function buildIndexQuery(Request $request): Builder
    {
        $sortable = ['id', 'label_fr', 'label_en'];
        $sortBy = in_array($request->input('sort_by'), $sortable, true) ? $request->input('sort_by') : 'id';
        $sortDir = $request->input('sort_dir') === 'asc' ? 'asc' : 'desc';

        return Positions::query()
            ->where('company_id', auth()->user()->company_id)
            ->when($request->filled('id'), fn ($q) => $q->where('id', $request->integer('id')))
            ->when($request->filled('label_fr'), fn ($q) => $q->where('label_fr', 'like', '%'.$request->input('label_fr').'%'))
            ->when($request->filled('label_en'), fn ($q) => $q->where('label_en', 'like', '%'.$request->input('label_en').'%'))
            ->orderBy($sortBy, $sortDir);
    }

    /**
     * @return array<string, string>
     */
    private function getExportColumns(): array
    {
        return [
            'id' => __('positions.table.id'),
            'label_fr' => __('positions.table.label_fr'),
            'label_en' => __('positions.table.label_en'),
        ];
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('lockouts.positions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate(
            $this->labelValidationRules(),
            $this->labelValidationMessages()
        );

        if ($validatedData) {
            $validatedData['company_id'] = auth()->user()->company->id;

            $position = Positions::create($validatedData);

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_CREATE,
                LockoutHistory::OBJECT_POSITION,
                $position->id,
                'Création d\'une position'
            );
        }

        return redirect()->route('positions.index', app()->getLocale())->with('success', 'Position créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Positions $position)
    {
        return view('lockouts.positions.show', compact('position'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Positions $position)
    {
        return view('lockouts.positions.edit', compact('position'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $locale, Positions $position)
    {
        $validatedData = $request->validate(
            $this->labelValidationRules(),
            $this->labelValidationMessages()
        );

        if ($validatedData) {
            $position->update($validatedData);

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_UPDATE,
                LockoutHistory::OBJECT_POSITION,
                $position->id,
                'Mise à jour d\'une position'
            );
        }

        return redirect()->route('positions.index', app()->getLocale())->with('success', 'Position modifiée avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Positions $position)
    {
        $position->delete();

        LockoutHistory::logAction(
            auth()->user()->id,
            LockoutHistory::ACTION_DELETE,
            LockoutHistory::OBJECT_POSITION,
            $position->id,
            'Suppression d\'une position'
        );

        return redirect()->route('positions.index', app()->getLocale())->with('success', 'Position supprimée avec succès.');
    }
}
