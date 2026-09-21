<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStrainerOperatorRequest;
use App\Http\Requests\UpdateStrainerOperatorRequest;
use App\Models\StrainerOperator;
use App\Services\LogService;
use App\Services\StrainerOperatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * CRUD d'administration des opérateurs Strainer.
 *
 * Accès réservé au rôle administrator (role_id = 7) via le middleware role:7
 * défini au niveau des routes. Aucun code n'est jamais affiché en clair.
 */
class StrainerOperatorAdminController extends Controller
{
    /**
     * Détermine si l'accès courant est restreint aux opérateurs non-admin.
     *
     * Cas : l'utilisateur connecté est le compte technique partagé "strainer1"
     * ET l'opérateur identifié en session n'est PAS administrateur des opérateurs.
     * Un véritable administrateur (rôle 7, hors strainer1) n'est jamais restreint.
     */
    private function isRestrictedToNonAdmin(): bool
    {
        $user = Auth::user();

        if (!$user || strtolower(trim((string) $user->username)) !== 'strainer1') {
            return false;
        }

        // strainer1 : restreint si l'opérateur en session n'est pas admin.
        return !session('strainer_operator_is_admin', false);
    }

    /**
     * Bloque l'accès à un opérateur administrateur lorsque la session est restreinte.
     */
    private function guardAdminOperator(StrainerOperator $operator): void
    {
        if ($this->isRestrictedToNonAdmin() && $operator->is_admin) {
            abort(403, __('message.unauthorized_access'));
        }
    }

    /**
     * Liste paginée avec recherche par nom ou email.
     */
    public function index(Request $request, string $locale)
    {
        $search = trim((string) $request->input('search', ''));
        $restricted = $this->isRestrictedToNonAdmin();

        $operators = StrainerOperator::query()
            ->when($restricted, function ($query) {
                // Masquer les opérateurs administrateurs si la session est restreinte.
                $query->where('is_admin', false);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.strainer-operators.index', [
            'locale' => $locale,
            'operators' => $operators,
            'search' => $search,
            'canManageAdmins' => !$restricted,
        ]);
    }

    /**
     * Formulaire de création.
     */
    public function create(string $locale)
    {
        return view('admin.strainer-operators.create', [
            'locale' => $locale,
            'canManageAdmins' => !$this->isRestrictedToNonAdmin(),
        ]);
    }

    /**
     * Enregistrer un nouvel opérateur et lui envoyer un code temporaire.
     */
    public function store(StoreStrainerOperatorRequest $request, StrainerOperatorService $service, string $locale): RedirectResponse
    {
        // Une session restreinte ne peut pas créer d'opérateur administrateur.
        $isAdmin = $this->isRestrictedToNonAdmin() ? false : $request->boolean('is_admin');

        $result = $service->createOperator([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'is_admin' => $isAdmin,
            'is_active' => $request->boolean('is_active', true),
            'code_expires_at' => $request->input('code_expires_at'),
        ]);

        LogService::logStrainerOperatorAdminAction('create', $result['operator'], Auth::user());

        $status = $result['mail']['success']
            ? __('strainer.operator_created_code_sent')
            : __('strainer.operator_created_mail_failed', ['message' => $result['mail']['message']]);

        return redirect()
            ->route('admin.strainer-operators.index', ['locale' => $locale])
            ->with($result['mail']['success'] ? 'success' : 'warning', $status);
    }

    /**
     * Formulaire d'édition.
     */
    public function edit(string $locale, StrainerOperator $strainer_operator)
    {
        $this->guardAdminOperator($strainer_operator);

        return view('admin.strainer-operators.edit', [
            'locale' => $locale,
            'operator' => $strainer_operator,
            'canManageAdmins' => !$this->isRestrictedToNonAdmin(),
        ]);
    }

    /**
     * Mettre à jour un opérateur (jamais le code).
     */
    public function update(UpdateStrainerOperatorRequest $request, StrainerOperatorService $service, string $locale, StrainerOperator $strainer_operator): RedirectResponse
    {
        $this->guardAdminOperator($strainer_operator);

        // Une session restreinte ne peut ni promouvoir un opérateur en admin,
        // ni retirer le flag admin : on conserve la valeur existante.
        $isAdmin = $this->isRestrictedToNonAdmin()
            ? $strainer_operator->is_admin
            : $request->boolean('is_admin');

        $service->updateOperator($strainer_operator, [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'is_admin' => $isAdmin,
            'is_active' => $request->boolean('is_active'),
            'code_expires_at' => $request->input('code_expires_at'),
        ]);

        LogService::logStrainerOperatorAdminAction('update', $strainer_operator, Auth::user());

        return redirect()
            ->route('admin.strainer-operators.index', ['locale' => $locale])
            ->with('success', __('strainer.operator_updated'));
    }

    /**
     * Activer / désactiver un opérateur.
     */
    public function toggleActive(string $locale, StrainerOperator $strainer_operator): RedirectResponse
    {
        $this->guardAdminOperator($strainer_operator);

        $strainer_operator->is_active = !$strainer_operator->is_active;
        $strainer_operator->save();

        LogService::logStrainerOperatorAdminAction(
            $strainer_operator->is_active ? 'activate' : 'deactivate',
            $strainer_operator,
            Auth::user()
        );

        return redirect()
            ->route('admin.strainer-operators.index', ['locale' => $locale])
            ->with('success', $strainer_operator->is_active
                ? __('strainer.operator_activated')
                : __('strainer.operator_deactivated'));
    }

    /**
     * Envoyer (ou renvoyer) un code temporaire de réinitialisation.
     */
    public function sendResetCode(StrainerOperatorService $service, string $locale, StrainerOperator $strainer_operator): RedirectResponse
    {
        $this->guardAdminOperator($strainer_operator);

        $mail = $service->sendResetCode($strainer_operator);

        LogService::logStrainerOperatorAdminAction('reset_code', $strainer_operator, Auth::user());

        return redirect()
            ->route('admin.strainer-operators.index', ['locale' => $locale])
            ->with($mail['success'] ? 'success' : 'warning', $mail['success']
                ? __('strainer.reset_code_sent')
                : __('strainer.reset_code_failed', ['message' => $mail['message']]));
    }
}
