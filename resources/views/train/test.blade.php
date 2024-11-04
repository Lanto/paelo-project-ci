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
                    <div class="row">
                        <div class="col-9 text-center">
                            @php $progress = 34; @endphp
                            <h5>{{ __('Trainee progress') }}:</h5>
                            <div class="progress">
                                <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100" style="width: {{ $progress }}%;">
                                    {{ $progress }}%
                                </div>
                            </div>
                        </div>
                        <div class="col-3 text-center">
                        {{-- @php
                            $cur = $track_record->id;
                            $totalrecs = count($track_record->module->tasks);
                            $nextID = ($cur + 1) % $totalrecs;
                            $prevID = ($cur - 1) % $totalrecs;
                            if ($prevID < 0) {
                                $prevID = $totalrecs + $prevID;
                            }
                        @endphp --}}


                        <!-- Previous Button -->
                            <a id="prevtask" class="btn btn-primary mt-4">
                                <iconify-icon icon="ph:arrow-left-bold"></iconify-icon>
                            </a>

                            <!-- Next Button -->
                            <button type="submit" form="myForm" class="btn btn-primary mt-4"><iconify-icon icon="ph:arrow-right-bold"></iconify-icon></button>

                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h3>{{ __('Title') }}: {{ $track_record->title }}</h3>


                        <form id="myForm" method="POST" action="{{ route('track-record.test', [$locale, $track_record]) }}">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-6">
                                    <!-- Display task content based on data type -->
                                    @if ($track_record->data_type === 'image')
                                        <img src="{{ asset($track_record->task->data_path) }}" class="img-responsive" style="width:100%;">
                                    @elseif ($track_record->data_type === 'video')
                                        <video src="{{ asset($track_record->task->data_path) }}" controls style="width:100%;"></video>
                                    @elseif ($track_record->data_type === 'pdf')
                                        <iframe src="{{ asset($track_record->task->data_path) }}" width="100%" height="500px"></iframe>
                                    @endif
                                </div>
                                <div class="col-6">
                                    @if ($isTrainee)
                                        <div>
                                            <select name="trainee" id="trainee" class="form-control">
                                                <option value="">{{ __('Select ...') }}</option>
                                                <option value="1"><iconify-icon icon="ph:check-bold"></iconify-icon>{{ __('I read the task') }}</option>
                                                <option value="2"><iconify-icon icon="ph:spinner-bold"></iconify-icon> {{ __('I read the task and it is in progress') }}</option>
                                                <option value="3"><iconify-icon icon="ph:check-bold"></iconify-icon> {{ __('I understand and have mastered the task') }}</option>
                                            </select>
                                        </div>
                                    @endif
                                <!-- Instructor Checkbox -->
                                    @if ($isInstructor)
                                        <div class="mt-3">
                                            <input type="checkbox" name="instructor" value="1" {{ old('instructor') ? 'checked' : '' }}>
                                            <label>{{ __('The trainee can perform the task autonomously and safely') }}</label>
                                        </div>
                                    @endif

                                <!-- Supervisor Checkbox -->
                                    @if ($isSupervisor)
                                        <div class="mt-3">
                                            <input type="checkbox" name="supervisor" value="1" {{ old('supervisor') ? 'checked' : '' }}>
                                            <label>{{ __('The trainee has mastered the task') }}</label>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    @if ($isInstructor)
                                        <textarea name="comments2" rows="6" style="width: 100%;" class="form-control mt-3">{{ old('comments2') }}</textarea>
                                    @elseif ($isSupervisor)
                                        <textarea name="comments3" rows="6" style="width: 100%;" class="form-control mt-3">{{ old('comments3') }}</textarea>
                                    @else
                                        <textarea name="comments" rows="6" style="width: 100%;" class="form-control mt-3">{{ old('comments') }}</textarea>
                                    @endif
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
        </section>
    </div>

    @include('lib.training-confirm-dialog')
@endsection
