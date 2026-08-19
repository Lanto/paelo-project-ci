<div class="tab-pane {{ $video_preferences_tab }}" id="pills-video-preferences" role="tabpanel" aria-labelledby="pills-video-preferences-tab" tabindex="0">
    <div class="row">
        <div class="main-content container-fluid">
            <section class="section">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __("admin.task_video_options") }}
                        </h4>
                    </div>
                </div>
                <form action="{{ route('admin-view.store-company', [$locale]) }}" method="POST" class="preference-confirm-form">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="task_video_restrict_fstforward" name="task_video_restrict_fstforward" aria-label="{{ __('admin.restrict_video_fast_forward') }}">
                                    @foreach ($yes_or_no_lists as $yes_or_no)
                                    <option value="{{ $yes_or_no->id }}" {{ (int)$company->task_video_restrict_fstforward === (int)$yes_or_no->id ? 'selected' : '' }}>{{ __("app.$yes_or_no->name") }}</option>
                                    @endforeach
                                </select>
                                <label for="task_video_restrict_fstforward">{{ __('admin.restrict_video_fast_forward') }}</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="task_video_reminder" name="task_video_reminder" value="{{ $company->task_video_reminder }}" placeholder="{{ __('admin.video_watching_reminder') }}" />
                                <label for="task_video_reminder">{{ __('admin.video_watching_reminder') }}</label>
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