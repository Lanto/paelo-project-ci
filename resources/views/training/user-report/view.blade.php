@extends('layouts.app-bo')
@section('title', $user_report->report->name)
@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ $user_report->user->fname }} {{ $user_report->user->lname }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b> {{ __('app.report') }} : </b> {{ $user_report->report->name }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('assign-users.view', [$locale, $user_report->user_id]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                <hr>
                <div class="row mt-3">
                    <div class="col-md-4 text-end fw-bold">{{ __('app.responsible') }}</div>
                    <div class="col-md-8 text-start">{{ $user_report->responsible_object->fname }} {{ $user_report->responsible_object->lname }}</div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4 text-end fw-bold">{{ __('app.completed_date') }}</div>
                    <div class="col-md-8 text-start">{{ $user_report->completed_date }}</div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4 text-end fw-bold">{{ __('app.localisation') }}</div>
                    <div class="col-md-8 text-start">{{ $user_report->localisation }}</div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4 text-end fw-bold">{{ __('app.date') }}</div>
                    <div class="col-md-8 text-start">{{ $user_report->date }}</div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4 text-end fw-bold">{{ __('app.hour') }}</div>
                    <div class="col-md-8 text-start">{{ $user_report->hour }}</div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h4 class="mb-4 card-title">{{ __('app.tasks') }}</h4>
                    </div>
                    <div class="col-md-8 text-end">
                        <div class="mb-3 card-subtitle">
                            {{ __('app.Total') }} <b>{{ count($user_report->user_report_tasks) }}</b> {{ __('app.items') }}
                        </div>
                    </div>
                </div>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="table-reference" style="display: none;">#</th>
                                <th>{{ __("app.task") }}</th>
                                <th>{{ __("app.reference") }}</th>
                                <th>{{ __("app.conform") }}</th>
                                <th>{{ __("app.non_conform") }}</th>
                                <th>{{ __("app.na") }}</th>
                                <th class="table-actions">{{ __("app.actions") }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($user_report_tasks as $name => $report_tasks)
                            <tr>
                                <td colspan="7"><b>{{ $name }}</b></td>
                            </tr>
                            @foreach ($report_tasks as $user_report_task)
                            <tr>
                                <td style="display: none;">{{ $user_report_task->id }}</td>
                                <td>{{ $user_report_task->task }}</td>
                                <td>{{ $user_report_task->reference }}</td>
                                <td>
                                    @if ($user_report_task->conform)
                                    <i class="ti ti-check fs-6 text-success"></i>
                                    @else
                                    <i class="ti ti-x fs-6 text-danger"></i>
                                    @endif
                                </td>
                                <td>
                                    @if ($user_report_task->non_conform)
                                    <i class="ti ti-check fs-6 text-success"></i>
                                    @else
                                    <i class="ti ti-x fs-6 text-danger"></i>
                                    @endif
                                </td>
                                <td>
                                    @if ($user_report_task->na)
                                    <i class="ti ti-check fs-6 text-success"></i>
                                    @else
                                    <i class="ti ti-x fs-6 text-danger"></i>
                                    @endif
                                </td>
                                <td class="table-actions">
                                    
                                </td>
                            </tr>
                            @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        
    });
</script>
@endsection