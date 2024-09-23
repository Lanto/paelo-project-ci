@extends('layouts.app-bo')
@section('title', __('permission.permission'))
@section('content')

<div class="main-content container-fluid">
    <div class="page-title text-center">
        <h3><b> {{ __('permission.permission') }} </b></h3>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div>
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link d-flex active" data-bs-toggle="tab" href="#role" role="tab">
                                <span>
                                    <i class="ti ti-home-2 fs-4"></i>
                                </span>
                                <span class="d-none d-md-block ms-2">{{ __('permission.role') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link d-flex" data-bs-toggle="tab" href="#menu" role="tab">
                                <span>
                                    <i class="ti ti-user fs-4"></i>
                                </span>
                                <span class="d-none d-md-block ms-2">{{ __('permission.menu') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link d-flex" data-bs-toggle="tab" href="#route" role="tab">
                                <span>
                                    <i class="ti ti-user fs-4"></i>
                                </span>
                                <span class="d-none d-md-block ms-2">{{ __('permission.route') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link d-flex" data-bs-toggle="tab" href="#update" role="tab">
                                <span>
                                    <i class="ti ti-user fs-4"></i>
                                </span>
                                <span class="d-none d-md-block ms-2">{{ __('permission.update') }}</span>
                            </a>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane p-3 active" id="role" role="tabpanel">
                            @include('permission.role')
                        </div>
                        <div class="tab-pane p-3" id="menu" role="tabpanel">
                            @include('permission.menu')
                        </div>
                        <div class="tab-pane p-3" id="route" role="tabpanel">
                            @include('permission.route')
                        </div>
                        <div class="tab-pane p-3" id="update" role="tabpanel">
                            @include('permission.update')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection