@extends('layouts.app-bo')
@section('title', __('menus.preferences'))
@section('content')

<div class="main-content container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="d-md-flex align-items-center justify-content-between">
                <div class="mb-4 mb-md-0">
                    <h4 class="card-title">
                        {{ __('menus.preferences') }}
                    </h4>
                    <div class="mb-3 card-subtitle"><b> {{ __('users.company') }} : </b> {{ $company->name }}</div>
                </div>
                <div class="d-flex align-items-center justify-content-between gap-6">

                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <ul class="nav nav-pills user-profile-tab" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation" onclick="set_active_tab('user_field_management')">
                <button class="{{ $user_field_management_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-user-field-management-tab" data-bs-toggle="pill" data-bs-target="#pills-user-field-management" type="button" role="tab" aria-controls="pills-user-field-management" aria-selected="true">
                    <i class="ti ti-user-circle me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.user_field_management') }} </span>
                </button>
            </li>
            <li class="nav-item" role="presentation" onclick="set_active_tab('training_field_management')">
                <button class="{{ $training_field_management_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-training-field-management-tab" data-bs-toggle="pill" data-bs-target="#pills-training-field-management" type="button" role="tab" aria-controls="pills-training-field-management" aria-selected="false">
                    <i class="ti ti-article me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.training_field_management') }} </span>
                </button>
            </li>
            <li class="nav-item" role="presentation" onclick="set_active_tab('video_preferences')">
                <button class="{{ $video_preferences_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-video-preferences-tab" data-bs-toggle="pill" data-bs-target="#pills-video-preferences" type="button" role="tab" aria-controls="pills-video-preferences" aria-selected="false">
                    <i class="ti ti-video me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.video_preferences') }} </span>
                </button>
            </li>
            <li class="nav-item" role="presentation" onclick="set_active_tab('training_demand_preferences')">
                <button class="{{ $training_demand_preferences_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-training-demand-preferences-tab" data-bs-toggle="pill" data-bs-target="#pills-training-demand-preferences" type="button" role="tab" aria-controls="pills-training-demand-preferences" aria-selected="false">
                    <i class="ti ti-book-2 me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.training_demand_preferences') }} </span>
                </button>
            </li>
            <li class="nav-item" role="presentation" onclick="set_active_tab('preference_for_temporary_profiles')">
                <button class="{{ $preference_for_temporary_profiles_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-preference-temporary-profiles-tab" data-bs-toggle="pill" data-bs-target="#pills-preference-temporary-profiles" type="button" role="tab" aria-controls="pills-preference-temporary-profiles" aria-selected="false">
                    <i class="ti ti-user-exclamation me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.preference_for_temporary_profiles') }} </span>
                </button>
            </li>
            <li class="nav-item" role="presentation" onclick="set_active_tab('meeting_preferences')">
                <button class="{{ $meeting_preferences_tab_name }} nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-meeting-preferences-tab" data-bs-toggle="pill" data-bs-target="#pills-meeting-preferences" type="button" role="tab" aria-controls="pills-meeting-preferences" aria-selected="false">
                    <i class="ti ti-calendar me-2 fs-6"></i>
                    <span class="d-none d-md-block">{{ __('admin.meeting_tile_preferences') }} </span>
                </button>
            </li>
        </ul>
        <div class="card-body">
            <div class="tab-content" id="pills-tabContent">
                @include('admin.view.user-field-management')

                @include('admin.view.training-field-management')

                @include('admin.view.video-preferences')

                @include('admin.view.training-demand-preferences')

                @include('admin.view.preference-temporary-profiles')

                @include('admin.view.meeting-preferences')
            </div>
        </div>
    </div>
</div>

<script>
    function set_active_tab(active_tab) {
        $.ajax({
            url: '{{ route("admin-view.set-active-tab", [$locale]) }}',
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