@extends('layouts.app-bo')
@section('title', $report->name)
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ $report->name }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('training.index', [$locale]) . '#' . $category->code }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 text-start mt-2">
                        {{ __('app.Total') }} <b>{{ count($report->report_entries) }}</b> {{ __('app.items') }}
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('report-entry.create', [$locale, $report->id]) }}" class="btn btn-success mb-3">
                            <i class="ti ti-plus fs-4"></i>
                            {{ __("app.add_new") }}
                        </a>
                    </div>
                </div>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="table-reference">#</th>
                                <th>{{ __("app.task") }}</th>
                                <th>{{ __("app.reference") }}</th>
                                <th class="table-actions">{{ __("app.actions") }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @php $i = 0; @endphp
                            @foreach ($report_entries_modules as $name => $report_entries)
                            <tr>
                                <td colspan="4"><b>{{ $name }}</b></td>
                            </tr>
                            @foreach ($report_entries as $report_entry)
                            @php
                            $action = route('report-entry.destroy', [$locale, $report->id]);
                            $id = $report_entry->id;
                            $name = $report_entry->task;
                            $message_question = __('message.confirmation_delete_item');
                            $message_warning = "";
                            $url_move_up = route('report-entry.move', [$locale, 'up', $report_entry->id]);
                            $url_move_down = route('report-entry.move', [$locale, 'down', $report_entry->id]);
                            if ($i == 0) $url_move_up = 'javascript:void(0)';
                            if ($i + 1 == count($report->report_entries)) $url_move_down = 'javascript:void(0)';
                            @endphp
                            <tr>
                                <td>{{ $report_entry->id }}</td>
                                <td>{{ $report_entry->task }}</td>
                                <td>{{ $report_entry->reference }}</td>
                                <td class="table-actions">
                                    <a href="{{ route('report-entry.edit', [$locale, $report->id, $report_entry->id]) }}" class="text-primary edit form-report-entry-edit" data-id="{{ $report_entry->id }}" data-bs-toggle-tooltip="{{ __('title.edit') }}">
                                        <i class="ti ti-edit fs-5"></i>
                                    </a>
                                    <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                        <i class="ti ti-trash fs-5"></i>
                                    </a>
                                    <a href="{{ $url_move_up }}" class="{{ $i == 0 ? 'disabled' : '' }}" title="{{ __('app.move_up') }}" data-bs-toggle="tooltip">
                                        <i class="ti ti-arrow-up fs-5 text-info"></i>
                                    </a>
                                    <a href="{{ $url_move_down }}" class="{{ $i + 1 == count($report->report_entries) ? 'disabled' : '' }}" title="{{ __('app.move_down') }}" data-bs-toggle="tooltip">
                                        <i class="ti ti-arrow-down fs-5 text-info"></i>
                                    </a>
                                </td>
                            </tr>
                            @php $i++; @endphp
                            @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection