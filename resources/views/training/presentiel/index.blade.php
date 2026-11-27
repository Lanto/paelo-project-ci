@extends('layouts.app-bo')
@section('title', __('app.presentiel_trainings'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="training-demand">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="solar:book-bookmark-minimalistic-outline"></iconify-icon>
                            {{ __("app.presentiel_trainings") }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($presentiels) }}</b> {{ __('app.items') }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('presentiel.to-schedule', [$locale]) }}" class="btn btn-warning d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-calendar-time fs-4"></i>
                            {{ __('app.presentiel_to_schedule') }}
                        </a>
                        <a href="javascript:void(0)" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-dialog-export-costs">
                            <i class="ti ti-file-export fs-4"></i>
                            {{ __('app.export_costs') }}
                        </a>
                        <a href="javascript:void(0)" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-dialog-export-trainings">
                            <i class="ti ti-file-export fs-4"></i>
                            {{ __('app.export_trainings') }}
                        </a>
                        @if ($is_archive)
                        <a href="{{ route('presentiel.list', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                        @else
                        <a href="{{ route('presentiel.list.archive', [$locale, 1]) }}" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-file-zip fs-4"></i>
                            {{ __("app.archived_completed_presentiel_trainings") }}
                        </a>
                        <a href="{{ route('presentiel.create', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-plus fs-4"></i>
                            {{ __("app.schedule_a_presentiel_training") }}
                        </a>
                        @endif
                    </div>
                </div>
                <form action="{{ route($current_route_name, [$locale, $is_archive]) }}" method="GET" id="form-search">
                    <div class="mt-3">
                        {{ $presentiels->appends(request()->query())->links() }}
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="table-reference" style="display: none;">#</th>
                                    <th class="sortable-col">{{ __("app.prefix") }}</th>
                                    <th class="sortable-col">{{ __("app.training") }}</th>
                                    <th class="text-center sortable-col">{{ __("app.assignment_date") }}</th>
                                    <th class="text-center sortable-col">{{ __("app.due_date") }}</th>
                                    <th class="text-center sortable-col">{{ __("app.start_time") }}</th>
                                    <th class="sortable-col">{{ __("app.training_location") }}</th>
                                    <th class="sortable-col">{{ __("app.trainer") }}</th>
                                    <th>{{ __("app.trainees") }}</th>
                                    <th class="text-center">{{ __("app.completed_follow_up_actions") }}</th>
                                    <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                <th class="table-reference" style="display: none;"></th>
                                <th>
                                    <input type="text" class="form-control" id="prefix" name="search[prefix]"/>
                                </th>
                                <th>
                                    <input type="text" class="form-control" id="name" name="search[name]"/>
                                </th>
                                <th>
                                    <input type="text" class="form-control daterange" id="start_date" name="search[start_date]" value="{{ $search['start_date'] ?? '' }}"/>
                                </th>
                                <th>
                                    <input type="text" class="form-control daterange" id="end_date" name="search[end_date]"/>
                                </th>
                                <th></th>
                                <th>
                                    <select class="form-select" id="training_location_id" name="search[training_location_id]" aria-label="{{ __('users.training_location') }}">
                                        <option value="">&nbsp;</option>
                                        @foreach ($training_locations as $training_location)
                                        <option value="{{ $training_location->id }}">{{ $training_location->name }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select class="form-select" id="trainer_id" name="search[trainer_id]" aria-label="{{ __('app.trainer') }}">
                                        <option value="">&nbsp;</option>
                                        @foreach ($trainers as $trainer)
                                        <option value="{{ $trainer->id }}">
                                            {{ $trainer->fname }} {{ $trainer->lname}} ({{ $trainer->training_institution}}) @if (!$trainer->user_id) [Ext]@endif
                                        </option>
                                        @endforeach
                                    </select>
                                </th>
                                <th></th>
                                <th>
                                    <select class="form-select" id="followup" name="search[followup]" aria-label="{{ __('app.followup') }}">
                                        <option value="">&nbsp;</option>
                                        @foreach ($followups as $key => $val)
                                        <option value="{{ $key }}">{{ $val }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th class="table-actions sticky-search-button">
                                    <a class="btn bg-danger-subtle text-danger" 
                                    href="{{ route($current_route_name, [$locale, $is_archive, 'reset' => 1]) }}" 
                                    title="{{ __('app.reset_filter') }}" 
                                    data-bs-toggle="tooltip" 
                                    data-bs-placement="bottom">
                                        <i class="ti ti-filter-off fs-4"></i>
                                    </a>
                                    <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                        <i class="ti ti-search fs-4"></i>
                                    </button>
                                </th>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($presentiels as $i => $presentiel)
                                @php
                                $action = route('presentiel.destroy', [$locale]);
                                $id = $presentiel->id;
                                $name = $presentiel->training->name ?? '';
                                $message_question = __('message.confirmation_delete_item');
                                $message_warning = __('message.confirmation_delete_item_training');
                                @endphp
                                <tr>
                                    <td style="display: none;">{{ $i + 1 }}</td>
                                    <td>{{ $presentiel->training->prefix }}</td>
                                    <td class="text-wrap" style="min-width: 200px; max-width: 350px; word-break: break-word;">{{ $presentiel->training->name }}</td>
                                    <td class="text-center">{{ $presentiel->start_date }}</td>
                                    <td class="text-center">{{ $presentiel->end_date }}</td>
                                    <td class="text-center">{{ $presentiel->time_start }}</td>
                                    <td>{{ $presentiel->training_location->name }}</td>
                                    <td>{{ $presentiel->trainer->fname }} {{ $presentiel->trainer->lname }}</td>
                                    <td>
                                        @foreach ($presentiels_trainee[$presentiel->id] ?? [] as $trainee)
                                        {{ $trainee->lname }} {{ $trainee->fname }} [{{ $trainee->uid }}]<br />
                                        @endforeach
                                    </td>
                                    <td class="text-center">
                                        @if ($presentiel->followup)
                                        <i class="ti ti-square-check fs-5 text-success"></i>
                                        @else
                                        <i class="ti ti-square-x fs-5 text-danger"></i>
                                        @endif
                                    </td>
                                    <td class="sticky-search-button table-actions">
                                        <a href="{{ route('presentiel.view', [$locale, $presentiel->id]) }}" class="text-primary view" data-bs-toggle-tooltip="{{ __('title.view') }}">
                                            <i class="ti ti-eye fs-5"></i>
                                        </a>
                                        @if (!$is_archive)
                                        <a href="{{ route('presentiel.complete', [$locale, $presentiel->id]) }}" class="text-primary check" data-bs-toggle-tooltip="{{ __('title.complete') }}">
                                            <i class="ti ti-check fs-5 text-success"></i>
                                        </a>
                                        @endif
                                        @if(auth()->user()->role_user->role->id != 5)
                                        <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                            <i class="ti ti-trash fs-5 text-danger"></i>
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<!-- Modal dialog export costs -->
<form action="{{ route('presentiel.export-costs', $locale) }}" method="POST" id="modal-dialog-export-costs-form">
    @csrf
    <div id="modal-dialog-export-costs" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-export-costs-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-costs-label">
                        {{ __('app.export_costs') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning text-warning">
                        {!! __('message.confirmation_to_export') !!}
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select" id="format" name="format" aria-label="{{ __('app.format') }}">
                                    @foreach ($format as $key => $val)
                                    <option value="{{ $key }}">{{ $val }}</option>
                                    @endforeach
                                </select>
                                <label for="format">{{ __('app.format') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12" style="height: 17px;">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="column-select-all" title="{{ __('app.select_all') }}" data-bs-toggle="tooltip" checked />
                                <label class="form-check-label" for="column-select-all">{{ __('app.select_all') }}</label>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        @php $i = 1; @endphp
                        @foreach ($maps_costs as $key => $val)
                        @php $i = str_pad($i, 2, STR_PAD_LEFT); @endphp
                        <div class="col-md-4">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input column-select" name="{{ $key }}" value="{{ $key }}" placeholder="{{ $val }}" checked />
                                <label class="form-check-label" for="{{ $key }}">{{ $val }}</label>
                            </div>
                        </div>
                        @php $i++; @endphp
                        @endforeach
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary" id="btn-export">
                        <i class="ti ti-file-export fs-4"></i>
                        {{ __('app.export') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog export trainings -->
<form action="{{ route('presentiel.export-trainings', $locale) }}" method="POST" id="modal-dialog-export-trainings-form">
    @csrf
    <div id="modal-dialog-export-trainings" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-export-trainings-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-trainings-label">
                        {{ __('app.export_trainings') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning text-warning">
                        {!! __('message.confirmation_to_export') !!}
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select" id="format" name="format" aria-label="{{ __('app.format') }}">
                                    @foreach ($format as $key => $val)
                                    <option value="{{ $key }}">{{ $val }}</option>
                                    @endforeach
                                </select>
                                <label for="format">{{ __('app.format') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12" style="height: 17px;">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="column-select-all" title="{{ __('app.select_all') }}" data-bs-toggle="tooltip" checked />
                                <label class="form-check-label" for="column-select-all">{{ __('app.select_all') }}</label>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        @php $i = 1; @endphp
                        @foreach ($maps_trainings as $key => $val)
                        @php $i = str_pad($i, 2, STR_PAD_LEFT); @endphp
                        <div class="col-md-4">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input column-select" name="{{ $key }}" value="{{ $key }}" placeholder="{{ $val }}" checked />
                                <label class="form-check-label" for="{{ $key }}">{{ $val }}</label>
                            </div>
                        </div>
                        @php $i++; @endphp
                        @endforeach
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary" id="btn-export">
                        <i class="ti ti-file-export fs-4"></i>
                        {{ __('app.export') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        $(".daterange").val('');

        $('.daterange').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });

        <?php foreach ($search as $key => $val) { ?>
            $("#<?= $key ?>").val("<?= $val ?>").trigger("change");
            $("select#<?= $key ?>").change(function() {
                $("form#form-search").submit();
            });
        <?php } ?>

        $("#modal-dialog-export-costs-form #column-select-all").click(function() {
            if (this.checked) {
                $("#modal-dialog-export-costs-form .column-select").prop("checked", true);
            } else {
                $("#modal-dialog-export-costs-form .column-select").prop("checked", false);
            }
            $("#modal-dialog-export-costs-form input[type='checkbox'].column-select").change();
        });

        $("#modal-dialog-export-trainings-form #column-select-all").click(function() {
            if (this.checked) {
                $("#modal-dialog-export-trainings-form .column-select").prop("checked", true);
            } else {
                $("#modal-dialog-export-trainings-form .column-select").prop("checked", false);
            }
            $("#modal-dialog-export-trainings-form input[type='checkbox'].column-select").change();
        });

        // Tri par colonne au clic sur les en-têtes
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
@endsection