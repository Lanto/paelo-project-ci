@extends('layouts.app-bo')
@section('title', __('menus.entrix'))
@section('content')
<style>
    .entrix-hero {
        min-height: clamp(360px, 62vh, 720px);
        position: relative;
        overflow: hidden;
    }
    .entrix-hero-bg {
        position: absolute;
        inset: 0;
        background-image: url('{{ asset('images/Image_tuile_entrix.png') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
    .entrix-hero-overlay {
        position: relative;
        z-index: 1;
        min-height: clamp(360px, 62vh, 720px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.12), rgba(0, 0, 0, 0.18));
    }
</style>
<div class="main-content container-fluid">
    <section class="section">
        <div class="d-md-flex align-items-center justify-content-between mb-7">
            <div class="mb-4 mb-md-0">
                <h4 class="fs-6 mb-0">{{ __('menus.entrix') }}</h4>
            </div>
            <div class="d-flex align-items-center justify-content-between gap-6">
                <a href="{{ route('admin.dashboard', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                    {{ __('app.home') }}
                </a>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10 col-xxl-9">
                <div class="entrix-hero rounded-3 border shadow-sm">
                    <div class="entrix-hero-bg" aria-hidden="true"></div>
                    <div class="entrix-hero-overlay">
                        <a href="http://www.entrixsecurity.com/" class="btn btn-primary btn-lg px-4 px-sm-5 py-3 shadow text-center text-wrap text-white"
                            style="max-width: min(100%, 36rem); line-height: 1.35;"
                            target="_blank" rel="noopener noreferrer">
                            {{ __('entrix.visit_site') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
