<div class="row">
    <div class="col-md-4">
        <h4 class="mb-4 card-title">{{ __('app.tasks') }}</h4>
    </div>
    <div class="col-md-8 text-end">
        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($user_training->track_records) }}</b> {{ __('app.items') }}</div>
    </div>
</div>
<div class="{{ $setting->table_div_class }}">
    <table class="table mb-0 text-nowrap">
        <thead class="{{ $setting->table_thead_class }}">
            <tr>
                <th class="table-reference" style="display: none;">#</th>
                <th>{{ __("app.attestation") }}</th>
                <th>{{ __("app.title") }}</th>
                <th class="text-center">{{ __("app.checked") }}</th>
                <th>{{ __("app.date") }}</th>
                <th class="table-actions">{{ __("app.actions") }}</th>
            </tr>
        </thead>
        <tbody class="{{ $setting->table_tbody_class }}">
            @foreach ($user_training->track_records as $track_record)
            @php
            $module_id = $track_record->module->id;
            $is_completed = $status_modules[$module_id]['completed'];
            $completed_date = $status_modules[$module_id]['date'];

            $task_id = $track_record->task->id;
            $is_completed_task = $status_tasks[$task_id]['completed'];
            $completed_date_task = $status_tasks[$task_id]['date'];
            @endphp
            <tr>
                <td style="display: none;">{{ $track_record->task->id }}</td>
                <td>
                    @if ($is_completed_task)
                        {{ $completed_date_task }}
                    @endif
                </td>
                <td>{{ $track_record->task->title }}</td>
                <td class="text-center">
                    @if ($track_record->trainee)
                    <i class="ti ti-check fs-6 text-success"></i>
                    @else
                    <i class="ti ti-x fs-6 text-danger"></i>
                    @endif
                </td>
                <td>{{ $track_record->last_stop_date }}</td>
                <td class="text-center">
                    <a href="{{ route('track-record.read', [$locale, $track_record->id]) }}" data-bs-toggle-tooltip="{{ __('app.start') }}">
                        <i class="ti ti-player-play fs-6 text-primary"></i>
                    </a>
                </td>
            </tr>
            @endforeach
            @if (!count($user_training->track_records))
            <tr>
                <td colspan="6">
                    {{ __('app.no_results_found') }}
                </td>
            </tr>
            @endif
        </tbody>
    </table>
</div>