<?php

namespace App\Http\Controllers\Lockouts;

use App\Http\Controllers\Controller;
use App\Models\Energies;
use App\Models\LockoutHistory;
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
    public function index()
    {
        $energies = Energies::latest('id')->paginate(env('PAGINATION_DEFAULT_LIMIT'));
        return view('energies.index', compact('energies'));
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

        if($validatedData) {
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

        if($validatedData) {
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
