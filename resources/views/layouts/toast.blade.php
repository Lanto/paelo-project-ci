
<script type="text/javascript">
    let timeOut = 3000;
    let timeOutStay = 30000;
    let Timeout = 500;
</script>

@if (session('success'))
<script type="text/javascript">
    $(document).ready(function() {
        setTimeout(function() {
            toastr.success(
                "{!! session('success') !!}",
                "{{ __('message.success') }}", {
                    showMethod: "fadeIn",
                    hideMethod: "fadeOut",
                    timeOut: timeOut,
                    closeButton: true
                }
            );}, Timeout);
    });
</script>
@endif

@if (session('success_stay'))
<script type="text/javascript">
    $(document).ready(function() {
        setTimeout(function() {
            toastr.success(
                "{!! session('success_stay') !!}",
                "{{ __('message.success') }}", {
                    showMethod: "fadeIn",
                    hideMethod: "fadeOut",
                    timeOut: timeOutStay,
                    closeButton: true,
                    escapeHtml: false
                }
            );}, Timeout);
    });
</script>
@endif

@if (session('info'))
<script type="text/javascript">
    $(document).ready(function() {
        setTimeout(function() {
            toastr.info(
                "{!! session('info') !!}",
                "{{ __('message.info') }}", {
                    showMethod: "fadeIn",
                    hideMethod: "fadeOut",
                    timeOut: timeOut,
                    closeButton: true
                }
            );}, Timeout);
    });
</script>
@endif

@if (session('info_stay'))
<script type="text/javascript">
    $(document).ready(function() {
        setTimeout(function() {
            toastr.info(
                "{!! session('info_stay') !!}",
                "{{ __('message.info') }}", {
                    showMethod: "fadeIn",
                    hideMethod: "fadeOut",
                    timeOut: timeOutStay,
                    closeButton: true
                }
            );}, Timeout);
    });
</script>
@endif

@if (session('warning'))
<script type="text/javascript">
    $(document).ready(function() {
        setTimeout(function() {
            toastr.warning(
                "{!! session('warning') !!}",
                "{{ __('message.warning') }}", {
                    showMethod: "fadeIn",
                    hideMethod: "fadeOut",
                    timeOut: timeOut,
                    closeButton: true
                }
            );}, Timeout);
    });
</script>
@endif

@if (session('warning_stay'))
<script type="text/javascript">
    $(document).ready(function() {
        setTimeout(function() {
            toastr.warning(
                "{!! session('warning_stay') !!}",
                "{{ __('message.warning') }}", {
                    showMethod: "fadeIn",
                    hideMethod: "fadeOut",
                    timeOut: timeOutStay,
                    closeButton: true
                }
            );}, Timeout);
    });
</script>
@endif

@if (session('warning_center'))
<div id="inactive-notif-popup" style="position:fixed; top:20px; left:50%; transform:translateX(-50%); z-index:100000; width:auto; max-width:92%;">
    <div class="alert alert-dismissible fade show text-center" role="alert"
         style="margin:0; background-color:#f8d7da; border:2px solid #dc3545; border-radius:10px; box-shadow:0 10px 35px rgba(0,0,0,0.35); padding:16px 48px 16px 24px;">
        <div class="d-flex justify-content-center align-items-center">
            <div class="flex-shrink-0">
                <i class="ti ti-alert-triangle" style="font-size:26px; color:#b02a37;"></i>
            </div>
            <div class="ms-3" style="color:#842029; font-size:15px; font-weight:600;">
                {!! session('warning_center') !!}
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

@if (session('error'))
<script type="text/javascript">
    $(document).ready(function() {
        setTimeout(function() {
            toastr.error(
                "{!! session('error') !!}",
                "{{ __('message.error') }}", {
                    showMethod: "fadeIn",
                    hideMethod: "fadeOut",
                    timeOut: timeOut,
                    closeButton: true
                }
            );}, Timeout);
    });
</script>
@endif

@if (session('error_stay'))
<script type="text/javascript">
    $(document).ready(function() {
        setTimeout(function() {
            toastr.error(
                "{!! session('error_stay') !!}",
                "{{ __('message.error') }}", {
                    showMethod: "fadeIn",
                    hideMethod: "fadeOut",
                    timeOut: timeOutStay,
                    closeButton: true
                }
            );}, Timeout);
    });
</script>
@endif
