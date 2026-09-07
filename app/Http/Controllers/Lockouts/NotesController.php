<?php

namespace App\Http\Controllers\Lockouts;

use App\Http\Controllers\Controller;
use App\Models\LockoutHistory;
use App\Models\Notes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class NotesController extends Controller
{
    private function isRichTextEmpty(?string $value): bool
    {
        return trim(strip_tags($value ?? '')) === '';
    }

    private function labelValidationRules(): array
    {
        return [
            'label_fr' => ['nullable', 'string'],
            'label_en' => ['nullable', 'string'],
        ];
    }

    private function labelValidationMessages(): array
    {
        return [
            'label_fr.required_without' => __('notes.validation.label_required'),
            'label_en.required_without' => __('notes.validation.label_required'),
        ];
    }

    private function validateLabelsPresent(array $validatedData): void
    {
        if ($this->isRichTextEmpty($validatedData['label_fr'] ?? null)
            && $this->isRichTextEmpty($validatedData['label_en'] ?? null)) {
            throw ValidationException::withMessages([
                'label_fr' => [__('notes.validation.label_required')],
            ]);
        }
    }

    private function normalizeLabelFields(array $validatedData): array
    {
        foreach (['label_fr', 'label_en'] as $field) {
            if ($this->isRichTextEmpty($validatedData[$field] ?? null)) {
                $validatedData[$field] = null;
            }
        }

        return $validatedData;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notes = Notes::latest('id')->paginate(env('PAGINATION_DEFAULT_LIMIT'));

        return view('notes.index', compact('notes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('notes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate(array_merge($this->labelValidationRules(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]), $this->labelValidationMessages());

        $this->validateLabelsPresent($validatedData);
        $validatedData = $this->normalizeLabelFields($validatedData);

        if ($request->hasFile('image')) {
            $imageName = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->storeAs(Notes::STORAGE, $imageName);
            $validatedData['image'] = $imageName;
        }

        if ($validatedData) {
            $validatedData['company_id'] = auth()->user()->company->id;
            $note = Notes::create($validatedData);

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_CREATE,
                LockoutHistory::OBJECT_NOTE,
                $note->id,
                'Création d\'une note'
            );
        }

        return redirect()->route('notes.index', app()->getLocale())->with('success', 'Note créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Notes $note)
    {
        return view('notes.show', compact('note'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Notes $note)
    {
        return view('notes.edit', compact('note'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @return RedirectResponse
     */
    public function update(Request $request, $locale, Notes $note)
    {
        $validatedData = $request->validate(array_merge($this->labelValidationRules(), [
            'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]), $this->labelValidationMessages());

        $this->validateLabelsPresent($validatedData);
        $validatedData = $this->normalizeLabelFields($validatedData);

        if ($request->hasFile('image')) {
            if ($note->image && $note->image !== Notes::DEFAULT_IMAGES) {
                Storage::delete(Notes::STORAGE.'/'.$note->image);
            }

            $imageName = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->storeAs(Notes::STORAGE, $imageName);
            $validatedData['image'] = $imageName;
        }

        if ($validatedData) {
            $note->update($validatedData);

            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_UPDATE,
                LockoutHistory::OBJECT_NOTE,
                $note->id,
                'Mise à jour d\'une note'
            );
        }

        return redirect()->route('notes.index', app()->getLocale())->with('success', 'Note mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Notes $note)
    {
        Storage::disk('public')->delete($note->image);
        if ($note->delete()) {
            LockoutHistory::logAction(
                auth()->user()->id,
                LockoutHistory::ACTION_DELETE,
                LockoutHistory::OBJECT_NOTE,
                $note->id,
                'Suppression d\'une note'
            );
        }

        return redirect()->route('notes.index', app()->getLocale())->with('success', 'Note supprimée avec succès.');
    }
}
