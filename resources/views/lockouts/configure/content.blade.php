<div class="d-flex">
    <!-- Sidebar avec les onglets -->
    <div class="nav flex-column nav-pills me-3 border-end" style="min-width: 15vw;" id="v-pills-tab" role="tablist" aria-orientation="vertical">
        <button class="nav-link active text-start" id="v-pills-header-tab" data-bs-toggle="pill" data-bs-target="#v-pills-header" type="button" role="tab">
            <i class="ti ti-file-description me-2"></i>{{ __('lockouts.sections.header') }}
        </button>
        <button class="nav-link text-start" id="v-pills-control-tab" data-bs-toggle="pill" data-bs-target="#v-pills-control" type="button" role="tab">
            <i class="ti ti-checklist me-2"></i>{{ __('lockouts.sections.control') }}
        </button>
        <button class="nav-link text-start" id="v-pills-equipment-tab" data-bs-toggle="pill" data-bs-target="#v-pills-equipment" type="button" role="tab">
            <i class="ti ti-tools me-2"></i>{{ __('lockouts.sections.required_equipment') }}
        </button>
        <button class="nav-link text-start" id="v-pills-business-tab" data-bs-toggle="pill" data-bs-target="#v-pills-business" type="button" role="tab">
            <i class="ti ti-building me-2"></i>{{ __('lockouts.sections.business') }}
        </button>
        <button class="nav-link text-start" id="v-pills-preparation-tab" data-bs-toggle="pill" data-bs-target="#v-pills-preparation" type="button" role="tab">
            <i class="ti ti-power me-2"></i>{{ __('lockouts.sections.preparation_shutdown') }}
        </button>
        <button class="nav-link text-start" id="v-pills-lockout-tab" data-bs-toggle="pill" data-bs-target="#v-pills-lockout" type="button" role="tab">
            <i class="ti ti-lock me-2"></i>{{ __('lockouts.sections.lockout') }}
        </button>
        <button class="nav-link text-start" id="v-pills-release-tab" data-bs-toggle="pill" data-bs-target="#v-pills-release" type="button" role="tab">
            <i class="ti ti-lock-open me-2"></i>{{ __('lockouts.sections.release') }}
        </button>
        <button class="nav-link text-start" id="v-pills-deficiencies-tab" data-bs-toggle="pill" data-bs-target="#v-pills-deficiencies" type="button" role="tab">
            <i class="ti ti-alert-triangle me-2"></i>{{ __('lockouts.sections.deficiencies') }}
        </button>
    </div>

    <!-- Contenu des onglets -->
    <div class="tab-content flex-grow-1 p-3" id="v-pills-tabContent">
        <div class="tab-pane fade show active" id="v-pills-header" role="tabpanel">
            <!-- Contenu de l'entête -->
            @include('lockouts.configure.header')
        </div>
        <div class="tab-pane fade" id="v-pills-control" role="tabpanel">
            <!-- Contenu du contrôle -->
            @include('lockouts.configure.control')
        </div>
        <div class="tab-pane fade" id="v-pills-equipment" role="tabpanel">
            <!-- Contenu du matériel requis -->
            @include('lockouts.configure.equipment')
        </div>
        <div class="tab-pane fade" id="v-pills-business" role="tabpanel">
            <!-- Contenu métier -->
            @include('lockouts.configure.trades')
        </div>
        <div class="tab-pane fade" id="v-pills-preparation" role="tabpanel">
            <!-- Contenu préparation et arrêt -->
            @include('lockouts.configure.preparation')
        </div>
        <div class="tab-pane fade" id="v-pills-lockout" role="tabpanel">
            <!-- Contenu consignation -->
            @include('lockouts.configure.consignation')
        </div>
        <div class="tab-pane fade" id="v-pills-release" role="tabpanel">
            <!-- Contenu déconsignation -->
            @include('lockouts.configure.deconsignation')
        </div>
        <div class="tab-pane fade" id="v-pills-deficiencies" role="tabpanel">
            <!-- Contenu déficiences -->
            @include('lockouts.configure.deficiencies')
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var url = window.location.href;
        var activeTab = '#v-pills-' + url.substring(url.indexOf("#") + 1) + '-tab';
        $(activeTab).tab('show');
    });
</script>
