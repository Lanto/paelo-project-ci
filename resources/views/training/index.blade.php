@extends('layouts.app-bo')
@section('title', __('app.trainings'))
@section('content')

<div class="main-content container-fluid">
    <div class="d-md-flex align-items-center justify-content-between">
        <div class="mb-4 mb-md-0">
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-4 card-title">{{ __('app.jump_to') }}</h4>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="#online_training_and_evaluation" class="btn d-flex bg-success-subtle w-100 d-block text-success ">
                                {{ __('menus.online_training_and_evaluation') }}
                                <span class="badge ms-auto text-bg-success">{{ count($training_1) }}</span>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="#inspection_of_equipment_in_3d" class="btn d-flex bg-primary-subtle w-100 d-block text-primary ">
                                {{ __('menus.inspection_of_equipment_in_3d') }}
                                <span class="badge ms-auto text-bg-primary">{{ count($training_6) }}</span>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="#form" class="btn d-flex bg-secondary-subtle w-100 d-block text-secondary ">
                                {{ __('menus.form') }}
                                <span class="badge ms-auto text-bg-secondary">{{ count($forms_7) }}</span>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="#online_reading_procedures" class="btn d-flex bg-info-subtle w-100 d-block text-info ">
                                {{ __('menus.online_reading_procedures') }}
                                <span class="badge ms-auto text-bg-info">{{ count($training_2) }}</span>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="#interactive_survey" class="btn d-flex bg-danger-subtle w-100 d-block text-danger ">
                                {{ __('menus.interactive_survey') }}
                                <span class="badge ms-auto text-bg-danger">{{ count($training_4) }}</span>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="#reports" class="btn d-flex bg-info-subtle w-100 d-block text-info ">
                                {{ __('menus.reports') }}
                                <span class="badge ms-auto text-bg-info">{{ count($reports) }}</span>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="#interactive_apprentice_booklet" class="btn d-flex bg-warning-subtle w-100 d-block text-warning ">
                                {{ __('menus.interactive_apprentice_booklet') }}
                                <span class="badge ms-auto text-bg-warning">{{ count($training_3) }}</span>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="#personal_survey" class="btn d-flex bg-primary-subtle w-100 d-block text-primary ">
                                {{ __('menus.personal_survey') }}
                                <span class="badge ms-auto text-bg-primary">{{ count($training_5) }}</span>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="#work_card" class="btn d-flex bg-success-subtle w-100 d-block text-success ">
                                {{ __('menus.work_card') }}
                                <span class="badge ms-auto text-bg-success">{{ count($forms_9) }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-4 mb-md-0">
            <h4 class="fs-6 mb-0">&nbsp;&nbsp;&nbsp;</h4>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-start">
                    @if ($is_archived)
                    <h4 class="card-title">{{ __('app.archived_trainings') }}</h4>
                    @else
                        @if (!$is_training_administrator)
                            @if ($group_company_id)
                            <h4 class="card-title">{{ __('app.trainings_in_my_group') }}</h4>
                            @else
                            <h4 class="card-title">{{ ucfirst(__('app.trainings')) }}</h4>
                            @endif
                        @else
                            <h4 class="card-title">{{ ucfirst(__('app.trainings')) }}</h4>
                        @endif
                    @endif
                </div>
                <div class="col-md-8 text-end">
                    @if (!$is_archived)
                    <a href="{{ route('training.index.full', [$locale, 1]) }}" class="btn btn-secondary">
                        {{ __('app.see_all_archived_trainings') }}
                    </a>
                    @else
                    <a href="{{ route('training.index', [$locale]) }}" class="btn btn-primary">
                        {{ __('app.see_all_trainings') }}
                    </a>
                    @endif
                    @if (!$is_training_administrator)
                        @if (!$group_company_id)
                        <a href="{{ route('training.index.group.company', [$locale, $company->group_company_id]) }}" class="ms-3 btn btn-warning">
                            {{ __('app.see_trainings_of_other_companies_in_my_group') }}
                        </a>
                        @else
                        <a href="{{ route('training.index', [$locale]) }}" class="ms-3 btn btn-primary">
                            {{ __('app.see_all_trainings') }}
                        </a>
                        @endif
                     @endif
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-start">
                    <h4 class="mb-4 card-title">{{ __('app.legend') }}</h4>
                </div>
                <div class="col-md-9 text-end"> 
                    <div class="row">
                        <div class="col-md-4">
                            <button type="button" class="btn d-flex bg-danger-subtle w-100 d-block text-danger">
                                {{ __('app.disable_training') }}
                                <span class="badge ms-auto text-bg-danger">{{ $count_disable_training }}</span>
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn d-flex bg-warning-subtle w-100 d-block text-warning">
                                {{ __('app.paid_training') }}
                                <span class="badge ms-auto text-bg-warning">{{ $count_paid_training }}</span>
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn d-flex bg-success-subtle w-100 d-block text-success ">
                                {{ __('app.immutable_training') }}
                                <span class="badge ms-auto text-bg-success">{{ $count_immutable_training }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>           
        </div>       
    </div>
@if ($is_archived)
        <div class="alert alert-warning py-4 px-4 my-3 text-center" role="alert" style="font-size: 1.1rem;">
            <strong>{{ __('app.unarchive_training_contact_support') }}</strong>
            <a href="mailto:support@paelo.ca" class="fw-bold text-decoration-underline">support@paelo.ca</a>
        </div>
    @endif
    @php
    $class_disable_training = "table-danger";
    $class_paid_training = "table-warning";
    $class_immutable_training = "table-success";
    @endphp
    <section class="section">
        <!-- online_training_and_evaluation -->
        @php
        $category_id = 1;
        $training_name = "online_training_and_evaluation";
        $training_iconify_icon = "healthicons:i-training-class-outline";
        $trainings = $training_1;
        $training_button_create = "create";
        @endphp
        @include("training.training-list")

        <!-- online_reading_procedures -->
        @php
        $category_id = 2;
        $training_name = "online_reading_procedures";
        $training_iconify_icon = "ant-design:delivered-procedure-outlined";
        $trainings = $training_2;
        $training_button_create = "add_a_new_procedure";
        @endphp
        @include("training.training-list")
        @include("training.modal-choose-procedure-type")

        <!-- interactive_apprentice_booklet -->
        @php
        $category_id = 3;
        $training_name = "interactive_apprentice_booklet";
        $training_iconify_icon = "lucide:notebook";
        $trainings = $training_3;
        $training_button_create = "create";
        @endphp
        @include("training.training-list")

        <!-- interactive_survey -->
        @php
        $category_id = 4;
        $training_name = "interactive_survey";
        $training_iconify_icon = "fluent-mdl2:survey-questions";
        $trainings = $training_4;
        $training_button_create = "create";
        @endphp
        @include("training.training-list")

        <!-- personal_survey -->
        @php
        $category_id = 5;
        $training_name = "personal_survey";
        $training_iconify_icon = "wpf:survey";
        $trainings = $training_5;
        $training_button_create = "create";
        @endphp
        @include("training.training-list")

        <!-- inspection_of_equipment_in_3d -->
        @php
        $category_id = 6;
        $training_name = "inspection_of_equipment_in_3d";
        $training_iconify_icon = "tdesign:map-3d";
        $trainings = $training_6;
        $training_button_create = "create";
        @endphp
        @include("training.training-list")

        <!-- form -->
        @php
        $category_id = 7;
        $training_name = "form";
        $training_iconify_icon = "fluent:notepad-edit-16-regular";
        $forms = $forms_7;
        $training_button_create = "create";
        @endphp
        @include("training.form-list")

        <!-- reports - Masqué car category_id = 8 -->
        {{-- @php
        $category_id = 8;
        $training_name = "reports";
        $training_iconify_icon = "mdi:report-multiple";
        $reports = $reports;
        $training_button_create = "create";
        @endphp
        @include("training.report-list") --}}

        <!-- work_card -->
        @php
        $category_id = 9;
        $training_name = "work_card";
        $training_iconify_icon = "entypo:v-card";
        $forms = $forms_9;
        $training_button_create = "create";
        @endphp
        @include("training.form-list")
    </section>
</div>

@include('lib.training-confirm-dialog')

<!-- Javascript tri par colonne -->
<script type="text/javascript">
    $(function() {
        $('th.sortable-col').css('cursor', 'pointer').on('click', function() {
            var $th = $(this);
            var $table = $th.closest('table');
            var $tbody = $table.find('tbody');
            var colIndex = $th.index();
            var isAsc = $th.hasClass('sort-asc');

            $th.closest('tr').find('th').removeClass('sort-asc sort-desc');
            $th.addClass(isAsc ? 'sort-desc' : 'sort-asc');

            var rows = $tbody.find('tr').toArray();
            rows.sort(function(a, b) {
                var aText = $(a).find('td').eq(colIndex).text().trim().toLowerCase();
                var bText = $(b).find('td').eq(colIndex).text().trim().toLowerCase();
                if (isAsc) return bText.localeCompare(aText);
                return aText.localeCompare(bText);
            });
            $tbody.append(rows);
        });
    });
</script>

@if (session('highlight_training'))
<script type="text/javascript">
    $(document).ready(function() {
        var trainingId = "{{ session('highlight_training') }}";
        var row = document.getElementById("training-row-" + trainingId);
        if (row) {
            row.scrollIntoView({ behavior: 'smooth', block: 'center' });
            $(row).addClass("table-warning");
            setTimeout(function() {
                $(row).removeClass("table-warning");
            }, 3000);
        }
    });
</script>
@endif

<!-- Modal de confirmation de suppression de formation -->
<form action="#" method="POST" id="form-delete-training">
    @csrf
    @method('DELETE')
    <input type="hidden" name="id" id="delete-training-id" value="" />
    <div class="modal fade" id="modal-delete-training" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="ti ti-alert-triangle fs-4 me-2"></i>
                        {{ __('app.delete_training_title') }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6 class="fw-bold mb-3" id="delete-training-name"></h6>
                    <p>{!! __('app.delete_training_warning') !!}</p>
                    <p class="text-muted small">{!! __('app.delete_training_note') !!}</p>
                    <hr>
                    <label class="form-label fw-bold">{{ __('app.delete_training_confirm_label') }}</label>
                    <input type="text" class="form-control" id="delete-training-confirm-input" placeholder="{{ __('app.delete_confirm_placeholder') }}" autocomplete="off">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-danger" id="btn-confirm-delete-training" disabled>
                        <i class="ti ti-trash fs-5 me-1"></i>
                        {{ __('app.delete') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
    $(document).ready(function() {
        $('.btn-delete-training').on('click', function() {
            var trainingId = $(this).data('training-id');
            var trainingName = $(this).data('training-name');
            var action = $(this).data('action');
            $('#delete-training-name').text(trainingName);
            $('#delete-training-id').val(trainingId);
            $('#form-delete-training').attr('action', action);
            $('#delete-training-confirm-input').val('');
            $('#btn-confirm-delete-training').prop('disabled', true);
        });

        $('#delete-training-confirm-input').on('input', function() {
            var val = $(this).val().toLowerCase().trim();
            if (val === 'supprimer' || val === 'delete' || val === 'eliminar') {
                $('#btn-confirm-delete-training').prop('disabled', false);
            } else {
                $('#btn-confirm-delete-training').prop('disabled', true);
            }
        });

        $('#modal-delete-training').on('hidden.bs.modal', function() {
            $('#delete-training-confirm-input').val('');
            $('#btn-confirm-delete-training').prop('disabled', true);
        });
    });
</script>

@endsection