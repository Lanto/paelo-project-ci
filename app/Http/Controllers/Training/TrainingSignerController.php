<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Signer;
use App\Models\TrainingSigner;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrainingSignerController extends Controller
{
    /**
     * Display signers management page.
     */
    public function index(): View
    {
        $users = User::where('company_id', $this->company->id)
            ->orderBy('lname')
            ->orderBy('fname')
            ->get();
        $trainingSigners = TrainingSigner::where('company_id', $this->company->id)
            ->orderBy('name')
            ->get();
        $companySigner = Signer::firstOrCreate(
            ['company_id' => $this->company->id],
            ['attestation' => null, 'certification' => null]
        );

        return view('training.training-signer', [
            'users' => $users,
            'signers' => $trainingSigners,
            'company_signer' => $companySigner,
        ]);
    }

    /**
     * Display signer creation page.
     */
    public function create(): View
    {
        $users = User::where('company_id', $this->company->id)
            ->orderBy('lname')
            ->orderBy('fname')
            ->get();

        return view('training.training-signer-create', [
            'users' => $users,
        ]);
    }

    /**
     * Create a new training signer.
     */
    public function store(Request $request, $locale): RedirectResponse
    {
        $validated = $request->validate([
            'creation_mode' => ['required', 'in:existing,new'],
            'user_id' => [
                Rule::requiredIf(fn() => $request->input('creation_mode') === 'existing'),
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(fn($query) => $query->where('company_id', $this->company->id)),
            ],
            'name' => [
                Rule::requiredIf(fn() => $request->input('creation_mode') === 'new'),
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        if ($validated['creation_mode'] === 'existing') {
            $selectedUserId = (int) ($validated['user_id'] ?? 0);
            $user = User::where('company_id', $this->company->id)
                ->where('id', $selectedUserId)
                ->first();

            if (!$user) {
                return redirect()
                    ->route('training-signer.list', [$locale, 'tab' => 'signers'])
                    ->with('error', __('message.error_registered'));
            }

            $fullName = trim(preg_replace('/\s+/', ' ', ($user->fname ?? '') . ' ' . ($user->lname ?? '')));
            if ($fullName === '') {
                $fullName = trim((string) ($user->name ?? ''));
            }

            TrainingSigner::firstOrCreate(
                [
                    'company_id' => $this->company->id,
                    'user_id' => $user->id,
                ],
                [
                    'name' => $fullName ?: __('app.user'),
                ]
            );
        } else {
            $name = trim((string) ($validated['name'] ?? ''));
            TrainingSigner::firstOrCreate(
                [
                    'company_id' => $this->company->id,
                    'name' => $name,
                ],
                [
                    'user_id' => null,
                ]
            );
        }

        return redirect()
            ->route('training-signer.list', [$locale, 'tab' => 'signers'])
            ->with('success', __('message.successfully_registered'));
    }

    /**
     * Delete a signer from current company.
     */
    public function destroy(Request $request, $locale): RedirectResponse
    {
        $id = (int) $request->input('id');

        $signer = TrainingSigner::where('company_id', $this->company->id)
            ->where('id', $id)
            ->first();

        if (!$signer) {
            return redirect()
                ->route('training-signer.list', [$locale, 'tab' => 'signers'])
                ->with('error', __('message.error_deleting'));
        }

        $signer->delete();

        return redirect()
            ->route('training-signer.list', [$locale, 'tab' => 'signers'])
            ->with('success', __('message.successfully_deleted'));
    }

    /**
     * Update attestation/certification signer for current company.
     */
    public function updateCompanySigner(Request $request, $locale): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:attestation,certification'],
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn($query) => $query->where('company_id', $this->company->id)),
            ],
        ]);

        $companySigner = Signer::firstOrCreate(
            ['company_id' => $this->company->id],
            ['attestation' => null, 'certification' => null]
        );

        $field = $validated['type'];
        $companySigner->{$field} = (string) ((int) $validated['user_id']);
        $companySigner->save();

        return redirect()
            ->route('training-signer.list', [$locale, 'tab' => $field])
            ->with('success', __('message.successfully_registered'));
    }
}
