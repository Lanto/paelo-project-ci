@extends('layouts.app-bo')
@section('title', __('menus.preferences'))
@section('content')

<div class="main-content container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="d-md-flex align-items-center justify-content-between">
                <div class="mb-4 mb-md-0">
                    <h4 class="card-title">
                        {{ __('menus.preferences') }}
                    </h4>
                    <div class="mb-3 card-subtitle"><b> {{ __('users.company') }} : </b> {{ $company->name }}</div>
                </div>
                <div class="d-flex align-items-center justify-content-between gap-6">

                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <ul class="nav nav-pills user-profile-tab" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation" data-active-tab="user_field_management">
                <button class="{{ $user_field_management_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-user-field-management-tab" data-bs-toggle="pill" data-bs-target="#pills-user-field-management" type="button" role="tab" aria-controls="pills-user-field-management" aria-selected="true">
                    <i class="ti ti-user-circle me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.user_field_management') }} </span>
                </button>
            </li>
            <li class="nav-item" role="presentation" data-active-tab="training_field_management">
                <button class="{{ $training_field_management_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-training-field-management-tab" data-bs-toggle="pill" data-bs-target="#pills-training-field-management" type="button" role="tab" aria-controls="pills-training-field-management" aria-selected="false">
                    <i class="ti ti-article me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.training_field_management') }} </span>
                </button>
            </li>
            <li class="nav-item" role="presentation" data-active-tab="video_preferences">
                <button class="{{ $video_preferences_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-video-preferences-tab" data-bs-toggle="pill" data-bs-target="#pills-video-preferences" type="button" role="tab" aria-controls="pills-video-preferences" aria-selected="false">
                    <i class="ti ti-video me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.video_preferences') }} </span>
                </button>
            </li>
            <li class="nav-item" role="presentation" data-active-tab="training_demand_preferences">
                <button class="{{ $training_demand_preferences_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-training-demand-preferences-tab" data-bs-toggle="pill" data-bs-target="#pills-training-demand-preferences" type="button" role="tab" aria-controls="pills-training-demand-preferences" aria-selected="false">
                    <i class="ti ti-book-2 me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.training_demand_preferences') }} </span>
                </button>
            </li>
            <li class="nav-item" role="presentation" data-active-tab="preference_for_temporary_profiles">
                <button class="{{ $preference_for_temporary_profiles_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-preference-temporary-profiles-tab" data-bs-toggle="pill" data-bs-target="#pills-preference-temporary-profiles" type="button" role="tab" aria-controls="pills-preference-temporary-profiles" aria-selected="false">
                    <i class="ti ti-user-exclamation me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.preference_for_temporary_profiles') }} </span>
                </button>
            </li>
            <li class="nav-item" role="presentation" data-active-tab="meeting_preferences">
                <button class="{{ $meeting_preferences_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-meeting-preferences-tab" data-bs-toggle="pill" data-bs-target="#pills-meeting-preferences" type="button" role="tab" aria-controls="pills-meeting-preferences" aria-selected="false">
                    <i class="ti ti-calendar me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.meeting_tile_preferences') }} </span>
                </button>
            </li>
            <li class="nav-item" role="presentation" data-active-tab="training_renewal_preferences">
                <button class="{{ $training_renewal_preferences_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-training-renewal-preferences-tab" data-bs-toggle="pill" data-bs-target="#pills-training-renewal-preferences" type="button" role="tab" aria-controls="pills-training-renewal-preferences" aria-selected="false">
                    <i class="ti ti-refresh me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.training_renewal_preferences') }} </span>
                </button>
            </li>
        </ul>
        <div class="card-body">
            <div class="tab-content" id="pills-tabContent">
                @include('admin.view.user-field-management')

                @include('admin.view.training-field-management')

                @include('admin.view.video-preferences')

                @include('admin.view.training-demand-preferences')

                @include('admin.view.preference-temporary-profiles')

                @include('admin.view.meeting-preferences')

                @include('admin.view.training-renewal-preferences')
            </div>
        </div>
    </div>
</div>

{{-- Modal confirmation préférences (compact, indépendant du modal global) --}}
<div class="modal fade" id="preferenceConfirmModal" tabindex="-1" aria-labelledby="preferenceConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark py-2">
                <h5 class="modal-title fs-5" id="preferenceConfirmModalLabel">{{ __('message.warning') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('app.cancel') }}"></button>
            </div>
            <div class="modal-body py-3" id="preferenceConfirmModalBody">
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x"></i>
                    {{ __('app.cancel') }}
                </button>
                <button type="button" class="btn btn-warning" id="preferenceConfirmOkBtn">
                    <i class="ti ti-check"></i>
                    {{ __('app.ok') }}
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function set_active_tab(active_tab) {
        $.ajax({
            url: '{{ route("admin-view.set-active-tab", [$locale]) }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                active_tab: active_tab
            },
            dataType: 'json',
            success: function(data) {}
        });
    }

    function confirmPreferenceChange(message, onConfirm, onCancel) {
        var modalEl = document.getElementById('preferenceConfirmModal');
        if (!modalEl || typeof bootstrap === 'undefined') {
            if (window.confirm(message)) {
                if (typeof onConfirm === 'function') {
                    onConfirm();
                }
            } else if (typeof onCancel === 'function') {
                onCancel();
            }
            return;
        }

        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        document.getElementById('preferenceConfirmModalBody').textContent = message;

        var okBtn = document.getElementById('preferenceConfirmOkBtn');
        var newOkBtn = okBtn.cloneNode(true);
        okBtn.parentNode.replaceChild(newOkBtn, okBtn);

        var confirmed = false;

        newOkBtn.addEventListener('click', function() {
            confirmed = true;
            modal.hide();
            if (typeof onConfirm === 'function') {
                onConfirm();
            }
        });

        $(modalEl).off('hidden.bs.modal.preferenceConfirm').on('hidden.bs.modal.preferenceConfirm', function() {
            $(modalEl).off('hidden.bs.modal.preferenceConfirm');
            if (!confirmed && typeof onCancel === 'function') {
                onCancel();
            }
        });

        modal.show();
    }

    function savePreferenceCheckbox(url, checkbox, id, name, isChecked) {
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
                name: name,
                is_checked: isChecked ? 1 : 0
            },
            dataType: 'json',
            success: function(data) {
                if (!data) {
                    checkbox.prop('checked', !isChecked);
                }
            },
            error: function() {
                checkbox.prop('checked', !isChecked);
            }
        });
    }

    $(function() {
        var fieldChangeMessage = @json(__('admin.confirm_preference_field_change'));
        var preferenceChangeMessage = @json(__('admin.confirm_preference_change'));

        $(document).on('click', '#pills-tab [data-active-tab]', function() {
            set_active_tab($(this).data('active-tab'));
        });

        $(document).on('change', 'input.switch-checkbox-visible', function() {
            var checkbox = $(this);
            var id = checkbox.data('id');
            var name = checkbox.attr('name');
            var isChecked = checkbox.is(':checked');

            checkbox.prop('checked', !isChecked);

            confirmPreferenceChange(fieldChangeMessage, function() {
                checkbox.prop('checked', isChecked);
                savePreferenceCheckbox('{{ route("admin-view.store", [$locale]) }}', checkbox, id, name, isChecked);
            });
        });

        $(document).on('change', 'input.switch-checkbox-visible-training', function() {
            var checkbox = $(this);
            var id = checkbox.data('id');
            var name = checkbox.attr('name');
            var isChecked = checkbox.is(':checked');

            checkbox.prop('checked', !isChecked);

            confirmPreferenceChange(fieldChangeMessage, function() {
                checkbox.prop('checked', isChecked);
                savePreferenceCheckbox('{{ route("admin-view.store-training", [$locale]) }}', checkbox, id, name, isChecked);
            });
        });

        // Capture phase : empêche le modal "Traitement en cours" de s'afficher avant la confirmation
        document.querySelectorAll('form.preference-confirm-form').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                if ($(form).data('preference-confirmed')) {
                    $(form).data('preference-confirmed', false);
                    return;
                }

                e.preventDefault();
                e.stopImmediatePropagation();

                confirmPreferenceChange(preferenceChangeMessage, function() {
                    if ($(form).querySelector && form.querySelector('#approbation_process') && form.querySelector('#approbation_process').disabled) {
                        form.querySelector('#approbation_process').disabled = false;
                    } else if ($(form).find('#approbation_process').prop('disabled')) {
                        $(form).find('#approbation_process').prop('disabled', false);
                    }
                    $(form).data('preference-confirmed', true);
                    HTMLFormElement.prototype.submit.call(form);
                });
            }, true);
        });
    });
</script>
@endsection
