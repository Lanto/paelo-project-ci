
@extends('layouts.app-bo')
@section('title', 'Dashboard')
@section('content')
<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>{{ __('menus.competency_cards') }}</h3>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="message-body" data-simplebar>
                <a href="{{ route('competency.index', app()->getLocale()) }}" class="p-3 pe-0 border-bottom d-flex align-items-center dropdown-item gap-3">
                    <span class="flex-shrink-0 bg-danger-subtle rounded-circle round d-flex align-items-center justify-content-center fs-6 text-danger">
                        <iconify-icon icon="solar:widget-3-line-duotone"></iconify-icon>
                    </span>
                    <div class="w-75 d-inline-block ">
                        <div class="d-flex align-items-center justify-content-between">
                            <h6 class="mb-1 fw-semibold" href="">{{ __('users.list_of_all_competency') }}</h6>
                        </div>
                        <span class="d-block text-truncate text-truncate fs-11 text-body-color">Just see the my new admin!</span>
                    </div>
                </a>
                <a href="{{ route('competencyservice.list', app()->getLocale()) }}" class="p-3 pe-0 border-bottom d-flex align-items-center dropdown-item gap-3">
                    <span class="flex-shrink-0 bg-primary-subtle rounded-circle round d-flex align-items-center justify-content-center fs-6 text-primary">
                        <iconify-icon icon="solar:chat-line-linear" class="text-primary fs-5"></iconify-icon>
                    </span>
                    <div class="w-75 d-inline-block ">
                        <div class="d-flex align-items-center justify-content-between">
                            <h6 class="mb-1 fw-semibold">{{ __('users.list_of_all_approved_training_service') }}</h6>
                        </div>
                    </div>
                </a>
                <a href="{{ route('competencyuser.list', app()->getLocale()) }}" class="p-3 pe-0 border-bottom d-flex align-items-center dropdown-item gap-3">
                    <span class="flex-shrink-0 bg-secondary-subtle rounded-circle round d-flex align-items-center justify-content-center fs-6 text-secondary">
                        <iconify-icon icon="solar:settings-line-duotone"></iconify-icon>
                    </span>
                    <div class="w-75 d-inline-block ">
                        <div class="d-flex align-items-center justify-content-between">
                            <h6 class="mb-1 fw-semibold">{{ __('users.list_of_all_employee_and_competencies') }}</h6>
                        </div>
                    </div>
                </a>
                <a href="{{ route('admin.dashboard', app()->getLocale()) }}" class="p-3 pe-0 border-bottom d-flex align-items-center dropdown-item gap-3">
                    <span class="flex-shrink-0 bg-warning-subtle rounded-circle round d-flex align-items-center justify-content-center fs-6 text-warning">
                        <iconify-icon icon="solar:widget-4-line-duotone"></iconify-icon>
                    </span>
                    <div class="w-75 d-inline-block ">
                        <div class="d-flex align-items-center justify-content-between">
                            <h6 class="mb-1 fw-semibold">{{ __('app.back') }}</h6>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

</div>
@endsection