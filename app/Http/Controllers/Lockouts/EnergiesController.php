<?php

namespace App\Http\Controllers\Lockouts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lockouts\ExportEnergiesRequest;
use App\Models\Energies;
use App\Models\LockoutHistory;
use App\Services\SpreadsheetExportService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class EnergiesController extends Controller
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
            'label_fr.required_without' => __('energies.validation.label_required'),
            'label_en.required_without' => __('energies.validation.label_required'),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $energies = $this->buildIndexQuery($request)
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('energies.index', [
            'energies' => $energies,
            'exportColumns' => $this->getExportColumns(),
        ]);
    }

    public function export(ExportEnergiesRequest $request, SpreadsheetExportService $exportService)
    {
        $format = $request->validated('format');
        $selectedColumns = $request->validated('columns');
        $columnLabels = array_intersect_key($this->getExportColumns(), array_flip($selectedColumns));

        $rows = [array_values($columnLabels)];
        foreach ($this->buildIndexQuery($request)->get() as $energy) {
            $row = [];
            foreach (array_keys($columnLabels) as $column) {
                $row[] = match ($column) {
                    'id' => (string) $energy->id,
                    'label_fr' => (string) ($energy->label_fr ?? ''),
                    'label_en' => (string) ($energy->label_en ?? ''),
                    default => '',
                };
            }
            $rows[] = $row;
        }

        return $exportService->download($rows, 'energies', $format, 'Energies');
    }

    private function buildIndexQuery(Request $request): Builder
    {
        $sortable = ['id', 'label_fr', 'label_en'];
        $sortBy = in_array($request->input('sort_by'), $sortable, true) ? $request->input('sort_by') : 'id';
        $sortDir = $request->input('sort_dir') === 'asc' ? 'asc' : 'desc';

        return Energies::query()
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
            'id' => __('energies.table.id'),
            'label_fr' => __('energies.form.label.label_fr'),
            'label_en' => __('energies.form.label.label_en'),
        ];
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('energies.create');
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
            $energy = Energies::create([
                'label_fr' => $validatedData['label_fr'],
                'label_en' => $validatedData['label_en'],
                'company_id' => auth()->user()->company_id,
            ]);

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_CREATE,
                LockoutHistory::OBJECT_ENERGY,
                $energy->id,
                'Création d\'une énergie'
            );
        }

        return redirect()->route('energies.index', app()->getLocale())->with('success', __('energies.create_success'));
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Energies $energy)
    {
        return view('energies.show', compact('energy'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Energies $energy)
    {
        return view('energies.edit', compact('energy'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $locale, Energies $energy)
    {
        $validatedData = $request->validate(
            $this->labelValidationRules(),
            $this->labelValidationMessages()
        );

        if ($validatedData) {
            $energy->update([
                'label_fr' => $validatedData['label_fr'],
                'label_en' => $validatedData['label_en'],
            ]);

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_UPDATE,
                LockoutHistory::OBJECT_ENERGY,
                $energy->id,
                'Mise à jour d\'une énergie'
            );
        }

        return redirect()->route('energies.index', app()->getLocale())->with('success', __('energies.update_success'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Energies $energy)
    {
        $energy->delete();

        LockoutHistory::logAction(
            auth()->user()->id,
            LockoutHistory::ACTION_DELETE,
            LockoutHistory::OBJECT_ENERGY,
            $energy->id,
            'Suppression d\'une énergie'
        );

        return redirect()->route('energies.index', app()->getLocale())->with('success', __('energies.delete_success'));
    }
}
