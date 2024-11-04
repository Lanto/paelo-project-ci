@extends('layouts.app-bo')
@section('title', __('app.training'))
@section('content')

    <style>
        .progress {
            height: 15px;
        }
        .progress-bar {
            font-size: 12px;
            line-height: 25px;
        }
    </style>

    <div class="main-content container-fluid">
        <section>
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs" id="categoryTabs" role="tablist">
                        @foreach($categories as $category)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link small"
                                        id="tab-{{ $category->id }}"
                                        data-bs-toggle="tab"
                                        data-bs-target="#content-{{ $category->id }}"
                                        type="button"
                                        role="tab"
                                        aria-controls="content-{{ $category->id }}"
                                        aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                    <small>{{ $category->new_name }}</small>
                                </button>
                            </li>

                        @endforeach

                    </ul>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="tab-content mt-3 col-10 mx-auto" id="categoryTabsContent">
                        @foreach($categories as $category)
                            @if($category->id == 3)
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                     id="content-{{ $category->id }}"
                                     role="tabpanel"
                                     aria-labelledby="tab-{{ $category->id }}">

                                    @if(empty($trainings))
                                        <h4>{{ __('Nothing assigned') }}</h4>
                                        <div class="mb-3">
                                            {{ __('Progress') }} (A): {{ round($progress_a, 2) }}%
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                     style="width: {{ $progress_a }}%"
                                                     aria-valuenow="{{ $progress_a }}"
                                                     aria-valuemin="0"
                                                     aria-valuemax="100">
                                                    {{ round($progress_a, 2) }}%
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            {{ __('Progress') }} (I): {{ round($progress_i, 2) }}%
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                     style="width: {{ $progress_i }}%"
                                                     aria-valuenow="{{ $progress_i }}"
                                                     aria-valuemin="0"
                                                     aria-valuemax="100">
                                                    {{ round($progress_i, 2) }}%
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            {{ __('Progress') }} (S): {{ round($progress_s, 2) }}%
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                     style="width: {{ $progress_s }}%"
                                                     aria-valuenow="{{ $progress_s }}"
                                                     aria-valuemin="0"
                                                     aria-valuemax="100">
                                                    {{ round($progress_s, 2) }}%
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="border-dark border-3">

                                    @else
                                        @foreach($trainings as $training)
                                            @php
                                                $progress=App\Models\UserTraining::calculateProgress($training->user_training_id);
                                            @endphp

                                            <h4>
                                                <a href="{{ route('user-training.manage-trainee', [$locale, $training->id]) }}">
                                                    {{ $training->name }}
                                                </a>
                                            </h4>

                                            <div class="mb-3">
                                                {{ __('Progress') }} (A): {{ round($progress['progress_a'], 2) }}%
                                                <div class="progress">
                                                    <div class="progress-bar bg-success" role="progressbar"
                                                         style="width: {{ $progress['progress_a'] }}%"
                                                         aria-valuenow="{{ $progress['progress_a'] }}"
                                                         aria-valuemin="0"
                                                         aria-valuemax="100">
                                                        {{ round($progress['progress_a'], 2) }}%
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                {{ __('Progress') }} (I): {{ round($progress['progress_i'], 2) }}%
                                                <div class="progress">
                                                    <div class="progress-bar bg-success" role="progressbar"
                                                         style="width: {{ $progress['progress_i'] }}%"
                                                         aria-valuenow="{{ $progress['progress_i'] }}"
                                                         aria-valuemin="0"
                                                         aria-valuemax="100">
                                                        {{ round($progress['progress_i'], 2) }}%
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                {{ __('Progress') }} (S): {{ round($progress['progress_s'], 2) }}%
                                                <div class="progress">
                                                    <div class="progress-bar bg-success" role="progressbar"
                                                         style="width: {{ $progress['progress_s'] }}%"
                                                         aria-valuenow="{{ $progress['progress_s'] }}"
                                                         aria-valuemin="0"
                                                         aria-valuemax="100">
                                                        {{ round($progress['progress_s'], 2) }}%
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="mb-2">
                                                <b>{{ __('Supervisors') }}:</b>
                                                @foreach($supervisors as $supervisor)
                                                    @if($supervisor->is_primary)
                                                        <u>{{ $supervisor->fname }} {{ $supervisor->lname }}</u>{{ !$loop->last ? ',' : '' }}
                                                    @else
                                                        {{ $supervisor->fname }} {{ $supervisor->lname }}{{ !$loop->last ? ',' : '' }}
                                                    @endif
                                                @endforeach
                                            </div>

                                            <div class="mb-3">
                                                <b>{{ __('Instructors') }}:</b>
                                                @foreach($instructors as $instructor)
                                                    @if($instructor->is_primary)
                                                        <u>{{ $instructor->fname }} {{ $instructor->lname }}</u>{{ !$loop->last ? ',' : '' }}
                                                    @else
                                                        {{ $instructor->fname }} {{ $instructor->lname }}{{ !$loop->last ? ',' : '' }}
                                                    @endif
                                                @endforeach
                                            </div>

                                            <hr class="border-dark border-1">
                                        @endforeach
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('lib.training-confirm-dialog')
@endsection
