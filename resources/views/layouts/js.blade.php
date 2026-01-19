<script>
    $(document).ready(function() {
        // ajax-users-select2-multiple
        $(".ajax-users-select2-multiple").each(function() {
            let options = {
                placeholder: "{{ __('groups.search_placeholder') }}",
                minimumInputLength: 3,
                language: {
                    inputTooShort: function() {
                        return "{{ __('other.minimumInputLength') }}";
                    }
                },
                ajax: {
                    url: "{{ route('ajax.users.search', [$locale]) }}",
                    dataType: 'json',
                    delay: 300,
                    data: function(params) {
                        return {
                            search: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            }

            let dropdownParent = $(this).data('dropdown-parent');
            if (dropdownParent) {
                options.dropdownParent = $(dropdownParent);
            }

            $(this).select2(options);
        });

        // ajax-users-select2
        $(".ajax-users-select2").each(function() {
            let options = {
                minimumInputLength: 3,
                allowClear: true,
                placeholder: ' ',
                language: {
                    inputTooShort: function() {
                        return "{{ __('other.minimumInputLength') }}";
                    }
                },
                ajax: {
                    url: "{{ route('ajax.users.search', [$locale]) }}",
                    dataType: 'json',
                    delay: 300,
                    data: function(params) {
                        return {
                            search: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            }

            let dropdownParent = $(this).data('dropdown-parent');
            if (dropdownParent) {
                options.dropdownParent = $(dropdownParent);
            }

            $(this).select2(options);

            $(this).next('.select2-auto-height .select2-container').find('.select2-selection__rendered')
                .css({'padding': '0.625rem 1rem','height': '58px'});
        });
    });
</script>

<style>
    .select2-auto-height .select2-container--default .select2-selection--single .select2-selection__clear {
        margin-right: 15px;
        padding-top: 17px;
        color: gray;
    }

    .select2-container--default .select2-selection--single .select2-selection__clear {
        margin-right: 15px;
        padding-top: 14px;
        color: gray;
    }

    .no-label .select2-container--default .select2-selection--single .select2-selection__arrow b {
        margin-top: -9px;
    }

    .no-label .select2-container--default .select2-selection--single .select2-selection__clear {
        margin-right: 15px;
        padding-top: 7px;
        color: gray;
    }
</style>
