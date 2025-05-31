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
        $("#form-modal-dialog-archive-training").attr("action", url);
    }

    function open_dialig_unarchive(object, url)
    {
        var training_id = object.getAttribute("data-id");
        var training_name = object.getAttribute("data-name");
        $("#training-confirmation-unarchive-id").val(training_id);
        $("#training-confirmation-unarchive-name").html(training_name);
        $("#form-modal-dialog-unarchive-training").attr("action", url);
    }
</script>