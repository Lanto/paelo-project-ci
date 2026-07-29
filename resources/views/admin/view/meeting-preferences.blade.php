<div class="tab-pane {{ $meeting_preferences_tab }}" id="pills-meeting-preferences" role="tabpanel" aria-labelledby="pills-meeting-preferences-tab" tabindex="0">
    <div class="row">
        <div class="main-content container-fluid">
            <section class="section">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __("admin.tiles_preferences") }}
                        </h4>
                    </div>
                </div>
                <form action="{{ route('admin-view.store-company', [$locale]) }}" method="POST" class="preference-confirm-form">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="meeting_tile_visible" name="meeting_tile_visible" aria-label="{{ __('admin.meeting_tile_visible') }}">
                                    @foreach ($yes_or_no_lists as $yes_or_no)
                                    <option value="{{ $yes_or_no->id }}" {{ $company->meeting_tile_visible === $yes_or_no->id ? 'selected' : '' }}>{{ __("app.$yes_or_no->name") }}</option>
                                    @endforeach
                                </select>
                                <label for="meeting_tile_visible">{{ __('admin.meeting_tile_visible') }}</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="inspection_tile_visible" name="inspection_tile_visible" aria-label="{{ __('admin.inspection_tile_visible') }}">
                                    @foreach ($yes_or_no_lists as $yes_or_no)
                                    <option value="{{ $yes_or_no->id }}" {{ ($company->inspection_tile_visible ?? 0) === $yes_or_no->id ? 'selected' : '' }}>{{ __("app.$yes_or_no->name") }}</option>
                                    @endforeach
                                </select>
                                <label for="inspection_tile_visible">{{ __('admin.inspection_tile_visible') }}</label>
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

