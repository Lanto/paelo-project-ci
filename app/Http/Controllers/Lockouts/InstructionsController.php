<?php

namespace App\Http\Controllers\Lockouts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lockouts\ExportInstructionsRequest;
use App\Models\Instructions;
use App\Models\LockoutHistory;
use App\Services\SpreadsheetExportService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class InstructionsController extends Controller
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
            'label_fr.required_without' => __('instructions.validation.label_required'),
            'label_en.required_without' => __('instructions.validation.label_required'),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $instructions = $this->buildIndexQuery($request)
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('lockouts.instructions.index', [
            'instructions' => $instructions,
            'exportColumns' => $this->getExportColumns(),
        ]);
    }

    public function export(ExportInstructionsRequest $request, SpreadsheetExportService $exportService)
    {
        $format = $request->validated('format');
        $selectedColumns = $request->validated('columns');
        $columnLabels = array_intersect_key($this->getExportColumns(), array_flip($selectedColumns));

        $rows = [array_values($columnLabels)];
        foreach ($this->buildIndexQuery($request)->get() as $instruction) {
            $row = [];
            foreach (array_keys($columnLabels) as $column) {
                $row[] = match ($column) {
                    'id' => (string) $instruction->id,
                    'label_fr' => (string) ($instruction->label_fr ?? ''),
                    'label_en' => (string) ($instruction->label_en ?? ''),
                    default => '',
                };
            }
            $rows[] = $row;
        }

        return $exportService->download($rows, 'instructions', $format, 'Instructions');
    }

    private function buildIndexQuery(Request $request): Builder
    {
        $sortable = ['id', 'label_fr', 'label_en'];
        $sortBy = in_array($request->input('sort_by'), $sortable, true) ? $request->input('sort_by') : 'id';
        $sortDir = $request->input('sort_dir') === 'asc' ? 'asc' : 'desc';

        return Instructions::query()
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
            'id' => __('instructions.table.id'),
            'label_fr' => __('instructions.table.label_fr'),
            'label_en' => __('instructions.table.label_en'),
        ];
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('lockouts.instructions.create');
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

            $instruction = Instructions::create($validatedData);

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_CREATE,
                LockoutHistory::OBJECT_INSTRUCTION,
                $instruction->id,
                'Création d\'une instruction'
            );
        }

        return redirect()->route('instructions.index', app()->getLocale())->with('success', 'Instruction créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Instructions $instruction)
    {
        return view('lockouts.instructions.show', compact('instruction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Instructions $instruction)
    {
        return view('lockouts.instructions.edit', compact('instruction'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $locale, Instructions $instruction)
    {
        $validatedData = $request->validate(
            $this->labelValidationRules(),
            $this->labelValidationMessages()
        );

        if ($validatedData) {
            $instruction->update($validatedData);

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_UPDATE,
                LockoutHistory::OBJECT_INSTRUCTION,
                $instruction->id,
                'Mise à jour d\'une instruction'
            );
        }

        return redirect()->route('instructions.index', app()->getLocale())->with('success', 'Instruction modifiée avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Instructions $instruction)
    {
        $instruction->delete();

        LockoutHistory::logAction(
            auth()->user()->id,
            LockoutHistory::ACTION_DELETE,
            LockoutHistory::OBJECT_INSTRUCTION,
            $instruction->id,
            'Suppression d\'une instruction'
        );

        return redirect()->route('instructions.index', app()->getLocale())->with('success', 'Instruction supprimée avec succès.');
    }
}
