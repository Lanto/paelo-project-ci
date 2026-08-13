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

<!-- Loading Modal -->
<div class="modal fade" id="loadingModalDialog" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" style="opacity: 0.7;">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <div style="display: flex; justify-content: center; align-items: center;">
                <div class="spinner-border text-primary" style="width: 5rem; height: 5rem;border-width: 0.5em;" role="status" aria-hidden="true">

                </div>
            </div>
            <div class="mt-4">
                <strong>
                    {{ __ ('message.message_processing') }}
                </strong>
            </div>
        </div>
    </div>
</div>

<!-- Modal info -->
<div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-success text-white">
                <h5 class="modal-title text-white" id="infoModalLabel">{{ __('message.info') }}</h5>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="infoModalMessage" style="font-size:20px;">
                {{ __('message.successfully_registered') }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('app.close') }}</button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal JavaScript -->
<script>
    $(function() {
        const form = document.querySelector('form');
        const loadingModal = document.getElementById('loadingModalDialog')
        const loadingModalDialog = new bootstrap.Modal(loadingModal);
        
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                form.reportValidity();
                e.preventDefault();
                return;
            }

            if (form.onsubmit) {
                return;
            }

            // Ne pas afficher le loading si le formulaire s'ouvre dans un nouvel onglet
            if (form.target === '_blank') {
                return;
            }

            let action = form.action;
            let list = ['export'];
            if (list.every(text => !action.includes(text))) {
                loadingModalDialog.show();
            }
        });

        loadingModal.addEventListener('show.bs.modal', function() {
            document.querySelectorAll('.modal.show').forEach(function(modal) {
                if (modal.id !== "loadingModalDialog") {
                    bootstrap.Modal.getInstance(modal).hide();
                }
            });
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            let backdrop = document.createElement('div');
            backdrop.className = "modal-backdrop fade show";
            document.body.appendChild(backdrop);
        });
    });
</script>