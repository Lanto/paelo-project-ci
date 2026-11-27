<div class="card" id="{{ $training_name }}">
    <div class="card-body">
        <div class="d-md-flex align-items-center justify-content-between">
            <div class="mb-4 mb-md-0">
                <h4 class="card-title">
                    <iconify-icon icon="{{ $training_iconify_icon }}"></iconify-icon>
                    {{ __("menus.$training_name") }}
                </h4>
                <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($user_forms) }}</b> {{ __('app.items') }}</div>
            </div>
            <div class="d-flex align-items-center justify-content-between gap-6">
                @if ($is_assign)
                <a href="{{ route('user-form.create', [$locale, $user->id, $category_id]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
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
                        <th class="table-actions">{{ __("app.actions") }}</th>
                        <th>{{ __("app.completed") }}</th>
                        <th>{{ __("app.name") }}</th>
                    </tr>
                </thead>
                <tbody class="{{ $setting->table_tbody_class }}">
                    @foreach ($user_forms as $user_form)
                    @php
                    $action = route('user-form.destroy', [$locale]);
                    $id = $user_form->id;
                    $name = $user_form->form->name;
                    $message_question = __('message.confirmation_delete_item');
                    $message_warning = '';
                    @endphp
                    <tr>
                        <td class="table-actions">
                            <a href="{{ route('user-form.view-form-id', [$locale, $user_form->id]) }}" class="text-primary view" data-bs-toggle-tooltip="{{ __('title.view') }}">
                                <i class="ti ti-eye fs-5"></i>
                            </a>
                            @if(optional(auth()->user()->role_user)->role_id != 6)
                            <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                <i class="ti ti-trash fs-5"></i>
                            </a>
                            @if ($user_form->active)
                            <a href="{{ route('user-form.disable', [$locale, $user_form->id]) }}" class="text-warning edit" title="{{ __('app.disable') }}">
                                <i class="ti ti-player-pause fs-5"></i>
                            </a>
                            @else
                            <a href="{{ route('user-form.enable', [$locale, $user_form->id]) }}" class="text-warning edit" title="{{ __('app.enable') }}">
                                <i class="ti ti-player-play fs-5"></i>
                            </a>
                            @endif
                            @if ($user_form->completed)
                            <a href="{{ route('user-form.print', [$locale, $user_form->id]) }}" class="text-info edit" title="{{ __('app.print') }}" target="_blank">
                                <i class="ti ti-printer fs-5"></i>
                            </a>
                            @endif
                            @endif
                        </td>
                        <td>{{ $user_form->completed_date }}</td>
                        <td class="text-wrap" style="min-width: 200px; max-width: 350px; word-break: break-word;">{{ $user_form->form->name }}</td>
                    </tr>
                    @endforeach
                    @if (!count($user_forms))
                    <tr>
                        <td colspan="3">
                            {{ __('app.no_results_found') }}
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>