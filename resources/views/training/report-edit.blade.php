@extends('layouts.app-bo')
@section('title', !isset($report) ? __("app.create_report") : (__('app.update_report') . ' : ' . $report->name))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <form action="{{ route('report.store', $locale) }}" method="POST" enctype="multipart/report-data" class="needs-validation" novalidate>
            @csrf
            <input type="hidden" name="id" value="{{ isset($report) ? $report->id : '' }}" />
            <input type="hidden" name="company_id" value="{{ $company->id }}" />
            <div class="card">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                @if (isset($report))
                                {{ __("app.update_report") }} : {{ $report->name }}
                                @else
                                {{ __("app.create_report") }}
                                @endif
                            </h4>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6">
                            <a href="{{ route('training.index', [$locale]) . '#' . $category->code }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-arrow-back-up fs-4"></i>
                                {{ __("app.back") }}
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-4 mt-4">
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') ? : (isset($report) ? $report->name : '') }}" placeholder="{{ __('app.name') }}" required />
                                <label for="name">{{ __('app.name') }}</label>
                                @error('name')<div class="alert alert-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="card-body border-top text-center">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.save') }}
                            </button>
                            <a href="{{ route('training.index', [$locale]) . '#' . $category->code }}" class="btn bg-danger-subtle text-danger ms-6">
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
        
    });
</script>

@endsection