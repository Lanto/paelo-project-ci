@extends('layouts.app-bo')
@section('title', !isset($report_entry) ? __("app.create_report_entry") : (__('app.update_report_entry') . ' : ' . $report_entry->name))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <form action="{{ route('report-entry.store', $locale) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            @csrf
            <input type="hidden" name="id" value="{{ isset($report_entry) ? $report_entry->id : '' }}" />
            <input type="hidden" name="company_id" value="{{ $company->id }}" />
            <input type="hidden" name="report_id" value="{{ $report->id }}" />
            <div class="card">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                @if (isset($report_entry))
                                    {{ __("app.update_report_entry") }} : {{ $report_entry->name }}
                                @else
                                    {{ __("app.create_report_entry") }}
                                @endif
                            </h4>
                            <div class="mb-3 card-subtitle"><b>{{ __('app.report') }} : </b> {{ $report->name }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6">
                            <a href="{{ route('report.view', [$locale, $report->id]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-arrow-back-up fs-4"></i>
                                {{ __("app.back") }}
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('module') is-invalid @enderror" id="module" name="module" value="{{ old('module') ? : (isset($report_entry) ? $report_entry->module : '') }}" placeholder="{{ __('app.equipment') }}" />
                                <label for="module">{{ __('app.equipment') }}</label>
                                @error('module')<div class="alert alert-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('module_note') is-invalid @enderror" id="module_note" name="module_note" value="{{ old('module_note') ? : (isset($report_entry) ? $report_entry->module_note : '') }}" placeholder="{{ __('app.equipment_notes') }}" />
                                <label for="module_note">{{ __('app.equipment_notes') }}</label>
                                @error('module_note')<div class="alert alert-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('task') is-invalid @enderror" id="task" name="task" value="{{ old('task') ? : (isset($report_entry) ? $report_entry->task : '') }}" placeholder="{{ __('app.task') }}" required />
                                <label for="task">{{ __('app.task') }}</label>
                                @error('task')<div class="alert alert-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('reference') is-invalid @enderror" id="reference" name="reference" value="{{ old('reference') ? : (isset($report_entry) ? $report_entry->reference : '') }}" placeholder="{{ __('app.reference') }}" />
                                <label for="reference">{{ __('app.reference') }}</label>
                                @error('reference')<div class="alert alert-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="card-body border-top text-center">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.save') }}
                            </button>
                            <a href="{{ route('report.view', [$locale, $report->id]) }}" class="btn bg-danger-subtle text-danger ms-6">
                                <i class="ti ti-circle-x fs-4"></i>
                                {{ __('app.cancel') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>

<script type="text/javascript">
    $(function() {
        $("select#type").change(function() {
            change_type($(this).val());
        }).change();
    });

    function change_type(type) {
        var div_content = $("div.div_content");
        var div_type_text = $("div.div_type_text");
        var array_content_type = ["3", "5", "12", "13", "14", "15"];
        var array_content_type_text = ["5", "12", "13", "14", "15"];
        div_type_text.hide();
        if (array_content_type.includes(type)) {
            div_content.show();
        } else {
            div_content.hide();
        }
        if (array_content_type_text.includes(type)) {
            $("div.div_type_text_" + type).show();
        }
    }
</script>

@endsection