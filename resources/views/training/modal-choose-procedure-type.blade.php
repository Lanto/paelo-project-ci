<!-- Modal dialog -->
<div id="modal-dialog-choose-procedure-type" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-choose-procedure-type-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary text-white">
                <h4 class="modal-title text-white" id="modal-dialog-choose-procedure-type-label">
                    {{ __('message.create_a_procedure') }}
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body p-4">
                                <h4 class="card-title text-center">{{ __('app.upload_a_new_procedure_ready_for_reading_online') }}</h4>
                                <div class="d-flex align-items-center gap-4 mb-4 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <br />
                                        <br />
                                    </div>
                                    <p class="mb-0 text-center">
                                        <iconify-icon icon="{{ $training_iconify_icon }}"></iconify-icon>
                                        {{ __("menus.$training_name") }}
                                        <br/><br/><br/>
                                    </p>
                                </div>
                                <a href="{{ route('training.create', [$locale, $category_id]) }}" class="btn btn-primary text-primary mb-3 w-100">
                                    <h2>{{ __("app.enter") }}</h2>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card disabled">
                            <div class="card-body p-4">
                                <h4 class="card-title text-center">{{ __('app.upload_a_procedure_to_go_to_review_validation_approval_process') }}</h4>
                                <div class="d-flex align-items-center gap-4 mb-4 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <br />
                                        <br />
                                    </div>
                                    <p class="mb-0 text-center">
                                        <iconify-icon icon="{{ $training_iconify_icon }}"></iconify-icon>
                                        {{ __("menus.$training_name") }}
                                        <br/><br/><br/>
                                    </p>
                                </div>
                                <div title="{{ __('app.feature_under_development') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                    <a href="{{ route('training.create.procedure', [$locale, $category_id, 1]) }}" class="disabled btn btn-primary text-primary mb-3 w-100">
                                        <h2>{{ __("app.enter") }}</h2>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>