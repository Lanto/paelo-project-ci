@extends('layouts.app-bo')
@section('title', 'Preuve de la reussite')
@section('content')

@php
    $activeTab = request('tab', 'signers');
    if ($activeTab === 'certificate') {
        $activeTab = 'certification';
    }

    $currentAttestationUser = isset($company_signer)
        ? ($users->firstWhere('id', (int) ($company_signer->attestation ?? 0)) ?? null)
        : null;
    $currentCertificationUser = isset($company_signer)
        ? ($users->firstWhere('id', (int) ($company_signer->certification ?? 0)) ?? null)
        : null;

    // Listes déroulantes attestation / certificat : uniquement superformateur (1) et formateur (5)
    $users->loadMissing(['roles', 'role_user']);
    $trainerRoleIds = [1, 5];
    $signerDropdownUsers = $users->filter(function ($user) use ($trainerRoleIds) {
        foreach ($user->roles as $role) {
            if (in_array((int) $role->id, $trainerRoleIds, true)) {
                return true;
            }
        }
        $primaryRoleId = (int) (optional($user->role_user)->role_id ?? 0);

        return in_array($primaryRoleId, $trainerRoleIds, true);
    })->values();
@endphp

<div class="main-content container-fluid">
    <section class="section">
        <div class="text-center mb-4">
            <h3>Preuve de la reussite</h3>
        </div>

        <div class="card">
            <div class="card-body">
                <ul class="nav nav-pills mb-3" id="proof-success-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $activeTab === 'attestation' ? 'active' : '' }}"
                            id="proof-attestation-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#proof-attestation"
                            type="button"
                            role="tab"
                            aria-controls="proof-attestation"
                            aria-selected="{{ $activeTab === 'attestation' ? 'true' : 'false' }}">
                            ⭐ Attestation
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $activeTab === 'certification' ? 'active' : '' }}"
                            id="proof-certification-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#proof-certification"
                            type="button"
                            role="tab"
                            aria-controls="proof-certification"
                            aria-selected="{{ $activeTab === 'certification' ? 'true' : 'false' }}">
                            ✅ Certificat
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $activeTab === 'signers' ? 'active' : '' }}"
                            id="proof-signers-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#proof-signers"
                            type="button"
                            role="tab"
                            aria-controls="proof-signers"
                            aria-selected="{{ $activeTab === 'signers' ? 'true' : 'false' }}">
                            Liste des signataires
                        </button>
                    </li>
                </ul>

                @if ($errors->any())
                    <div class="alert alert-danger mb-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="tab-content" id="proof-success-tabs-content">
                    <div class="tab-pane fade {{ $activeTab === 'attestation' ? 'show active' : '' }}"
                        id="proof-attestation"
                        role="tabpanel"
                        aria-labelledby="proof-attestation-tab">
                        @if (!count($signerDropdownUsers))
                            <div class="alert alert-warning mt-3 mb-0">
                                Aucun utilisateur disponible.
                            </div>
                        @else
                            <div class="mt-3 p-3 bg-light border rounded">
                                <div class="d-flex align-items-start justify-content-between mb-2 gap-3">
                                    <div>
                                        <div class="fw-semibold">Signataire pour attestation</div>
                                        <div class="text-muted" style="font-size: 0.95rem;">
                                            Signataire actuel : {{ $currentAttestationUser ? $currentAttestationUser->fullnames : 'Aucun' }}
                                        </div>
                                    </div>
                                </div>

                                <form action="{{ route('training-signer.company-signer.store', [$locale]) }}" method="POST" class="mb-0">
                                    @csrf
                                    <input type="hidden" name="type" value="attestation">
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-10">
                                            <select class="form-select select2" id="attestation_user_id" name="user_id" required>
                                                <option value="">Selectionner un utilisateur...</option>
                                                @foreach ($signerDropdownUsers as $user)
                                                    <option value="{{ $user->id }}" {{ (int) ($company_signer->attestation ?? 0) === (int) $user->id ? 'selected' : '' }}>
                                                        {{ $user->fullnames }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-success w-100">
                                                <i class="ti ti-device-floppy fs-4"></i> Enregistrer
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>

                    <div class="tab-pane fade {{ $activeTab === 'certification' ? 'show active' : '' }}"
                        id="proof-certification"
                        role="tabpanel"
                        aria-labelledby="proof-certification-tab">
                        @if (!count($signerDropdownUsers))
                            <div class="alert alert-warning mt-3 mb-0">
                                Aucun utilisateur disponible.
                            </div>
                        @else
                            <div class="mt-3 p-3 bg-light border rounded">
                                <div class="d-flex align-items-start justify-content-between mb-2 gap-3">
                                    <div>
                                        <div class="fw-semibold">Signataire pour certification</div>
                                        <div class="text-muted" style="font-size: 0.95rem;">
                                            Signataire actuel : {{ $currentCertificationUser ? $currentCertificationUser->fullnames : 'Aucun' }}
                                        </div>
                                    </div>
                                </div>

                                <form action="{{ route('training-signer.company-signer.store', [$locale]) }}" method="POST" class="mb-0">
                                    @csrf
                                    <input type="hidden" name="type" value="certification">
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-10">
                                            <select class="form-select select2" id="certification_user_id" name="user_id" required>
                                                <option value="">Selectionner un utilisateur...</option>
                                                @foreach ($signerDropdownUsers as $user)
                                                    <option value="{{ $user->id }}" {{ (int) ($company_signer->certification ?? 0) === (int) $user->id ? 'selected' : '' }}>
                                                        {{ $user->fullnames }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-success w-100">
                                                <i class="ti ti-device-floppy fs-4"></i> Enregistrer
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>

                    <div class="tab-pane fade {{ $activeTab === 'signers' ? 'show active' : '' }}"
                        id="proof-signers"
                        role="tabpanel"
                        aria-labelledby="proof-signers-tab">

                        <div class="d-md-flex align-items-center justify-content-between mt-2 mb-3">
                            <div class="mb-2 mb-md-0">
                                <span>{{ __('app.showing') }} <b>1-{{ count($signers) }}</b> {{ __('app.of') }} <b>{{ count($signers) }}</b> {{ __('app.items') }}</span>
                            </div>
                            <div>
                                <a href="{{ route('training-signer.create', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                    <i class="ti ti-plus fs-4"></i>
                                    Creer un signataire
                                </a>
                            </div>
                        </div>

                        <div class="proof-signer-legend mb-3">
                            <span class="proof-signer-legend-item me-3">
                                <span class="proof-signer-legend-color proof-signer-legend-color-internal"></span>
                                Compte existant
                            </span>
                            <span class="proof-signer-legend-item">
                                <span class="proof-signer-legend-color proof-signer-legend-color-external"></span>
                                Signataire externe
                            </span>
                        </div>

                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}">
                                <thead class="{{ $setting->table_thead_class }}">
                                    <tr>
                                        <th style="width: 80px;">#</th>
                                        <th>Signataire</th>
                                        <th class="table-actions">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @forelse ($signers as $index => $signer)
                                        <tr class="{{ !empty($signer->user_id) ? 'proof-signer-internal-row' : 'proof-signer-external-row' }}">
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $signer->name }}</td>
                                            <td class="table-actions">
                                                <form action="{{ route('training-signer.destroy', [$locale]) }}"
                                                    method="POST"
                                                    style="display: inline;"
                                                    onsubmit="return confirm('Supprimer ce signataire ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="id" value="{{ $signer->id }}" />
                                                    <input type="hidden" name="tab" value="signers" />
                                                    <button type="submit" class="btn btn-link p-0 text-danger">
                                                        <i class="ti ti-trash fs-5"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3">{{ __('app.no_results_found') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    :root {
        --proof-signer-internal-bg: #86efac;
        --proof-signer-internal-bg-hover: #4ade80;
        --proof-signer-internal-text: #052e16;
        --proof-signer-internal-legend-border: #22c55e;

        --proof-signer-external-bg: #fff176;
        --proof-signer-external-bg-hover: #ffeb3b;
        --proof-signer-external-text: #4a3b00;
        --proof-signer-external-legend-border: #d4c100;
    }

    .proof-signer-internal-row td {
        background-color: var(--proof-signer-internal-bg) !important;
        color: var(--proof-signer-internal-text);
    }

    .proof-signer-external-row td {
        background-color: var(--proof-signer-external-bg) !important;
        color: var(--proof-signer-external-text);
    }

    .proof-signer-internal-row:hover td {
        background-color: var(--proof-signer-internal-bg-hover) !important;
    }

    .proof-signer-external-row:hover td {
        background-color: var(--proof-signer-external-bg-hover) !important;
    }

    .proof-signer-legend {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 0.9rem;
    }

    .proof-signer-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .proof-signer-legend-color {
        width: 14px;
        height: 14px;
        border-radius: 3px;
        border: 1px solid #cfd8dc;
        display: inline-block;
    }

    .proof-signer-legend-color-internal {
        background-color: var(--proof-signer-internal-bg);
        border-color: var(--proof-signer-internal-legend-border);
    }

    .proof-signer-legend-color-external {
        background-color: var(--proof-signer-external-bg);
        border-color: var(--proof-signer-external-legend-border);
    }

    [data-bs-theme="dark"] .proof-signer-internal-row td {
        background-color: var(--proof-signer-internal-bg) !important;
        color: var(--proof-signer-internal-text) !important;
    }

    [data-bs-theme="dark"] .proof-signer-external-row td {
        background-color: var(--proof-signer-external-bg) !important;
        color: var(--proof-signer-external-text) !important;
    }

    [data-bs-theme="dark"] .proof-signer-internal-row:hover td {
        background-color: var(--proof-signer-internal-bg-hover) !important;
    }

    [data-bs-theme="dark"] .proof-signer-external-row:hover td {
        background-color: var(--proof-signer-external-bg-hover) !important;
    }

    [data-bs-theme="dark"] .proof-signer-internal-row a,
    [data-bs-theme="dark"] .proof-signer-external-row a {
        color: inherit !important;
    }

    [data-bs-theme="dark"] .proof-signer-legend-color-internal {
        background-color: var(--proof-signer-internal-bg);
        border-color: var(--proof-signer-internal-legend-border);
    }

    [data-bs-theme="dark"] .proof-signer-legend-color-external {
        background-color: var(--proof-signer-external-bg);
        border-color: var(--proof-signer-external-legend-border);
    }

    @media (prefers-color-scheme: dark) {
        .proof-signer-internal-row td {
            background-color: var(--proof-signer-internal-bg) !important;
            color: var(--proof-signer-internal-text) !important;
        }

        .proof-signer-external-row td {
            background-color: var(--proof-signer-external-bg) !important;
            color: var(--proof-signer-external-text) !important;
        }

        .proof-signer-internal-row:hover td {
            background-color: var(--proof-signer-internal-bg-hover) !important;
        }

        .proof-signer-external-row:hover td {
            background-color: var(--proof-signer-external-bg-hover) !important;
        }

        .proof-signer-internal-row a,
        .proof-signer-external-row a {
            color: inherit !important;
        }

        .proof-signer-legend-color-internal {
            background-color: var(--proof-signer-internal-bg);
            border-color: var(--proof-signer-internal-legend-border);
        }

        .proof-signer-legend-color-external {
            background-color: var(--proof-signer-external-bg);
            border-color: var(--proof-signer-external-legend-border);
        }
    }
</style>

@endsection
