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
