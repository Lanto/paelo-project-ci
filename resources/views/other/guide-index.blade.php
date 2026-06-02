@extends('layouts.app-bo')
@section('title', __('other.guides'))
@section('content')
<style> 
.logo-card {
    width: 150px;
    margin-top: -100px;
    background: #000000;
    padding-left: 5px;
    padding-right: 10px;
}
.guide-card-img-container {
    width: 100%;
    height: 200px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
}
.guide-card-img-container img.guide-card-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
</style>

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-0 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="solar:question-circle-linear"></iconify-icon>
                            {{ __("other.guides") }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($guides) }}</b> {{ __('app.items') }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        @if ($user->username == 'strainer1')
                        <a href="{{ route('guide.list', $locale) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-plus fs-4"></i>
                            {{ __("other.view_list_and_add_a_new_guide") }}
                        </a>
                        @endif
                        <a href="{{ route('admin.dashboard', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                <div class="mt-3 text-center">
                    <form action="{{ route('guide.index', $locale) }}" method="GET">
                        <div class="row">
                            <div class="col-md-4 text-end mt-2">
                                <b>{{ __('other.guide_name') }} : </b>
                            </div>
                            <div class="col-md-4 d-inline-block">
                                <input type="text" class="form-control" name="label" style="display: auto;" placeholder="{{ __('app.search') }}" value="{{ $label }}"/>
                            </div>
                            <div class="col-md-4 text-start">
                                <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                    <i class="ti ti-search fs-4"></i>
                                </button>
                                <a class="btn bg-danger-subtle text-danger" href="{{ route('guide.index', $locale) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                    <i class="ti ti-filter-off fs-4"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach ($guides as $guide) 
                <div class="col-lg-4 col-md-4 col-sm-6 card-hover">
                    <div class="card" style="cursor: pointer;">
                        <div class="card-header text-bg-primary">
                            <h5 class="mb-0 text-white">{{ $guide->label }}</h5>
                        </div>
                        <div class="guide-card-img-container">
                            @if ($guide->photoname)
                                @foreach(@unserialize($guide->photoname) ?: [] as $key => $val)
                                <img class="guide-card-img" src="{{ Storage::url($val) }}" alt="{{ $guide->label }}">
                                @endforeach
                            @else
                                <img class="guide-card-img" src="{{ url('/assets/images/backgrounds/active-bg.png') }}" alt="{{ $guide->label }}">
                            @endif
                            <img class="logo-card" src="{{ url('/assets/images/logos/dark-logo.svg') }}">
                        </div>
                        <div class="card-footer text-center" style="min-height: 53px;">
                            @if ($guide->url)
                                <a href="{{ $guide->url }}" class="btn btn-sm btn-warning mb-1">
                                    <!-- <i class="ti ti-browser fs-3"></i> -->
                                    {{ __('other.go_to_the_page') }}
                                </a>
                            @endif
                            @if ($guide->filename)
                                <a href="{{ route('guide.download', [$locale, $guide->id]) }}" class="btn btn-sm btn-success mb-1">
                                    <!-- <i class="ti ti-download fs-3"></i> -->
                                    {{ __('other.download') }}
                                </a>
                                <a href="{{ route('guide.media', [$locale, 'filename', $guide->id]) }}" class="btn btn-sm btn-info mb-1" target="_blank">
                                    <!-- <i class="ti ti-file fs-3"></i> -->
                                    {{ __('other.open_the_file') }}
                                </a>
                            @endif
                            @if ($guide->videoname)
                                <a href="{{ route('guide.media', [$locale, 'videoname', $guide->id]) }}" class="btn btn-sm btn-secondary mb-1" target="_blank">
                                    <!-- <i class="ti ti-video fs-3"></i> -->
                                    {{ __('other.open_the_video') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>

@endsection