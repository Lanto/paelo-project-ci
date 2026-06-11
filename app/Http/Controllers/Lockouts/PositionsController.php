<?php

namespace App\Http\Controllers\Lockouts;

use App\Http\Controllers\Controller;
use App\Models\LockoutHistory;
use App\Models\Positions;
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
    public function index()
    {
        $positions = Positions::latest('id')->paginate(env('PAGINATION_DEFAULT_LIMIT'));
        return view('lockouts.positions.index', compact('positions'));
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

        if($validatedData) {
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

        if($validatedData) {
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
