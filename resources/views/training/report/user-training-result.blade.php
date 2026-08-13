@extends('layouts.app-bo')
@section('title', __('app.training_details'))
@section('content')

@php
    $is_survey = ($type ?? '') === 'personal_survey';
    $show_simple = request('view_mode') === 'simple';
@endphp

<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="user-training">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __('app.training_details') }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b>{{ __('app.category') }} : </b> {{ __('menus.' . $type) }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <div class="dropdown">
                            <button class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-file-export fs-4"></i>
                                {{ __("app.export") }}
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('statistic.user-training.export', array_merge(['locale' => $locale], request()->all(), ['format' => 'csv'])) }}">
                                        <i class="ti ti-file-text fs-5 me-2"></i> CSV
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('statistic.user-training.export', array_merge(['locale' => $locale], request()->all(), ['format' => 'excel'])) }}">
                                        <i class="ti ti-file-spreadsheet fs-5 me-2"></i> Excel
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <a href="{{ route('training-report.list', $locale) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                <br />
                <div class="row">
                    <div class="col-md-6 text-end">
                        <b>{{ __('app.start_date') }} ({{ __('app.inclusive') }}) : </b>
                        <span>{{ $start_date }}</span>
                    </div>
                    <div class="col-md-6 text-start">
                        <b>{{ __('app.end_date') }} ({{ __('app.inclusive') }}) : </b>
                        <span>{{ $end_date ?? ' - ' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-3">
            @if ($user_trainings->perPage() >= $user_trainings->total())
            <p>{{ __('pagination.Showing') }} {{ $user_trainings->total() }} {{ __('pagination.results') }}</p>
            @else
            {{ $user_trainings->appends(request()->query())->links() }}
            @endif
        </div>
        <div class="card">
            <div class="card-body">
                <div class="{{ $setting->table_div_class }}">
                    <form method="GET" action="{{ route('statistic.user-training.result', [$locale]) }}" id="filter-form">
                        {{-- Préserver les paramètres existants --}}
                        <input type="hidden" name="type" value="{{ request('type') }}" />
                        <input type="hidden" name="start_date" value="{{ request('start_date') }}" />
                        <input type="hidden" name="end_date" value="{{ request('end_date') }}" />
                        <input type="hidden" name="training_group_id" value="{{ request('training_group_id') }}" />
                        <input type="hidden" name="job_training_group_id" value="{{ request('job_training_group_id') }}" />
                        <input type="hidden" name="user_status" value="{{ request('user_status') }}" />
                        <input type="hidden" name="view_mode" value="{{ request('view_mode') }}" />
                        <input type="hidden" name="sort" id="sort-field" value="{{ request('sort') }}" />
                        <input type="hidden" name="direction" id="direction-field" value="{{ request('direction', 'asc') }}" />
                    <table class="{{ $setting->table_class }}" id="training-subreport-list">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="sortable" data-col="trainee">
                                    {{ __("app.trainee") }}
                                    @if (request('sort') === 'trainee')
                                        <i class="ti ti-arrow-{{ request('direction') === 'asc' ? 'up' : 'down' }} fs-5"></i>
                                    @endif
                                </th>
                                <th class="text-center">{{ __("app.status") }}</th>
                                @if (!$show_simple)
                                <th>{{ __("app.supervisors") }}</th>
                                <th>{{ __("app.instructors") }}</th>
                                @endif
                                <th class="text-center sortable" data-col="start">
                                    {{ __("app.start") }}
                                    @if (request('sort') === 'start')
                                        <i class="ti ti-arrow-{{ request('direction') === 'asc' ? 'up' : 'down' }} fs-5"></i>
                                    @endif
                                </th>
                                @if ($show_simple)
                                <th class="text-center">{{ __("app.progress") }} ({{ __("app.a") }})</th>
                                @else
                                <th class="text-center">{{ __("app.progress") }} ({{ __("app.a") }})</th>
                                <th class="text-center">{{ __("app.progress") }} ({{ __("app.i") }})</th>
                                <th class="text-center">{{ __("app.progress") }} ({{ __("app.s") }})</th>
                                @endif
                                <th class="text-center">{{ __("app.attestation") }}</th>
                                <th class="sortable" data-col="training">
                                    {{ __("app.training") }}
                                    @if (request('sort') === 'training')
                                        <i class="ti ti-arrow-{{ request('direction') === 'asc' ? 'up' : 'down' }} fs-5"></i>
                                    @endif
                                </th>
                                @if (!$show_simple)
                                <th class="text-center">{{ __("app.time_taken") }}</th>
                                @endif
                            </tr>
                            {{-- Ligne de filtres sous les en-têtes --}}
                            <tr class="bg-light">
                                <th>
                                    <input type="text" class="form-control form-control-sm" name="filter_trainee" value="{{ request('filter_trainee') }}" placeholder="{{ __('app.search') }}..." />
                                </th>
                                <th>
                                    <select class="form-select form-select-sm" name="filter_status">
                                        <option value="">{{ __('app.all') }}</option>
                                        <option value="1" {{ request('filter_status') === '1' ? 'selected' : '' }}>{{ __('app.active') }}</option>
                                        <option value="0" {{ request('filter_status') === '0' ? 'selected' : '' }}>{{ __('app.inactive') }}</option>
                                    </select>
                                </th>
                                @if (!$show_simple)
                                <th></th>
                                <th></th>
                                @endif
                                <th>
                                    <input type="text" class="form-control form-control-sm" name="filter_start" value="{{ request('filter_start') }}" placeholder="{{ __('app.search') }}..." />
                                </th>
                                @if ($show_simple)
                                <th></th>
                                @else
                                <th></th>
                                <th></th>
                                <th></th>
                                @endif
                                <th></th>
                                <th>
                                    <input type="text" class="form-control form-control-sm" name="filter_training" value="{{ request('filter_training') }}" placeholder="{{ __('app.search') }}..." />
                                </th>
                                @if (!$show_simple)
                                <th>
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button type="button" class="btn btn-sm rounded-3 p-2" style="background-color:#fde4e4;" id="reset-result-filters" title="{{ __('app.reset') }}">
                                            <i class="ti ti-filter-off fs-5 text-danger"></i>
                                        </button>
                                        <button type="submit" class="btn btn-sm rounded-3 p-2" style="background-color:#e0f5e0;" title="{{ __('app.search') }}">
                                            <i class="ti ti-search fs-5 text-success"></i>
                                        </button>
                                        <a href="{{ route('statistic.user-training.result', array_merge(['locale' => $locale], request()->except(['page', 'show_all']), ['show_all' => '1'])) }}" class="btn btn-sm rounded-3 px-2 d-flex align-items-center" style="background-color:#e0eeff;" title="{{ __('app.all') }}">
                                            <span class="text-primary fw-semibold">{{ __('app.all') }}</span>
                                        </a>
                                    </div>
                                </th>
                                @endif
                            </tr>
                            @if ($show_simple)
                            {{-- Mode simple : boutons à droite --}}
                            <tr class="bg-light">
                                <th colspan="7">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <button type="button" class="btn btn-sm rounded-3 p-2" style="background-color:#fde4e4;" id="reset-result-filters" title="{{ __('app.reset') }}">
                                            <i class="ti ti-filter-off fs-5 text-danger"></i>
                                        </button>
                                        <button type="submit" class="btn btn-sm rounded-3 p-2" style="background-color:#e0f5e0;" title="{{ __('app.search') }}">
                                            <i class="ti ti-search fs-5 text-success"></i>
                                        </button>
                                        <a href="{{ route('statistic.user-training.result', array_merge(['locale' => $locale], request()->except(['page', 'show_all']), ['show_all' => '1'])) }}" class="btn btn-sm rounded-3 px-2 d-flex align-items-center" style="background-color:#e0eeff;" title="{{ __('app.all') }}">
                                            <span class="text-primary fw-semibold">{{ __('app.all') }}</span>
                                        </a>
                                    </div>
                                </th>
                            </tr>
                            @endif
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($user_trainings as $user_training)
                            @php
                            $training = $user_training->training;
                            $user = $user_training->user;
                            if (!$training || !$training->name) continue;
                            $progress = $user_training->progress;
                            $bg_progress = $progress >= 91 && $progress <= 100 ? "bg-success" : "";
                            $bg_progress = $progress >= 11 && $progress <= 90 ? "bg-warning" : $bg_progress;
                            $bg_progress = $progress >= 0 && $progress <= 10 ? "bg-danger" : $bg_progress;
                            @endphp
                            <tr>
                                <td>{{ $user->fname }} {{ $user->lname }}</td>
                                <td class="text-center">
                                    <i class="ti ti-{{ $user_training->active ? 'circle-check text-success' : 'circle-x text-danger' }} fs-4"></i>
                                </td>
                                @if (!$show_simple)
                                <td>
                                    @foreach ($user_training->supervisors ?? [] as $supervisor)
                                        {{ $supervisor->user->fname ?? '' }} {{ $supervisor->user->lname ?? '' }}@if (!$loop->last), @endif
                                    @endforeach
                                </td>
                                <td>
                                    @foreach ($user_training->instructors ?? [] as $instructor)
                                        {{ $instructor->user->fname ?? '' }} {{ $instructor->user->lname ?? '' }}@if (!$loop->last), @endif
                                    @endforeach
                                </td>
                                @endif
                                <td class="text-center {{ $bg_progress }}">{{ $user_training->assigned_date }}</td>
                                @if ($show_simple)
                                <td class="text-center {{ $bg_progress }}">{{ $progress }}%</td>
                                @else
                                <td class="text-center {{ $bg_progress }}">{{ $progress }}%</td>
                                <td class="text-center">
                                    @php
                                        $total_tracks = $user_training->track_records->count();
                                        $instructor_count = $user_training->track_records->where('instructor', 1)->count();
                                        $progress_i = $total_tracks > 0 ? round($instructor_count / $total_tracks * 100) : 0;
                                    @endphp
                                    {{ $progress_i }}%
                                </td>
                                <td class="text-center">
                                    @php
                                        $supervisor_count = $user_training->track_records->where('supervisor', 1)->count();
                                        $progress_s = $total_tracks > 0 ? round($supervisor_count / $total_tracks * 100) : 0;
                                    @endphp
                                    {{ $progress_s }}%
                                </td>
                                @endif
                                <td class="text-center {{ $bg_progress }}">
                                    @if ($user_training->attestation)
                                    <div>
                                        <i class="ti ti-circle-check fs-4"></i>
                                        <br />
                                        {{ $user_training->attest_date }}
                                    </div>
                                    @endif
                                    @if ($user_training->certification)
                                    <div>
                                        <i class="ti ti-star fs-4"></i>
                                        <br />
                                        {{ $user_training->cert_date }}
                                    </div>
                                    @endif
                                </td>
                                <td>{{ $training->name }}</td>
                                @if (!$show_simple)
                                <td class="text-center">
                                    {{ App\Helper\Times::sec_to_time_full($user_training->track_records_duration_sum ?? ($user_training->th_duration_taken + $user_training->pr_duration_taken)) }}
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </form>
                </div>
            </div>
            <br />
        </div>
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __('app.memo') }}
                        </h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 text-center">
                        <div class="row">
                            <div class="col-md-4"></div>
                            <div class="col-md-2 text-center"><strong>{{ __('app.color') }}</strong></div>
                            <div class="col-md-6 text-start"><strong>{{ __('app.score') }}</strong></div>
                        </div>
                        <div class="row">
                            <div class="col-md-4"></div>
                            <div class="col-md-2 text-end bg-success"></div>
                            <div class="col-md-6 text-start">91% - 100%</div>
                        </div>
                        <div class="row">
                            <div class="col-md-4"></div>
                            <div class="col-md-2 text-end bg-warning"></div>
                            <div class="col-md-6 text-start">11% - 90%</div>
                        </div>
                        <div class="row">
                            <div class="col-md-4"></div>
                            <div class="col-md-2 text-end bg-danger"></div>
                            <div class="col-md-6 text-start">0% - 10%</div>
                        </div>
                    </div>
                    <div class="col-md-6 text-center">
                        <br />
                        <div class="row">
                            <div class="col-md-6 text-end">{{ __('app.attestation') }}</div>
                            <div class="col-md-6 text-start"><i class="ti ti-circle-check fs-4"></i></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 text-end">{{ __('app.certification') }}</div>
                            <div class="col-md-6 text-start"><i class="ti ti-star fs-4"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(document).ready(function() {
        // Soumission du formulaire lors de Enter dans les champs de filtre
        $("#filter-form input[type='text']").on("keyup", function(e) {
            if (e.keyCode === 13) {
                $("#filter-form").submit();
            }
        });
        // Soumission lors de changement de select
        $("#filter-form select").on("change", function() {
            $("#filter-form").submit();
        });

        // Bouton réinitialiser : vide les champs et soumet
        $("#reset-result-filters").on("click", function() {
            $("#filter-form input[type='text'][name^='filter']").val("");
            $("#filter-form select[name^='filter']").val("");
            $("#filter-form").submit();
        });

        // Tri par clic sur les en-têtes
        $("#training-subreport-list th.sortable").css("cursor", "pointer").on("click", function() {
            var col = $(this).data("col");
            var currentSort = $("#sort-field").val();
            var currentDir = $("#direction-field").val();
            var newDir = (currentSort === col && currentDir === "asc") ? "desc" : "asc";
            $("#sort-field").val(col);
            $("#direction-field").val(newDir);
            $("#filter-form").submit();
        });
    });
</script>
@endsection
