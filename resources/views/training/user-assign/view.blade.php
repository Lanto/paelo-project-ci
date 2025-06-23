@extends('layouts.app-bo')
@section('title', __("app.assign_training_by_users"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ $user->fname }} {{ $user->lname }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b> {{ __('users.id_matricule_num') }} : </b> {{ $user->uid }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('users.view', [$locale, $user->id]) }}" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __('app.go_to_user_folder') }}
                        </a>
                        <div class="btn-group">
                            <button class="btn btn-success dropdown-toggle" type="button" id="dropdown_select_solo_training" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('app.select_solo_training') }}
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdown_select_solo_training">
                                @foreach ($categories as $category)
                                <li>
                                    @if (in_array($category->id, array(7, 9)))
                                    <a href="{{ route('user-form.create', [$locale, $user->id, $category->id]) }}" class="dropdown-item">
                                        {{ __('menus.' . $category->code)}}
                                    </a>
                                    @elseif (in_array($category->id, array(8)))
                                    <a href="{{ route('user-report.create', [$locale, $user->id, $category->id]) }}" class="dropdown-item">
                                        {{ __('menus.' . $category->code)}}
                                    </a>
                                    @else
                                    <a href="{{ route('user-training.create', [$locale, $user->id, $category->id]) }}" class="dropdown-item">
                                        {{ __('menus.' . $category->code)}}
                                    </a>
                                    @endif
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <a href="{{ route('user-training.create-group', [$locale, $user->id, 1]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __('app.select_group_training') }}
                        </a>
                        <a href="{{ route('user-training.create-job-itinerary', [$locale, $user->id, 1]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __('app.select_job_itinerary') }}
                        </a>
                        <a href="{{ route('user-training.create-department', [$locale, $user->id, 1]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __('app.select_department') }}
                        </a>
                        <a href="{{ route('assign-users.list', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection