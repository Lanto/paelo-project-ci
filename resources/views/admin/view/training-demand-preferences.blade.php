<div class="tab-pane {{ $training_demand_preferences_tab }}" id="pills-training-demand-preferences" role="tabpanel" aria-labelledby="pills-training-demand-preferences-tab" tabindex="0">
    <div class="row">
        <div class="main-content container-fluid">
            <section class="section">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __("admin.training_demand_options") }}
                        </h4>
                    </div>
                </div>
                <form action="{{ route('admin-view.store-company', [$locale]) }}" method="POST" class="preference-confirm-form">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="demand_require_team" name="demand_require_team" aria-label="{{ __('admin.require_the_team_before_submitting_a_demand') }}">
                                    @foreach ($yes_or_no_lists as $yes_or_no)
                                    <option value="{{ $yes_or_no->id }}" {{ $company->demand_require_team === $yes_or_no->id ? 'selected' : '' }}>{{ __("app.$yes_or_no->name") }}</option>
                                    @endforeach
                                </select>
                                <label for="demand_require_team">{{ __('admin.require_the_team_before_submitting_a_demand') }}</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="demand_require_division" name="demand_require_division" aria-label="{{ __('admin.require_the_division_location_before_selecting_a_user') }}">
                                    @foreach ($yes_or_no_lists as $yes_or_no)
                                    <option value="{{ $yes_or_no->id }}" {{ $company->demand_require_division === $yes_or_no->id ? 'selected' : '' }}>{{ __("app.$yes_or_no->name") }}</option>
                                    @endforeach
                                </select>
                                <label for="demand_require_division">{{ __('admin.require_the_division_location_before_selecting_a_user') }}</label>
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

    });
</script>