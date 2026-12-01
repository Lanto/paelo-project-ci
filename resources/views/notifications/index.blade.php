@extends('layouts.app-bo')
@section('title', __('app.notifications'))

@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="material-symbols:notifications-active-outline"></iconify-icon>
                            {{ __("menus.scheduled_notifications") }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $notifications->total() }}</b> {{ __('app.items') }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <button type="button"
                            class="btn btn-danger d-flex align-items-center gap-1 fs-3 py-2 px-9"
                            id="delete-selected-notifications"
                            data-action="{{ route('notifications.destroy-selected', [$locale]) }}"
                            data-question="{{ __('message.confirmation_delete_item') }}"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-dialog-delete"
                            disabled>
                            <i class="ti ti-trash fs-4"></i>
                            {{ __('app.delete_selected') }}
                        </button>
                        <a href="{{ route('notifications.create', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-plus fs-4"></i>
                            {{ __("app.create") }}
                        </a>
                    </div>
                </div>

                <form action="{{ route('notifications.index', [$locale]) }}" method="GET" id="form-search">
                <!-- Pagination au-dessus -->
                <div class="mt-3">
                    {{ $notifications->appends(request()->query())->links() }}
                </div>

                <!-- Tableau -->
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="text-center" style="width:1%;">
                                    <input type="checkbox" class="form-check-input" id="notification-select-all" title="{{ __('app.select_all') }}" />
                                </th>
                                <th class="table-reference">#</th>
                                <th>{{ __('app.user') }}</th>
                                <th>{{ __('app.category') }}</th>
                                <th>{{ __('app.employer') }}</th>
                                <th>{{ __('app.department') }}</th>
                                <th>{{ __('app.training') }}</th>
                                <th>{{ __('app.notify_on') }}</th>
                                <th>{{ __('app.attachments') }}</th>
                                <th class="table-actions sticky-search-button">{{ __('app.actions') }}</th>
                            </tr>
                        </thead>
                        <thead class="thead-light">
                            <tr>
                                <th></th>
                                <th class="table-reference">
                                    <input type="text" class="form-control" name="search[id]" value="{{ $search['id'] ?? '' }}" placeholder="{{ __('app.search') }}" />
                                </th>
                                <th>
                                    <input type="text" class="form-control" name="search[user]" value="{{ $search['user'] ?? '' }}" placeholder="{{ __('app.search') }}" />
                                </th>
                                <th>
                                    <input type="text" class="form-control" name="search[category]" value="{{ $search['category'] ?? '' }}" placeholder="{{ __('app.search') }}" />
                                </th>
                                <th>
                                    <input type="text" class="form-control" name="search[employer]" value="{{ $search['employer'] ?? '' }}" placeholder="{{ __('app.search') }}" />
                                </th>
                                <th>
                                    <input type="text" class="form-control" name="search[department]" value="{{ $search['department'] ?? '' }}" placeholder="{{ __('app.search') }}" />
                                </th>
                                <th>
                                    <input type="text" class="form-control" name="search[training]" value="{{ $search['training'] ?? '' }}" placeholder="{{ __('app.search') }}" />
                                </th>
                                <th>
                                    <select class="form-select" name="search[notify_on]" aria-label="{{ __('app.notify_on') }}">
                                        <option value="">&nbsp;</option>
                                        <option value="1" {{ (string) ($search['notify_on'] ?? '') === '1' ? 'selected' : '' }}>{{ __('app.notify_on_completed') }}</option>
                                        <option value="2" {{ (string) ($search['notify_on'] ?? '') === '2' ? 'selected' : '' }}>{{ __('app.notify_on_document_attached') }}</option>
                                    </select>
                                </th>
                                <th>
                                    <select class="form-select" name="search[attachments]" aria-label="{{ __('app.attachments') }}">
                                        <option value="">&nbsp;</option>
                                        <option value="0" {{ (string) ($search['attachments'] ?? '') === '0' ? 'selected' : '' }}>{{ __('app.none') !== '' ? __('app.none') : '—' }}</option>
                                        <option value="1" {{ (string) ($search['attachments'] ?? '') === '1' ? 'selected' : '' }}>{{ __('app.attestation') }}</option>
                                        <option value="2" {{ (string) ($search['attachments'] ?? '') === '2' ? 'selected' : '' }}>{{ __('app.attestation_answers') }}</option>
                                        <option value="4" {{ (string) ($search['attachments'] ?? '') === '4' ? 'selected' : '' }}>{{ __('app.documents') }}</option>
                                    </select>
                                </th>
                                <th class="table-actions sticky-search-button">
                                    <a class="btn bg-danger-subtle text-danger" href="{{ route('notifications.index', [$locale]) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                        <i class="ti ti-filter-off fs-4"></i>
                                    </a>
                                    <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                        <i class="ti ti-search fs-4"></i>
                                    </button>
                                    <button class="btn bg-primary-subtle text-primary text-nowrap" type="submit" name="per_page" value="all" title="{{ __('app.display_all') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                        {{ __('app.display_all') }}
                                    </button>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($notifications as $notification)
                            @php
                                $action = route('notifications.destroy', [$locale, $notification->id]);
                                $id = $notification->id;
                                $name = $notification->user ? $notification->user->full_name : 'N/A';
                                $message_question = __('message.confirmation_delete_item');
                                $message_warning = '';
                            @endphp
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox" class="form-check-input notification-select" value="{{ $notification->id }}" />
                                </td>
                                <td class="table-reference">{{ $notification->id }}</td>
                                <td>{{ $notification->user ? $notification->user->fullname : 'N/A' }}</td>
                                <td>{{ $notification->category_id ? ($notification->category->translatedName() ?: 'N/A') : 'N/A' }}</td>
                                <td>{{ $notification->employer_id > 0 ? ($notification->employer ? $notification->employer->name : 'N/A') : __('app.all') }}</td>
                                <td>{{ $notification->department_id > 0 ? ($notification->department ? $notification->department->name : 'N/A') : __('app.all') }}</td>
                                <td>
                                    @if ((int) $notification->category_id >= 7)
                                        {{ $formNames[$notification->training_id] ?? 'N/A' }}
                                    @else
                                        {{ $notification->training->name ?: 'N/A' }}
                                    @endif
                                </td>
                                <td>
                                    @if($notification->notify_on == 1)
                                        <span class="badge bg-success">{{ __('app.notify_on_completed') }}</span>
                                    @elseif($notification->notify_on == 2)
                                        <span class="badge bg-info">{{ __('app.notify_on_document_attached') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($notification->attachments == 0)
                                        <span class="badge bg-secondary">{{ __('app.none') }}</span>
                                    @elseif($notification->attachments == 1)
                                        <span class="badge bg-primary">{{ __('app.attestation') }}</span>
                                    @elseif($notification->attachments == 2)
                                        <span class="badge bg-warning">{{ __('app.attestation_answers') }}</span>
                                    @elseif($notification->attachments == 4)
                                        <span class="badge bg-info">{{ __('app.documents') }}</span>
                                    @endif
                                </td>
                                <td class="table-actions sticky-search-button">
                                    <a href="{{ route('notifications.edit', [$locale, 'notification' => $notification]) }}" class="text-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ __('title.edit') }}">
                                        <i class="ti ti-edit fs-5"></i>
                                    </a>
                                    <a href="javascript:void(0)" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ __('title.delete') }}">
                                        <i class="ti ti-trash fs-5 text-danger"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            @if (!count($notifications))
                            <tr>
                                <td colspan="10">
                                    {{ __('app.no_results_found') }}
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- Pagination en-dessous -->
                <div class="mt-3">
                    {{ $notifications->appends(request()->query())->links() }}
                </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var selectAll = document.getElementById('notification-select-all');
        var deleteBtn = document.getElementById('delete-selected-notifications');

        function rowBoxes() {
            return document.querySelectorAll('input.notification-select');
        }

        function refreshSelection() {
            var boxes = rowBoxes();
            var checked = document.querySelectorAll('input.notification-select:checked');
            if (deleteBtn) {
                deleteBtn.disabled = checked.length === 0;
            }
            if (selectAll) {
                selectAll.checked = boxes.length > 0 && checked.length === boxes.length;
                selectAll.indeterminate = checked.length > 0 && checked.length < boxes.length;
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                rowBoxes().forEach(function (box) {
                    box.checked = selectAll.checked;
                });
                refreshSelection();
            });
        }

        rowBoxes().forEach(function (box) {
            box.addEventListener('change', refreshSelection);
        });

        if (deleteBtn) {
            deleteBtn.addEventListener('click', function () {
                if (deleteBtn.disabled) {
                    return;
                }
                var ids = Array.prototype.map.call(
                    document.querySelectorAll('input.notification-select:checked'),
                    function (box) { return box.value; }
                ).join(',');
                set_data_delete(
                    deleteBtn.getAttribute('data-action'),
                    ids,
                    '',
                    '',
                    deleteBtn.getAttribute('data-question')
                );
            });
        }
    });
</script>

@endsection

