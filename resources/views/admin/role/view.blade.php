@extends('layouts.app-bo')

@section('title', __('admin.roles') . ' : ' . $role->name)

@section('content')
<div class="main-content container-fluid">
    <div class="page-title text-center fs-6 mb-1">
        <h3>{{ __('admin.role') }}</h3>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ $role->name }}
                        </h4>
                        <div class="mb-3 card-subtitle">
                            <b>{{ __('admin.users') }} : </b> {{ count($role->users) }} | 
                            <b>{{ __('admin.menus') }} : </b> {{ count($role->menus) }} | 
                            <b>{{ __('admin.routes') }} : </b> {{ count($role->routes) }} | 
                            <b>{{ __('admin.updates') }} : </b> {{ count($role->updates) }} | 
                            <b>{{ __('admin.permissions') }} : </b> {{ count($role->permissions) }}
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('admin-roles.index', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <ul class="nav nav-pills user-profile-tab" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation" onclick="set_active_tab('users')">
                    <button class="{{ $users_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-users-tab" data-bs-toggle="pill" data-bs-target="#pills-users" type="button" role="tab" aria-controls="pills-users" aria-selected="true">
                        <i class="ti ti-user-circle me-2 fs-6"></i>
                        <span class="d-none d-md-block">{{ __('admin.users') }} </span>
                    </button>
                </li>
                <li class="nav-item" role="presentation" onclick="set_active_tab('menus')">
                    <button class="{{ $menus_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-menus-tab" data-bs-toggle="pill" data-bs-target="#pills-menus" type="button" role="tab" aria-controls="pills-menus" aria-selected="false">
                        <i class="ti ti-article me-2 fs-6"></i>
                        <span class="d-none d-md-block">{{ __('admin.menus') }} </span>
                    </button>
                </li>
                <li class="nav-item" role="presentation" onclick="set_active_tab('routes')">
                    <button class="{{ $routes_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-routes-tab" data-bs-toggle="pill" data-bs-target="#pills-routes" type="button" role="tab" aria-controls="pills-routes" aria-selected="false">
                        <i class="ti ti-route me-2 fs-6"></i>
                        <span class="d-none d-md-block">{{ __('admin.routes') }} </span>
                    </button>
                </li>
                <li class="nav-item" role="presentation" onclick="set_active_tab('updates')">
                    <button class="{{ $updates_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-updates-tab" data-bs-toggle="pill" data-bs-target="#pills-updates" type="button" role="tab" aria-controls="pills-updates" aria-selected="false">
                        <i class="ti ti-refresh me-2 fs-6"></i>
                        <span class="d-none d-md-block">{{ __('admin.updates') }} </span>
                    </button>
                </li>
                <li class="nav-item" role="presentation" onclick="set_active_tab('permissions')">
                    <button class="{{ $permissions_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-permissions-tab" data-bs-toggle="pill" data-bs-target="#pills-permissions" type="button" role="tab" aria-controls="pills-permissions" aria-selected="false">
                        <i class="ti ti-lock me-2 fs-6"></i>
                        <span class="d-none d-md-block">{{ __('admin.permissions') }} </span>
                    </button>
                </li>
            </ul>
            <div class="card-body">
                <script>
                    const config = {
                        responsive: true,
                        scrollX: true,
                        lengthChange: false,
                        searching: true,
                        paging: false,
                        ordering: true,
                        info: false,
                        order: [
                            [0, 'asc']
                        ],
                        language: {
                            search: "",
                            searchPlaceholder: "{{ __('app.search') }}"
                        },
                        scrollY: '400px',
                        scrollCollapse: true,
                        paging: false
                    };
                    $(document).ready(function()
                    {
                        // $.noConflict();
                    });
                </script>
                <div class="tab-content" id="pills-tabContent">
                    @include('admin.role.users')

                    @include('admin.role.menus')

                    @include('admin.role.routes')

                    @include('admin.role.updates')

                    @include('admin.role.permissions')
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Javascript -->
<script>
    function set_active_tab(active_tab) {
        $.ajax({
            url: '{{ route("admin-roles.set-active-tab", [$locale]) }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                active_tab: active_tab
            },
            dataType: 'json',
            success: function(data) {}
        });
    }
</script>
@endsection