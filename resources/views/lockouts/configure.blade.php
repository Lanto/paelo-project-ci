@extends('layouts.app-bo')
@section('title', __('app.lockout_management'))
<style>
    .bg-color-draft {
        background-color: #d5cea9;
    }

    .bg-color-writed {
        background-color: #0074ba;
        color: #fff;
    }

    .bg-color-writed h3 {
        color: #fff !important;
    }

    .bg-color-verified {
        background-color: #f0ec26;
        color: #fff;
    }

    .bg-color-verified h3 {
        color: #000000 !important;
    }

    .bg-color-approved {
        background-color: #23c260;
        color: #fff;
    }

    .bg-color-approved h3 {
        color: #fff !important;
    }

    td.note-label-full,
    .note-label-full {
        white-space: normal !important;
    }

    .note-label-full {
        flex-direction: column;
        gap: 0.35rem;
    }

    .note-label-line {
        display: block !important;
        width: 100%;
        white-space: normal !important;
    }

    .note-label-content p,
    .note-label-line p {
        display: inline;
        margin: 0;
    }
</style>
@section('content')

    <div class="main-content container-fluid">
        <section class="section">
            <div class="card" id="training-demand">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="material-symbols-light:flowsheet-outline"></iconify-icon>
                                {{ __('lockouts.lockout_configuration') }}
                            </h4>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                            @if ($lockout->status == 'approved' && $lockout->approvedBy && $lockout->approved_at)
                                <form action="{{ route('lockouts.configure.delete_approver', [$locale, $lockout]) }}"
                                    method="POST"
                                    onsubmit="return confirm('La fiche est déjà approuvé, souhaitiez-vous quand même continué ?');"
                                    class="mt-3">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn btn-outline-danger d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                        <i class="ti ti-trash"></i> Supprimer l'approbateur
                                    </button>
                                </form>
                            @endif
                            @if ($lockout->status == 'writed')
                                <div class="dropdown">
                                    <button
                                        class="btn btn-outline-primary d-flex align-items-center gap-1 fs-3 py-2 px-9 dropdown-toggle"
                                        type="button" id="dropdownVerificationNotes" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="ti ti-notes"></i> Note de vérification
                                        @if (isset($lockout_note_verifications) && $lockout_note_verifications->count())
                                            <span class="badge rounded-pill text-bg-primary">{{ $lockout_note_verifications->count() }}</span>
                                        @endif
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownVerificationNotes"
                                        style="min-width: 350px;max-height: 50vh;overflow-y: auto;">
                                        @if (isset($lockout_note_verifications) && $lockout_note_verifications->count())
                                            @foreach ($lockout_note_verifications as $note)
                                                <li class="px-3 py-2 border-bottom">
                                                    <div class="d-flex flex-column" style="cursor:pointer"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#viewNoteVerificationModal{{ $note->id }}"
                                                        data-bs-toggle="tooltip"
                                                        data-bs-placement="right"
                                                        title="Afficher la note complète">
                                                        <div class="d-flex align-items-center justify-content-between">
                                                            <span class="fw-bold">{{ $note->user ?? 'Sans titre' }}</span>
                                                        </div>
                                                        <span class="text-muted small">{{ Str::limit($note->note ?? '', 60) }}</span>
                                                    </div>
                                                </li>
                                            @endforeach
                                        @else
                                            <li class="px-3 py-2 text-muted">Aucune note de vérification</li>
                                        @endif
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li class="px-3 py-2">
                                            <button type="button"
                                                class="btn btn-sm btn-success d-flex align-items-center gap-1"
                                                data-bs-toggle="modal" data-bs-target="#addNoteVerificationModal">
                                                <i class="ti ti-plus"></i> Ajouter une note de vérification
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            @endif
                            <a href="{{ route('lockouts.print', [$locale, 'lockout' => $lockout]) }}"
                                class="btn btn-outline-success d-flex align-items-center gap-1 fs-3 py-2 px-9"
                                title="{{ __('app.button.title.print') }}">
                                <i class="ti ti-printer fs-5 text-success"></i> {{ __('app.print') }}
                            </a>
                            <a href="{{ route('lockouts.index', [$locale]) }}"
                                class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="tabler:arrow-left"></iconify-icon>
                                {{ __('app.back') }}
                            </a>
                        </div>
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        @include('lockouts.configure.content')
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal add note verification -->
    <div class="modal fade" id="addNoteVerificationModal" tabindex="-1" aria-labelledby="addNoteVerificationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-success text-white">
                    <h4 class="modal-title text-white" id="addNoteVerificationModalLabel">
                        {{ __('app.add_note_verification') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="addNoteVerificationForm"
                    action="{{ route('lockout_note_verifications.store', [$locale, 'lockout' => $lockout]) }}"
                    method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="verification_user" name="user"
                                        placeholder="{{ __('app.user') }}" required>
                                    <label for="verification_user">{{ __('app.user') }}</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <textarea class="form-control" id="verification_note" name="note" placeholder="{{ __('app.note') }}"
                                        style="height: 200px;" required></textarea>
                                    <label for="verification_note">{{ __('app.note') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <i class="ti ti-circle-x fs-4"></i>
                            {{ __('app.cancel') }}
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="ti ti-check fs-4"></i>
                            {{ __('app.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if (isset($lockout_note_verifications) && $lockout_note_verifications->count())
        @foreach ($lockout_note_verifications as $note)
            <div class="modal fade" id="viewNoteVerificationModal{{ $note->id }}" tabindex="-1"
                aria-labelledby="viewNoteVerificationModalLabel{{ $note->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="viewNoteVerificationModalLabel{{ $note->id }}">
                                Note de vérification
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <strong>Utilisateur :</strong> {{ $note->user }}
                            </div>
                            <div class="mb-3">
                                <strong>Date :</strong>
                                {{ $note->date ? $note->date->format('d/m/Y H:i') : 'Non définie' }}
                            </div>
                            <div>
                                <strong>Note :</strong>
                                <p class="mt-2">{{ $note->note }}</p>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endsection
