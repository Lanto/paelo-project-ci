<div class="row">
    <div class="col-md-4">
        <h4 class="mb-4 card-title">{{ __('app.modules') }}</h4>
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
                <th>{{ __("app.module") }}</th>
                <th>{{ __("app.title") }}</th>
                <th>{{ __("app.time_taken") }}</th>
                <th class="table-actions">{{ __("app.actions") }}</th>
                <th></th>
            </tr>
        </thead>
        <tbody class="{{ $setting->table_tbody_class }}">
            @php $j = 0; @endphp
            @foreach ($type_modules as $type => $modules)
                <tr>
                    <td colspan="6" class="header-group">{{ __("app.$type") }}</td>
                </tr>
                @foreach ($modules as $module)
                    @foreach ($tasks[$module->id] as $i => $task)
                        @php
                            $track_record = $track_records[$module->id][$task->id];
                            $is_completed = $status_modules[$module->id]['completed'];
                            $is_validated = $status_modules[$module->id]['validated'];
                            $completed_date = $status_modules[$module->id]['date'];
                            $user_training_module = $user_training_modules[$module->id] ?? false;
                            $score = $user_training_module ? ($user_training_module->score < 0 ? 0 : $user_training_module->score) : 0;
                            $passing_threshold = ($user_training->training && $user_training->training->threshold > 0) ? (int) $user_training->training->threshold : 80;
                        @endphp
                        <tr>
                            <td style="display: none;">{{ $task->id }}</td>
                            @if ($i == 0)
                            <td rowspan="{{ count($tasks[$module->id]) }}">
                                {{ $module->name }}
                            @if ($is_completed)
                                    @if ($module->type != 'Exam' || $score >= $passing_threshold)
                                        <div class="text-success">
                                            {{ __('app.completed') }}
                                        </div>
                                        <div class="text-success">
                                            @if ($module->type == 'Exam') ({{ $score }}%) @endif {{ $completed_date }}
                                        </div>
                                    @else
                                        <div class="text-danger">
                                            @if ($module->type == 'Exam') ({{ $score }}%) @endif {{ $completed_date }}
                                        </div>
                                    @endif
                                @endif
                            </td>
                            @endif
                            <td @if ($track_record->answer_points > 0 && $track_record->module->type != 'Exam') class="text-success" @endif>
                                @if ($track_record->module->type == 'Exam')
                                    <i class="ti ti-help fs-6 text-default"></i>
                                @else
                                    @if ($track_record->answer_points > 0)
                                    <i class="ti ti-check fs-6 text-success"></i>
                                    @elseif ($track_record->id == $track_record_id_here)
                                    <i class="ti ti-arrow-big-right fs-6 text-primary"></i>
                                    @elseif ($track_record->answer_points && $track_record->answer_points < -1)
                                    <i class="ti ti-alert-circle fs-6 text-danger"></i>
                                    @else
                                    <i class="ti ti-info-circle fs-6 text-default"></i>
                                    @endif
                                @endif
                                {{ $task->title }}
                            </td>
                            <td>{{ $track_record->time_taken }}</td>
                            @if ($user_training->training->randomize && $track_record->module->type == 'Exam')
                                @if ($theory_completed)
                                    @if ($i == 0)
                                    <td class="text-center" rowspan="{{ count($tasks[$module->id]) }}">
                                        @if ($exam_attempt && $track_record->user_training->training->exam_locked == 0)
                                            <a href="{{ route('track-record.randomize', [$locale, $track_record->id]) }}">
                                                <i class="ti ti-circle-caret-right fs-7 text-primary"></i>
                                            </a>
                                        @else 
                                            @if (!$is_completed || ($is_validated && !$track_record->user_training->training->disable))
                                                @if (!$user_training_module->completion_date)
                                                <a href="{{ route('track-record.randomize', [$locale, $track_record->id]) }}">
                                                    <i class="ti ti-circle-caret-right fs-7 text-primary"></i>
                                                </a>
                                                @endif
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-center" rowspan="{{ count($tasks[$module->id]) }}">
                                        @if (!$is_completed && $blink_exam_module_id == $track_record->module->id)
                                        <i class="ti ti-arrow-big-left fs-6 text-danger blink"></i>
                                        {{ __('app.here') }}
                                        @endif
                                    </td>
                                    @endif
                                @endif
                            @else
                            <td class="text-center">
                                @if ($j == 0 || $track_record->answer_points != -1 || $track_record->id == $track_record_id_here || $track_record->duration)
                                    @if (!$track_record->duration || 1)
                                        @if ($track_record->module->type == 'Exam')
                                            @if ($theory_completed)
                                                @if ($exam_attempt && $track_record->user_training->training->exam_locked == 0)
                                                    <a href="{{ route('track-record.exam', [$locale, $track_record->id]) }}" data-bs-toggle-tooltip="{{ __('app.start') }}">
                                                        <i class="ti ti-circle-caret-right fs-7 text-primary"></i>
                                                    </a>
                                                @else
                                                    @if ($track_record->answer_points == -1)
                                                        @if (!$track_record->user_training->training->disable || !$is_completed)
                                                        <a href="{{ route('track-record.exam', [$locale, $track_record->id]) }}" data-bs-toggle-tooltip="{{ __('app.start') }}">
                                                            <i class="ti ti-circle-caret-right fs-7 text-primary"></i>
                                                        </a>
                                                        @endif
                                                    @endif
                                                @endif
                                            @endif
                                        @else
                                            @if (!$track_record->user_training->training->disable || !$is_completed)
                                            <a href="{{ route('track-record.exam', [$locale, $track_record->id]) }}" data-bs-toggle-tooltip="{{ __('app.start') }}">
                                                <i class="ti ti-player-play fs-6 text-primary"></i>
                                            </a>
                                            @endif
                                        @endif
                                    @endif
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($track_record->id == $track_record_id_here && !$is_completed)
                                    @if ($track_record->module->type == 'Exam')
                                        @if ($theory_completed)
                                        <i class="ti ti-arrow-big-left fs-6 text-danger blink"></i>
                                        {{ __('app.here') }}
                                        @endif
                                    @else
                                    <i class="ti ti-arrow-big-left fs-6 text-danger blink"></i>
                                    {{ __('app.here') }}
                                    @endif
                                @endif
                            </td>
                            @endif
                        </tr>
                        @php $j++; @endphp
                    @endforeach
                @endforeach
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