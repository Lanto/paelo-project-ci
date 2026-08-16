<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<style>
    /*
     * Le thème force `body .select2-container { display: inline }`,
     * ce qui fausse outerHeight() et décale le dropdown (~25px).
     */
    .select2-container.select2-container--bootstrap-5 {
        display: block !important;
    }

    /* Aligner Select2 sur les form-control / form-select du thème */
    .select2-container--bootstrap-5 .select2-selection {
        background-color: transparent !important;
        border: var(--bs-border-width) solid #e0e6eb !important;
        border-radius: 8px;
        color: var(--bs-heading-color);
        font-size: .875rem;
        min-height: calc(1.5em + 16px + 2px);
        padding: 4px 12px;
    }

    .select2-container--bootstrap-5.select2-container--focus .select2-selection {
        border-color: #80cffd !important;
        box-shadow: var(--bs-box-shadow-inset), 0 0 0 .25rem rgba(0, 158, 251, .25);
    }

    /* Coller la liste à l'input (dessus ou dessous) */
    .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: #80cffd !important;
        box-shadow: none;
    }

    .select2-container--bootstrap-5:has(.select2-dropdown--below) .select2-selection {
        border-bottom-left-radius: 0;
        border-bottom-right-radius: 0;
        border-bottom-color: transparent !important;
    }

    .select2-container--bootstrap-5:has(.select2-dropdown--above) .select2-selection {
        border-top-left-radius: 0;
        border-top-right-radius: 0;
        border-top-color: transparent !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        background-color: var(--bs-body-bg);
        border-color: #80cffd !important;
        border-radius: 8px;
        box-shadow: none;
    }

    .select2-container--bootstrap-5 .select2-dropdown.select2-dropdown--below {
        border-top: 0 !important;
        border-top-left-radius: 0 !important;
        border-top-right-radius: 0 !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown.select2-dropdown--above {
        border-bottom: 0 !important;
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }

    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
        background-color: var(--bs-tertiary-bg);
        border-color: #e0e6eb;
        color: var(--bs-heading-color);
        font-size: .875rem;
    }
</style>
<h2 class="my-3">Identification</h2>
<form action="#" method="POST">
    <div class="row">
        <div class="col-6">
            <div class="mb-3">
                <label for="input-date" class="form-label">Date</label>
                <input type="date" class="form-control" id="input-date" name="date" required>
            </div>
        </div>
        <div class="col-6 mt-4 d-flex align-items-center">
            <div class="ms-3 mb-3 form-check form-switch w-100">
                <input class="form-check-input" type="checkbox" role="switch" id="is-night" checked>
                <label class="form-check-label" for="input-conformite">Shift nuit ?</label>
            </div>
        </div>
   
    </div>
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="mb-3">
            <label for="input-department" class="form-label">Département</label>
            <select class="form-select" id="input-department" name="department" required>
                <option value="" selected disabled>Choisir un département</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                @endforeach
            </select>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <label for="input-subdepartment" class="form-label">Sous-département</label>
                <select class="form-select" id="input-subdepartment" name="subdepartment" required>
                    <option value="" selected disabled>Choisir un sous-département</option>
                    @foreach ($subdepartments as $subdepartment)
                        <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <label for="input-worker-name" class="form-label">Nom du travailleur</label>
                <select class="form-select" id="input-worker-name" name="worker_name" required>
                    <option value="" selected disabled>Choisir un travailleur</option>
                    @foreach ($workers as $worker)
                        <option value="{{ $worker->id }}">{{ $worker->fullname }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <label for="input-current-user" class="form-label">Nom du supervisur</label>
                <input type="text" class="form-control" id="input-current-user" name="current_user" value="{{ Auth::user()->name }}" disabled>
            </div>
        </div>
    </div>
    <div class="row">
        <h2>Tâches à accomplir</h2>

        <div class="mb-3">
            <label for="input-situation-actuelle" class="form-label">Situation actuelle des places de travail</label>
            <input type="text" class="form-control" id="input-situation-actuelle" name="situation_actuelle" placeholder="Décrivez la situation actuelle">
        </div>
        <div class="mb-3">
            <label for="input-conditions-speciales" class="form-label">Conditions spéciales aujourd'hui</label>
            <input type="text" class="form-control" id="input-conditions-speciales" name="conditions_speciales" placeholder="Précisez les conditions spéciales">
        </div>
        <div class="mb-3 position-relative">
            <label for="input-outils-materiaux" class="form-label">Outils et matériaux requis?</label>
            <select class="form-select" id="multiple-select-field" data-placeholder="Choose anything" multiple>
                @foreach ($tools as $tool)
                    <option value="{{ $tool->id }}">{{ $tool->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="input-permis-particulier" class="form-label">Permis particulier requis? Si oui, lequel</label>
            <select class="form-select" id="input-permis-particulier" name="permis_particulier">
                <option value="" selected disabled>Choisir un permis</option>
                @foreach ($permits as $permit)
                    <option value="{{ $permit->id }}">{{ $permit->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="input-equipement-mobile" class="form-label">Équipement mobile</label>
            <select class="form-select" id="input-equipement-mobile" name="equipement_mobile">
                <option value="" selected disabled>Choisir un équipement</option>
                <option value="chariot_elevateur">Chariot élévateur</option>
                <option value="nacelle">Nacelle</option>
                <option value="transpalette">Transpalette</option>
                <option value="autre">Autre</option>
            </select>
        </div>
        <div class="ms-3 mb-3 form-check form-switch">
            <input class="form-check-input" type="checkbox" id="input-conformite" name="conformite">
            <label class="form-check-label" for="input-conformite">Conforme</label>
        </div>
        <div class="mb-3">
            <label for="input-stationnement" class="form-label">Stationnement</label>
            <select class="form-select" id="input-stationnement" name="stationnement">
                <option value="" selected disabled>Choisir une option</option>
                <option value="interieur">Intérieur</option>
                <option value="exterieur">Extérieur</option>
                <option value="reserve">Réservé</option>
                <option value="aucun">Aucun</option>
            </select>
        </div>
    </div>
</form>

<script>
    $(document).ready(function() {
        const $field = $('#multiple-select-field');
        $field.select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: $field.data('placeholder'),
            closeOnSelect: false,
            dropdownParent: $field.parent(),
        });
    });
</script>