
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
                    closeButton: true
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
