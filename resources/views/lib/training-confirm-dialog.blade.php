<!-- Modal dialog disable -->
<form action="{{ route('training.disable', [$locale]) }}" method="POST" enctype="multipart/form-data" class="needs-validation" id="form-modal-dialog-disable-training" novalidate>
    <div id="modal-dialog-training-confirmation-disable" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-training-confirmation-disable-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                @csrf
                <input type="hidden" name="training_id" id="training-confirmation-disable-id" value="" />
                <div class="modal-header modal-colored-header bg-warning text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-training-confirmation-disable-label">
                        {{ __('message.confirmation') }} : <span id="training-confirmation-disable-name"></span>
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-start">
                        {!! __("message.confirmation_disabled_training") !!}
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="ti ti-check fs-4"></i>
                        {{ __('app.ok') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog enable -->
<form action="{{ route('training.enable', [$locale]) }}" method="POST" enctype="multipart/form-data" class="needs-validation" id="form-modal-dialog-enable-training" novalidate>
    <div id="modal-dialog-training-confirmation-enable" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-training-confirmation-enable-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                @csrf
                <input type="hidden" name="training_id" id="training-confirmation-enable-id" value="" />
                <div class="modal-header modal-colored-header bg-warning text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-training-confirmation-enable-label">
                        {{ __('message.confirmation') }} : <span id="training-confirmation-enable-name"></span>
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-start">
                        {!! __("message.confirmation_enable_training") !!}
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="ti ti-check fs-4"></i>
                        {{ __('app.ok') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog archive -->
<form action="{{ route('training.archive', [$locale]) }}" method="POST" enctype="multipart/form-data" class="needs-validation" id="form-modal-dialog-archive-training" novalidate>
    <div id="modal-dialog-training-confirmation-archive" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-training-confirmation-archive-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                @csrf
                <input type="hidden" name="training_id" id="training-confirmation-archive-id" value="" />
                <div class="modal-header modal-colored-header bg-warning text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-training-confirmation-archive-label">
                        {{ __('message.confirmation') }} : <span id="training-confirmation-archive-name"></span>
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-start">
                        {!! __("message.confirmation_archive_training") !!}
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="ti ti-check fs-4"></i>
                        {{ __('app.ok') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog unarchive -->
<form action="{{ route('training.unarchive', [$locale]) }}" method="POST" enctype="multipart/form-data" class="needs-validation" id="form-modal-dialog-unarchive-training" novalidate>
    <div id="modal-dialog-training-confirmation-unarchive" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-training-confirmation-unarchive-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                @csrf
                <input type="hidden" name="training_id" id="training-confirmation-unarchive-id" value="" />
                <div class="modal-header modal-colored-header bg-warning text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-training-confirmation-unarchive-label">
                        {{ __('message.confirmation') }} : <span id="training-confirmation-unarchive-name"></span>
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-start">
                        {!! __("message.confirmation_unarchive_training") !!}
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="ti ti-check fs-4"></i>
                        {{ __('app.ok') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog duplicate -->
<form action="{{ route('training.duplicate', [$locale]) }}" method="POST" enctype="multipart/form-data" class="needs-validation" id="form-modal-dialog-duplicate-training">
    <div id="modal-dialog-training-duplicate" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-training-duplicate-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                @csrf
                <input type="hidden" name="training_id" id="training-duplicate-id" value="" />
                <div class="modal-header modal-colored-header bg-success text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-training-duplicate-label">
                        {{ __('company.confirmation_duplication') }} : <span id="training-duplicate-name"></span>
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" id="training-name" value="" class="form-control" disabled>
                                <label for="training-name">{{ __('app.training_name') }}</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" id="source_company_id" value="" class="form-control" disabled>
                                <label for="source_company_id">{{ __('company.source_company') }}</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating">
                                <select class="form-select" id="destination_company_id" name="destination_company_id" aria-label="{{ __('company.destination_company') }}" required>
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($groups_companies ?? [] as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                    @endforeach
                                </select>
                                <label for="destination_company_id">{{ __('company.destination_company') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-copy fs-4"></i>
                        {{ __('app.duplicate') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Javascript -->
<script type="text/javascript">
    function open_dialig_disable(object)
    {
        var training_id = object.getAttribute("data-id");
        var training_name = object.getAttribute("data-name");
        $("#training-confirmation-disable-id").val(training_id);
        $("#training-confirmation-disable-name").html(training_name);
    }

    function open_dialig_enable(object)
    {
        var training_id = object.getAttribute("data-id");
        var training_name = object.getAttribute("data-name");
        $("#training-confirmation-enable-id").val(training_id);
        $("#training-confirmation-enable-name").html(training_name);
    }

    function open_dialig_archive(object, url)
    {
        var training_id = object.getAttribute("data-id");
        var training_name = object.getAttribute("data-name");
        $("#training-confirmation-archive-id").val(training_id);
        $("#training-confirmation-archive-name").html(training_name);
        if (url) {
            $("#form-modal-dialog-archive-training").attr("action", url);
        }
    }

    function open_dialig_unarchive(object, url)
    {
        var training_id = object.getAttribute("data-id");
        var training_name = object.getAttribute("data-name");
        $("#training-confirmation-unarchive-id").val(training_id);
        $("#training-confirmation-unarchive-name").html(training_name);
        if (url) {
            $("#form-modal-dialog-unarchive-training").attr("action", url);
        }
    }

    function open_dialig_duplicate(object, url)
    {
        var training_id = object.getAttribute("data-id");
        var training_name = object.getAttribute("data-name");
        var source_company = object.getAttribute("data-source-company");
        $("#training-duplicate-id").val(training_id);
        $("#training-duplicate-name").html(training_name);
        $("#training-name").val(training_name);
        $("#source_company_id").val(source_company);
        $("#form-modal-dialog-duplicate-training").attr("action", url);
    }
</script>