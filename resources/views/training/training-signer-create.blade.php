@extends('layouts.app-bo')
@section('title', 'Creer un signataire')
@section('content')

@php
    // Liste déroulante : uniquement superformateur (1) et formateur (5) — aligné sur preuve de réussite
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
        <div class="d-md-flex align-items-center justify-content-between mb-4">
            <h3 class="mb-2 mb-md-0">Creer un signataire</h3>
            <a href="{{ route('training-signer.list', [$locale, 'tab' => 'signers']) }}" class="btn btn-light d-flex align-items-center gap-1 fs-3 py-2 px-9">
                <i class="ti ti-arrow-left fs-4"></i>
                Retour a la liste
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('training-signer.store', [$locale]) }}" method="POST" class="mb-0">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-12">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input signer-creation-mode" type="radio" name="creation_mode" id="creation_mode_existing" value="existing" {{ old('creation_mode', 'existing') === 'existing' ? 'checked' : '' }}>
                                <label class="form-check-label" for="creation_mode_existing">Choisir un utilisateur existant</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input signer-creation-mode" type="radio" name="creation_mode" id="creation_mode_new" value="new" {{ old('creation_mode') === 'new' ? 'checked' : '' }}>
                                <label class="form-check-label" for="creation_mode_new">Creer un nouveau signataire</label>
                            </div>
                        </div>

                        <div class="col-md-12" id="existing-user-wrapper">
                            <label for="existing_user_id" class="form-label">Utilisateur existant</label>
                            <select class="form-select select2" id="existing_user_id" name="user_id" aria-label="Utilisateur existant">
                                <option value="">Selectionner un utilisateur...</option>
                                @foreach ($signerDropdownUsers as $user)
                                    <option value="{{ $user->id }}" {{ (string) old('user_id') === (string) $user->id ? 'selected' : '' }}>
                                        {{ $user->fullnames }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12 d-none" id="new-signer-wrapper">
                            <label for="new_signer_name" class="form-label">Nouveau signataire</label>
                            <input type="text"
                                class="form-control"
                                name="name"
                                id="new_signer_name"
                                placeholder="Ajouter un signataire de formation"
                                maxlength="255"
                                value="{{ old('name') }}"
                            />
                        </div>
                    </div>

                    <hr />

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('training-signer.list', [$locale, 'tab' => 'signers']) }}" class="btn btn-light">
                            <i class="ti ti-arrow-left fs-4"></i>
                            Retour
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="ti ti-device-floppy fs-4"></i>
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    $(function() {
        function toggleSignerCreationMode() {
            const mode = $('input[name="creation_mode"]:checked').val();
            const isExistingMode = mode === 'existing';

            $('#existing-user-wrapper').toggleClass('d-none', !isExistingMode);
            $('#new-signer-wrapper').toggleClass('d-none', isExistingMode);

            $('#existing_user_id').prop('required', isExistingMode);
            $('#new_signer_name').prop('required', !isExistingMode);
        }

        $('.signer-creation-mode').on('change', toggleSignerCreationMode);
        toggleSignerCreationMode();

        if ($('#existing_user_id').hasClass('select2-hidden-accessible')) {
            $('#existing_user_id').trigger('change');
        }
    });
</script>

@endsection
