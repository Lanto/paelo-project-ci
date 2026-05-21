<div class="modal fade" id="profileMisconfigurationModal" tabindex="-1" aria-labelledby="profileMisconfigurationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-warning text-white">
                <h6 class="modal-title text-white" id="profileMisconfigurationModalLabel">{{ __('users.profile_misconfiguration_title') }}</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('app.close') }}"></button>
            </div>
            <div class="modal-body" style="font-size:15px; text-align: center;">
                {{ __('users.profile_misconfiguration_employer_message') }}
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('profileMisconfigurationModal');
    if (!modalEl) {
        return;
    }

    var profileMisconfigurationModal = new bootstrap.Modal(modalEl);

    window.showProfileMisconfigurationModal = function () {
        profileMisconfigurationModal.show();
    };

    @if (session('show_profile_misconfiguration_modal'))
        profileMisconfigurationModal.show();
    @endif
});
</script>
