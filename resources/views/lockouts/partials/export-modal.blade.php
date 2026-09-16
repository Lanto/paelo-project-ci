@php
    $formId = $formId ?? 'modal-dialog-export-form';
    $modalId = $modalId ?? 'modal-dialog-export';
    $filterKeys = $filterKeys ?? [];
    $exportColumns = $exportColumns ?? [];
    $titleKey = $title ?? 'app.export';
    $formatCsvKey = $formatCsv ?? 'lockouts.export.format_csv';
    $formatXlsxKey = $formatXlsx ?? 'lockouts.export.format_xlsx';
@endphp

<form action="{{ $exportRoute }}" method="POST" id="{{ $formId }}">
    @csrf
    @foreach ($filterKeys as $filterKey)
        @if(request()->filled($filterKey))
            <input type="hidden" name="{{ $filterKey }}" value="{{ request($filterKey) }}">
        @endif
    @endforeach
    @if(request()->filled('sort_by'))
        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
    @endif
    @if(request()->filled('sort_dir'))
        <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
    @endif
    <div id="{{ $modalId }}" class="modal fade" tabindex="-1" aria-labelledby="{{ $modalId }}-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white" id="{{ $modalId }}-label">
                        {{ __($titleKey) }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('app.cancel') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="{{ $formId }}-format" class="form-label">{{ __('app.format') }}</label>
                                <select class="form-select" id="{{ $formId }}-format" name="format" required>
                                    <option value="csv">{{ __($formatCsvKey) }}</option>
                                    <option value="xlsx">{{ __($formatXlsxKey) }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="{{ $formId }}-select-all" checked>
                                <label class="form-check-label" for="{{ $formId }}-select-all">{{ __('app.select_all') }}</label>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        @foreach ($exportColumns as $key => $label)
                            <div class="col-12 col-md-4">
                                <div class="form-check mb-3">
                                    <input type="checkbox"
                                           class="form-check-input {{ $formId }}-column-select"
                                           id="{{ $formId }}-column-{{ $key }}"
                                           name="columns[]"
                                           value="{{ $key }}"
                                           checked>
                                    <label class="form-check-label" for="{{ $formId }}-column-{{ $key }}">{{ $label }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <iconify-icon icon="tabler:x"></iconify-icon>
                        <span class="d-none d-md-inline ms-2">{{ __('app.cancel') }}</span>
                    </button>
                    <button type="submit" class="btn btn-primary" id="{{ $formId }}-submit">
                        <iconify-icon icon="tabler:file-export"></iconify-icon>
                        <span class="d-none d-md-inline ms-2">{{ __('app.export') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
$(document).ready(function () {
    var formId = @json($formId);
    var $form = $('#' + formId);
    var $selectAll = $('#' + formId + '-select-all');
    var columnClass = '.' + formId + '-column-select';

    $selectAll.on('change', function () {
        $(columnClass).prop('checked', $(this).is(':checked'));
    });

    $(columnClass).on('change', function () {
        var allChecked = $(columnClass).length === $(columnClass + ':checked').length;
        $selectAll.prop('checked', allChecked);
    });

    $form.on('submit', function (e) {
        if ($(columnClass + ':checked').length === 0) {
            e.preventDefault();
            return false;
        }
    });
});
</script>
@endpush
