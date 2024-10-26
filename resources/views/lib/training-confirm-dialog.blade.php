<!-- Modal dialog -->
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

<!-- Modal dialog -->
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
</script>