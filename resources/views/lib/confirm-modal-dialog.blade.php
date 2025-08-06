
<!-- Confirm Modal -->
<div class="modal fade" id="confirmModalDialog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-warning text-white">
                <h4 class="modal-title">{{ __('message.confirmation') }}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="font-size:20px;" class="mt-0">
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x fs-4"></i>
                    {{ __('app.cancel') }}
                </button>
                <button id="confirmOkBtn" type="button" class="btn bg-success-subtle text-success">
                    <i class="ti ti-check fs-4"></i>
                    {{ __('app.ok') }}
                </button>
            </div>
        </div>
    </div>
</div>