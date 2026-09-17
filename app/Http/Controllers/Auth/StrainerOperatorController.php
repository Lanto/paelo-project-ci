<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\StrainerOperator;
use App\Services\LogService;
use App\Services\StrainerOperatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Écran d'identification nominative pour le compte technique partagé "strainer1".
 *
 * Aucun code n'est jamais renvoyé, ni loggé.
 */
class StrainerOperatorController extends Controller
{
    /**
     * Afficher l'écran de vérification (email + code).
     */
    public function showVerify(string $locale)
    {
        // Si déjà identifié, inutile de rester sur l'écran.
        if (session()->has('strainer_operator_id')) {
            return redirect("/{$locale}/admin/home");
        }

        return view('auth.strainer.verify', ['locale' => $locale]);
    }

    /**
     * Vérifier l'email et retourner le nom de l'opérateur s'il est actif (AJAX).
     */
    public function checkEmail(Request $request, string $locale): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $operator = StrainerOperator::where('email', $validated['email'])->first();

        // Réponse volontairement neutre pour ne pas révéler l'existence d'un compte
        // et pour ne divulguer aucune information sensible.
        if (!$operator || !$operator->is_active) {
            return response()->json([
                'found' => false,
                'message' => __('strainer.email_not_recognized'),
            ]);
        }

        if ($operator->isLocked()) {
            return response()->json([
                'found' => false,
                'locked' => true,
                'message' => __('strainer.account_locked'),
            ]);
        }

        return response()->json([
            'found' => true,
            'name' => $operator->name,
            'message' => __('strainer.hello_enter_code', ['name' => $operator->name]),
        ]);
    }

    /**
     * Vérifier le code saisi et enregistrer la session opérateur.
     */
    public function verify(Request $request, StrainerOperatorService $service, string $locale): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'string'],
        ]);

        $operator = StrainerOperator::where('email', $validated['email'])->first();

        if (!$operator) {
            throw ValidationException::withMessages([
                'email' => __('strainer.email_not_recognized'),
            ]);
        }

        $result = $service->verifyOperatorCode($operator, $validated['code']);

        switch ($result['status']) {
            case 'inactive':
                throw ValidationException::withMessages(['email' => __('strainer.account_inactive')]);

            case 'locked':
                throw ValidationException::withMessages(['code' => __('strainer.account_locked')]);

            case 'expired':
                throw ValidationException::withMessages(['code' => __('strainer.code_expired')]);

            case 'invalid':
                throw ValidationException::withMessages(['code' => __('strainer.code_invalid')]);

            case 'must_change':
                // Conserver temporairement l'opérateur pour l'étape de changement de code.
                session(['strainer_pending_operator_id' => $operator->id]);

                return redirect()->route('strainer.change-code', ['locale' => $locale]);

            case 'ok':
                $this->establishOperatorSession($operator);

                return redirect("/{$locale}/admin/home");
        }

        // Cas par défaut : ne devrait pas arriver.
        throw ValidationException::withMessages(['code' => __('strainer.code_invalid')]);
    }

    /**
     * Afficher l'écran de changement de code (première identification ou code expiré).
     */
    public function showChangeCode(string $locale)
    {
        if (!session()->has('strainer_pending_operator_id')) {
            return redirect()->route('strainer.verify', ['locale' => $locale]);
        }

        return view('auth.strainer.change-code', ['locale' => $locale]);
    }

    /**
     * Enregistrer le nouveau code puis ouvrir la session opérateur.
     */
    public function changeCode(Request $request, StrainerOperatorService $service, string $locale): RedirectResponse
    {
        $pendingId = session('strainer_pending_operator_id');

        if (!$pendingId) {
            return redirect()->route('strainer.verify', ['locale' => $locale]);
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $operator = StrainerOperator::findOrFail($pendingId);

        $service->changeOperatorCode($operator, $validated['code']);

        session()->forget('strainer_pending_operator_id');

        $this->establishOperatorSession($operator);

        return redirect("/{$locale}/admin/home");
    }

    /**
     * Fermer la session opérateur (sans déconnecter strainer1).
     */
    public function logoutSession(Request $request, string $locale): RedirectResponse
    {
        $this->clearOperatorSession($request);

        return redirect()->route('strainer.verify', ['locale' => $locale]);
    }

    /**
     * Enregistrer les informations de l'opérateur en session et journaliser.
     */
    private function establishOperatorSession(StrainerOperator $operator): void
    {
        $operator->last_authenticated_at = now();
        $operator->save();

        session([
            'strainer_operator_id' => $operator->id,
            'strainer_operator_name' => $operator->name,
            'strainer_operator_email' => $operator->email,
            'strainer_operator_is_admin' => (bool) $operator->is_admin,
            'strainer_operator_authenticated_at' => now()->toIso8601String(),
        ]);

        // Journalisation nominative (aucun code n'est loggé).
        LogService::logStrainerOperatorIdentified($operator, Auth::user());
    }

    /**
     * Effacer les clés de session opérateur.
     */
    private function clearOperatorSession(Request $request): void
    {
        $session = $request->session();

        foreach ([
            'strainer_operator_id',
            'strainer_operator_name',
            'strainer_operator_email',
            'strainer_operator_is_admin',
            'strainer_operator_authenticated_at',
            'strainer_pending_operator_id',
        ] as $key) {
            $session->forget($key);
        }
    }
}
