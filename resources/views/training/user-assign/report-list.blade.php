<div class="card" id="{{ $training_name }}">
    <div class="card-body">
        <div class="d-md-flex align-items-center justify-content-between">
            <div class="mb-4 mb-md-0">
                <h4 class="card-title">
                    <iconify-icon icon="{{ $training_iconify_icon }}"></iconify-icon>
                    {{ __("menus.$training_name") }}
                </h4>
                <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($user_reports) }}</b> {{ __('app.items') }}</div>
            </div>
            <div class="d-flex align-items-center justify-content-between gap-6">
                @if ($is_assign)
                <a href="{{ route('user-report.create', [$locale, $user->id, $category_id]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                    <i class="ti ti-plus fs-4"></i>
                    {{ __("app.add_new") }}
                </a>
                @endif
            </div>
        </div>
        <div class="{{ $setting->table_div_class }}">
            <table class="{{ $setting->table_class }}">
                <thead class="{{ $setting->table_thead_class }}">
                    <tr>
                        <th class="table-reference">#</th>
                        <th class="table-actions">{{ __("app.actions") }}</th>
                        <th>{{ __("app.completed") }}</th>
                        <th>{{ __("app.name") }}</th>
                        <th class="table-reference">#</th>
                    </tr>
                </thead>
                <tbody class="{{ $setting->table_tbody_class }}">
                    @foreach ($user_reports as $user_report)
                    @php
                    $action = route('user-report.destroy', [$locale]);
                    $id = $user_report->id;
                    $name = $user_report->report->name;
                    $message_question = __('message.confirmation_delete_item');
                    $message_warning = '';
                    @endphp
                    <tr>
                        <td class="table-reference">{{ $user_report->id }}</td>
                        <td class="table-actions">
                            <a href="{{ route('user-report.view', [$locale, $user_report->id]) }}" class="text-primary edit">
                                <i class="ti ti-eye fs-5"></i>
                            </a>
                            <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-primary delete">
                                <i class="ti ti-trash fs-5"></i>
                            </a>
                            @if ($user_report->active)
                            <a href="{{ route('user-report.disable', [$locale, $user_report->id]) }}" class="text-primary edit" title="{{ __('app.disable') }}">
                                <i class="ti ti-player-pause fs-5"></i>
                            </a>
                            @else
                            <a href="{{ route('user-report.enable', [$locale, $user_report->id]) }}" class="text-primary edit" title="{{ __('app.enable') }}">
                                <i class="ti ti-player-play fs-5"></i>
                            </a>
                            @endif
                        </td>
                        <td>{{ $user_report->completed_date }}</td>
                        <td>{{ $user_report->report->name }}</td>
                        <td class="table-reference">{{ $user_report->id }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>