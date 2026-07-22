@extends('layouts.app-bo')
@section('title', __('app.training_reports'))
@section('content')

<style>
    /*
    .w-200px {
        width: 200px;
    }
    */
</style>

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="solar:users-group-rounded-broken"></iconify-icon>
                            {{ __("app.training_reports") }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('training-report.create', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-plus fs-4"></i>
                            {{ __("app.create") }}
                        </a>
                    </div>
                </div>
                <div class="mt-3">
                    @if ($training_reports->perPage() >= $training_reports->total())
                    <p>{{ __('pagination.Showing') }} {{ $training_reports->total() }} {{ __('pagination.results') }}</p>
                    @else
                    {{ $training_reports->appends(request()->query())->links() }}
                    @endif
                </div>
                <div class="{{ $setting->table_div_class }}">
                    <form method="GET" action="{{ route('training-report.list', [$locale]) }}" id="report-filter-form">
                        <input type="hidden" name="sort" id="report-sort-field" value="{{ request('sort') }}" />
                        <input type="hidden" name="direction" id="report-direction-field" value="{{ request('direction', 'asc') }}" />
                    <table class="{{ $setting->table_class }}" id="training-report-table">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="table-reference" style="display: none;">#</th>
                                <th class="sortable-report" data-col="name" style="cursor:pointer;">
                                    {{ __("app.name") }}
                                    @if (request('sort') === 'name')
                                        <i class="ti ti-arrow-{{ request('direction') === 'asc' ? 'up' : 'down' }} fs-5"></i>
                                    @endif
                                </th>
                                <th class="sortable-report" data-col="start_date" style="cursor:pointer;">
                                    {{ __("app.start_date") }}
                                    @if (request('sort') === 'start_date')
                                        <i class="ti ti-arrow-{{ request('direction') === 'asc' ? 'up' : 'down' }} fs-5"></i>
                                    @endif
                                </th>
                                <th>{{ __("app.end_date_period") }}</th>
                                <th class="sortable-report" data-col="description" style="cursor:pointer;">
                                    {{ __("app.description") }}
                                    @if (request('sort') === 'description')
                                        <i class="ti ti-arrow-{{ request('direction') === 'asc' ? 'up' : 'down' }} fs-5"></i>
                                    @endif
                                </th>
                                <th class="text-center sortable-report" data-col="scheduled" style="cursor:pointer;">
                                    {{ __("app.scheduled") }}
                                    @if (request('sort') === 'scheduled')
                                        <i class="ti ti-arrow-{{ request('direction') === 'asc' ? 'up' : 'down' }} fs-5"></i>
                                    @endif
                                </th>
                                <th class="table-actions sticky-search-button">{{ __("app.actions") }}</th>
                            </tr>
                            {{-- Ligne de filtres --}}
                            <tr class="bg-light">
                                <th style="display: none;"></th>
                                <th>
                                    <input type="text" class="form-control form-control-sm" name="filter_name" value="{{ request('filter_name') }}" placeholder="{{ __('app.search') }}..." />
                                </th>
                                <th>
                                    <input type="text" class="form-control form-control-sm" name="filter_start_date" value="{{ request('filter_start_date') }}" placeholder="{{ __('app.search') }}..." />
                                </th>
                                <th></th>
                                <th>
                                    <input type="text" class="form-control form-control-sm" name="filter_description" value="{{ request('filter_description') }}" placeholder="{{ __('app.search') }}..." />
                                </th>
                                <th></th>
                                <th class="table-actions">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button type="button" class="btn btn-sm rounded-3 p-2" style="background-color:#fde4e4;" id="reset-report-filters" title="{{ __('app.reset') }}">
                                            <i class="ti ti-filter-off fs-5 text-danger"></i>
                                        </button>
                                        <button type="submit" class="btn btn-sm rounded-3 p-2" style="background-color:#e0f5e0;" title="{{ __('app.search') }}">
                                            <i class="ti ti-search fs-5 text-success"></i>
                                        </button>
                                        <a href="{{ route('training-report.list', array_merge([$locale], ['show_all' => '1'])) }}" class="btn btn-sm rounded-3 px-2 d-flex align-items-center" style="background-color:#e0eeff;" title="{{ __('app.all') }}">
                                            <span class="text-primary fw-semibold">{{ __('app.all') }}</span>
                                        </a>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($training_reports as $training_report)
                            @php
                            $action = route('training-report.destroy', [$locale]);
                            $id = $training_report->id;
                            $name = $training_report->name;
                            $message_question = __('message.confirmation_delete_item');
                            $message_warning = '';
                            @endphp
                            <tr>
                                <td class="table-reference" style="display: none;">{{ $training_report->id }}</td>
                                <td>{{ $training_report->name }}</td>
                                <td>{{ $training_report->start_date }}</td>
                                <td>
                                    @if ($training_report->date_interval == "7")
                                    {{ $training_report->date }}
                                    @else
                                    {{ $date_intervals[$training_report->date_interval] ?? '' }}
                                    @endif
                                </td>
                                <td>{{ $training_report->description }}</td>
                                <td class="text-center">
                                    @if ($training_report->scheduled)
                                    <i class="ti ti-check fs-6 text-success"></i>
                                    @else
                                    <i class="ti ti-x fs-6 text-danger"></i>
                                    @endif
                                </td>
                                <td class="table-actions sticky-search-button">
                                    <a href="{{ route('training-report.view', [$locale, $training_report->id]) }}" class="text-primary edit form-edit" data-bs-toggle-tooltip="{{ __('title.view') }}">
                                        <i class="ti ti-eye fs-5"></i>
                                    </a>
                                    <a href="{{ route('training-report.edit', [$locale, $training_report->id]) }}" class="text-primary edit form-edit" data-bs-toggle-tooltip="{{ __('title.edit') }}">
                                        <i class="ti ti-edit fs-5"></i>
                                    </a>
                                    <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                        <i class="ti ti-trash fs-5"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </form>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __('app.statistics') }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">

                    </div>
                </div>
            </div>
            <div class="card-body p-4 border-bottom">
                <h5 class="fs-4 fw-semibold mb-4">{{ __('app.application_wide') }}</h5>
                <div class="row">
                    <div class="col-md-6 text-center">
                        <div class="row">
                            <div class="col-md-6 text-end">
                                <iconify-icon icon="mdi:counter" class="ti" width="40"></iconify-icon>
                            </div>
                            <div class="col-md-6 text-start">
                                <span class="fs-7">{{ __('app.counter') }}</span>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12 text-center">
                                <a href="{{ route('statistic.users.counter', [$locale]) }}" class="btn btn-success w-200px">
                                    <b>{{ __('app.board') }}</b>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-center">
                        <div class="row">
                            <div class="col-md-6 text-end">
                                <iconify-icon icon="majesticons:users-line" class="ti" width="40"></iconify-icon>
                            </div>
                            <div class="col-md-6 text-start">
                                <span class="fs-7">{{ __('users.users') }}</span>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12 text-center">
                                <a href="{{ route('statistic.users.stats', [$locale]) }}" class="btn btn-success w-200px">
                                    <b>{{ __('app.show_graph') }}</b>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body p-4 border-bottom">
                <h5 class="fs-4 fw-semibold mb-4">{{ __('app.per_category') }}</h5>
                <div class="row">
                    @foreach ($categories as $id => $category)
                    <div class="col-md-6 text-center">
                        @if ($id > 2) <br /><br /> @endif
                        <div class="row mt-3">
                            <div class="col-md-3 text-end">
                                <iconify-icon icon="{{ $category->icon ?? 'wpf:survey' }}" class="ti" width="40"></iconify-icon>
                            </div>
                            <div class="col-md-9 text-start">
                                <span class="fs-7">{{ __('menus.' . $category->code) }}</span>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12 text-center">
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    <a href="javascript:void(0)" class="btn btn-success dialog-filter" data-type="{{ $category->code }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-filter">
                                        <b>{{ __('app.show_progress') }}</b>
                                    </a>
                                    @if ($category->code === 'personal_survey')
                                    <a href="javascript:void(0)" class="btn btn-warning dialog-filter" data-type="{{ $category->code }}" data-view-mode="simple" data-bs-toggle="modal" data-bs-target="#modal-dialog-filter">
                                        <b>{{ __('app.show_results') }}</b>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="card-body p-4 border-bottom">
                <h5 class="fs-4 fw-semibold mb-4">{{ __('app.per_group') }}</h5>
                <div class="row">
                    <div class="col-md-6 text-center">
                        <div class="row">
                            <div class="col-md-5 text-end">
                                <iconify-icon icon="mdi:user-group" class="ti" width="40"></iconify-icon>
                            </div>
                            <div class="col-md-7 text-start">
                                <span class="fs-7">{{ __('app.training_group') }}</span>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12 text-center">
                                <a href="javascript:void(0)" class="btn btn-success w-200px dialog-filter" data-type="training_group" data-bs-toggle="modal" data-bs-target="#modal-dialog-filter">
                                    <b>{{ __('app.show') }}</b>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-center">
                        <div class="row">
                            <div class="col-md-5 text-end">
                                <iconify-icon icon="qlementine-icons:user-16" class="ti" width="40"></iconify-icon>
                            </div>
                            <div class="col-md-7 text-start">
                                <span class="fs-7">{{ __('app.job_itinerary') }}</span>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12 text-center">
                                <a href="javascript:void(0)" class="btn btn-success w-200px dialog-filter" data-type="job_training_group" data-bs-toggle="modal" data-bs-target="#modal-dialog-filter">
                                    <b>{{ __('app.show') }}</b>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br />
        </div>
    </section>
</div>

<!-- Modal dialog filter -->
<form action="{{ route('statistic.user-training.result', [$locale]) }}" method="GET" id="modal-dialog-filter-form">
    <input type="hidden" name="type" id="filter-type" value="" />
    <input type="hidden" name="view_mode" id="filter-view-mode" value="" />
    <div id="modal-dialog-filter" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-filter-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white">
                        {{ __('message.filter_assigned_date') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modal-body-content-view">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="start_date" name="start_date" placeholder="{{ __('app.start_date') }}" required />
                                <label for="start_date">{{ __('app.start_date') }} ({{ __('app.inclusive') }})</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="end_date" name="end_date" placeholder="{{ __('app.end_date') }}" />
                                <label for="end_date">{{ __('app.end_date') }} ({{ __('app.inclusive') }})</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="user_status" name="user_status" aria-label="{{ __('app.user_status') }}">
                                    <option value="">{{ __('app.all') }}</option>
                                    <option value="active">{{ __('app.active') }}</option>
                                    <option value="inactive">{{ __('app.inactive') }}</option>
                                </select>
                                <label for="user_status">{{ __('app.user_status') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row training_group_id">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="training_group_id" name="training_group_id" aria-label="{{ __('app.training_group') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($training_groups as $training_group)
                                    <option value="{{ $training_group->id }}">{{ $training_group->name }}</option>
                                    @endforeach
                                </select>
                                <label for="training_group_id">{{ __('app.training_group') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row job_training_group_id">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="job_training_group_id" name="job_training_group_id" aria-label="{{ __('app.job_itinerary') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($job_training_groups as $job_training_group)
                                    <option value="{{ $job_training_group->id }}">{{ $job_training_group->name }}</option>
                                    @endforeach
                                </select>
                                <label for="job_training_group_id">{{ __('app.job_itinerary') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-filter fs-4"></i>
                        {{ __('app.submit') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        // Filtres rapports : Enter soumet le formulaire
        $("#report-filter-form input[type='text']").on("keyup", function(e) {
            if (e.keyCode === 13) { $("#report-filter-form").submit(); }
        });

        // Bouton réinitialiser : vide les champs et soumet
        $("#reset-report-filters").on("click", function() {
            $("#report-filter-form input[type='text'][name^='filter']").val("");
            $("#report-filter-form").submit();
        });

        // Tri par clic sur en-têtes des rapports
        $("th.sortable-report").on("click", function() {
            var col = $(this).data("col");
            var currentSort = $("#report-sort-field").val();
            var currentDir = $("#report-direction-field").val();
            var newDir = (currentSort === col && currentDir === "asc") ? "desc" : "asc";
            $("#report-sort-field").val(col);
            $("#report-direction-field").val(newDir);
            $("#report-filter-form").submit();
        });

        // Modal filtre par date
        $("a.dialog-filter").click(function() {
            var type = $(this).data("type");
            var viewMode = $(this).data("view-mode") || "";
            $("#start_date").val("");
            $("#end_date").val("");
            $("#training_group_id").val("");
            if (type == "training_group") {
                $(".training_group_id").show();
            } else {
                $(".training_group_id").hide();
            }
            $("#job_training_group_id").val("");
            if (type == "job_training_group") {
                $(".job_training_group_id").show();
            } else {
                $(".job_training_group_id").hide();
            }
            $("#filter-type").val(type);
            $("#filter-view-mode").val(viewMode);

            var form = $("#modal-dialog-filter-form");
            if (type == "training_group") {
                form.attr("action", "{{ route('statistic.training-group.export', [$locale]) }}");
            } else if (type == "job_training_group") {
                form.attr("action", "{{ route('statistic.job-training.export', [$locale]) }}");
            } else if (type == "form") {
                form.attr("action", "{{ route('statistic.user-form.result', [$locale]) }}");
            } else {
                form.attr("action", "{{ route('statistic.user-training.result', [$locale]) }}");
            }
        });
    });
</script>
@endsection