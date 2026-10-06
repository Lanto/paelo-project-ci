<div class="tab-pane {{ $training_renewal_preferences_tab }}" id="pills-training-renewal-preferences" role="tabpanel" aria-labelledby="pills-training-renewal-preferences-tab" tabindex="0">
    <div class="row">
        <div class="main-content container-fluid">
            <section class="section">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __("admin.training_renewal_options") }}
                        </h4>
                    </div>
                </div>
                <form action="{{ route('admin-view.store-company', [$locale]) }}" method="POST" class="preference-confirm-form">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="auto_reassign_training" name="auto_reassign_training" aria-label="{{ __('admin.auto_reassign_training') }}">
                                    @foreach ($yes_or_no_lists as $yes_or_no)
                                    <option value="{{ $yes_or_no->id }}" {{ (int)($company->auto_reassign_training ?? 0) === (int)$yes_or_no->id ? 'selected' : '' }}>{{ __("app.$yes_or_no->name") }}</option>
                                    @endforeach
                                </select>
                                <label for="auto_reassign_training">{{ __('admin.auto_reassign_training') }}</label>
                            </div>
                            <div class="badge bg-danger-subtle text-danger text-wrap text-center fw-normal p-3 mb-3 {{ (int)($company->auto_reassign_training ?? 0) === 1 ? '' : 'd-none' }}" id="auto-reassign-yes-warning">
                                <i class="ti ti-alert-circle fs-5 me-1 align-middle"></i>
                                {{ __('admin.auto_reassign_training_yes_warning') }}
                                <br>
                                {{ __('admin.auto_reassign_training_yes_warning_2') }}
                            </div>
                        </div>
                    </div>
                    <div class="row {{ (int)($company->auto_reassign_training ?? 0) === 1 ? 'd-none' : '' }}" id="expiry-notify-users-wrapper">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="expiry_notify_user_ids" class="form-label">{{ __('admin.expiry_notify_users') }}</label>
                                <select class="form-select select2" id="expiry_notify_user_ids" name="expiry_notify_user_ids[]" multiple="multiple" aria-label="{{ __('admin.expiry_notify_users') }}">
                                    @foreach ($renewal_notify_users as $notify_user)
                                    <option value="{{ $notify_user->id }}" {{ in_array((int)$notify_user->id, $company->expiryNotifyUserIds(), true) ? 'selected' : '' }}>
                                        {{ $notify_user->full_name }}
                                    </option>
                                    @endforeach
                                </select>
                                <p class="text-muted mt-2 mb-0">{{ __('admin.expiry_notify_users_help') }}</p>
                            </div>
                        </div>
                    </div>
                    <br />
                    <div class="form-actions">
                        <div class="text-center">
                            <button type="submit" name="save" class="btn btn-primary">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.save') }}
                            </button>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        function toggleExpiryNotifyUsers() {
            var isYes = String($('#auto_reassign_training').val()) === '1';
            $('#expiry-notify-users-wrapper').toggleClass('d-none', isYes);
            $('#auto-reassign-yes-warning').toggleClass('d-none', !isYes);
        }

        $('#auto_reassign_training').on('change', toggleExpiryNotifyUsers);
        toggleExpiryNotifyUsers();

        $('#pills-training-renewal-preferences-tab').on('shown.bs.tab', function() {
            if ($('#expiry_notify_user_ids').hasClass('select2-hidden-accessible')) {
                $('#expiry_notify_user_ids').select2('destroy');
            }
            $('#expiry_notify_user_ids').select2({ width: '100%' });
        });
    });
</script>
