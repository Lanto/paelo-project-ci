<div class="card" id="{{ $training_name }}">
    <div class="card-body">
        <div class="d-md-flex align-items-center justify-content-between">
            <div class="mb-4 mb-md-0">
                <h4 class="card-title">
                    <iconify-icon icon="{{ $training_iconify_icon }}"></iconify-icon>
                    {{ __("menus.$training_name") }}
                </h4>
                <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($forms) }}</b> {{ __('app.items') }}</div>
            </div>
            <div class="d-flex align-items-center justify-content-between gap-6">
                <a href="{{ route('form.create', [$locale, $category_id]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                    <i class="ti ti-plus fs-4"></i>
                    {{ __("app.$training_button_create") }}
                </a>
            </div>
        </div>
        <div class="{{ $setting->table_div_class }}">
            <table class="{{ $setting->table_class }}">
                <thead class="{{ $setting->table_thead_class }}">
                    <tr>
                        <th class="table-actions sticky-search-button">{{ __("app.actions") }}</th>
                        <th class="table-reference" >#</th>
                        <th>{{ __("app.name") }}</th>
                        <th class="table-reference">#</th>
                    </tr>
                </thead>
                <tbody class="{{ $setting->table_tbody_class }}">
                    @foreach ($forms as $form)
                    @php
                    $action = route('form.destroy', [$locale]);
                    $id = $form->id;
                    $name = $form->name;
                    $message_question = __('message.confirmation_delete_item');
                    $message_warning = '';
                    @endphp
                    <tr>
                        <td class="table-actions sticky-search-button">
                            @if (!$form->is_archived)
                            <a href="{{ route('form.view', [$locale, $form->id]) }}" class="text-primary view">
                                <i class="ti ti-eye fs-5"></i>
                            </a>
                            <a href="{{ route('form.edit', [$locale, $form->id]) }}" class="text-primary edit">
                                <i class="ti ti-edit fs-5"></i>
                            </a>
                            @if(Auth::user()->role_user->role_id != 5)
                                <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete">
                                    <i class="ti ti-trash fs-5"></i>
                                </a>
                            @endif
                            @php $url_archive = route('form.archive', [$locale]); @endphp
                            <a href="#" class="text-dark view" data-id="{{ $form->id }}" data-name="{{ $form->name }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-confirmation-archive" onclick="open_dialig_archive(this, '{{ $url_archive }}')">
                                <i class="ti ti-file-zip fs-5"></i>
                            </a>
                            @else
                            @php $url_unarchive = route('form.unarchive', [$locale]); @endphp
                            <a href="#" class="text-primary view" data-id="{{ $form->id }}" data-name="{{ $form->name }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-confirmation-unarchive" onclick="open_dialig_unarchive(this, '{{ $url_unarchive }}')">
                                <i class="ti ti-file-zip fs-5"></i>
                            </a>
                            @endif
                        </td>
                        <td class="table-reference">{{ $form->id }}</td>
                        <td>{{ $form->name }}</td>
                        <td class="table-reference">{{ $form->id }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>