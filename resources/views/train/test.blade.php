@extends('layouts.app-bo')
@section('title', __('app.training'))
@section('content')

    <style>
        .progress {
            height: 15px;
            border-radius: 10px;
            background-color: #f0f0f0;
        }
        .progress-bar {
            font-size: 12px;
            line-height: 25px;
            border-radius: 10px;
        }
        .role-card {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .role-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .role-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e0e0e0;
        }
        .role-label {
            font-size: 14px;
            color: #666;
            margin-left: 10px;
        }
        .form-control {
            border-radius: 8px;
        }
        .form-control:disabled {
            background-color: #f8f9fa;
        }
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            padding: 8px 0;
        }
        .checkbox-wrapper input[type="checkbox"] {
            margin-right: 10px;
        }
        .task-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }
        .comments-section {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
    </style>

    <div class="main-content container-fluid">
        <section>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9 text-center">
                            @php
                                $totalTasks = App\Models\TrackRecord::where('user_training_id', $track_record->user_training_id)->count();
                                $fromRoute = request()->input('from', 'user-training.trainee');

                                if ($fromRoute === 'user-training.manage-trainee') {
                                    $completedTasks = App\Models\TrackRecord::where('user_training_id', $track_record->user_training_id)
                                        ->where('instructor', 1)
                                        ->count();
                                } elseif ($isInstructor) {
                                    $completedTasks = App\Models\TrackRecord::where('user_training_id', $track_record->user_training_id)
                                        ->where('instructor', 1)
                                        ->count();
                                } elseif ($isSupervisor) {
                                    $completedTasks = App\Models\TrackRecord::where('user_training_id', $track_record->user_training_id)
                                        ->where('supervisor', 1)
                                        ->count();
                                } else {
                                    $completedTasks = App\Models\TrackRecord::where('user_training_id', $track_record->user_training_id)
                                        ->where('trainee', 3)
                                        ->count();
                                }

                                $progressPercentage = ($totalTasks > 0) ? round(($completedTasks / $totalTasks) * 100) : 0;
                            @endphp

                            <div class="progress mb-3">
                                <div class="progress-bar bg-primary" role="progressbar" 
                                    style="width: {{ $progressPercentage }}%"
                                    aria-valuenow="{{ $progressPercentage }}" 
                                    aria-valuemin="0" 
                                    aria-valuemax="100">
                                    {{ $progressPercentage }}%
                                </div>
                            </div>
                        </div>
                        <div class="col-3 text-center mb-3">
                            @if ($prevTask)
                                <a id="prevtask" href="{{ route('track-record.test', [$locale, $prevTask, 'from' => request()->input('from', 'user-training.trainee')]) }}" class="btn btn-primary me-2">
                                    <iconify-icon icon="ph:arrow-left-bold"></iconify-icon>
                                </a>
                            @else
                                <a id="prevtask" class="btn btn-primary me-2 disabled" style="pointer-events: none; opacity: 0.5;">
                                    <iconify-icon icon="ph:arrow-left-bold"></iconify-icon>
                                </a>
                            @endif
                            <button type="submit" form="myForm" class="btn btn-primary">
                                <iconify-icon icon="ph:arrow-right-bold"></iconify-icon>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <h3 class="task-title">{{ __('app.title') }}: {{ $track_record->task->title }}</h3>
                        </div>
                        <div class="col-3">
                            <a href="{{ route($returnRoute, $returnParams) }}" class="btn btn-danger float-start">
                                <iconify-icon icon="ph:x-bold"></iconify-icon> {{ __('app.stop') }}
                            </a>
                        </div>
                    </div>

                    <form id="myForm" method="POST" action="{{ route('track-record.test', [$locale, $track_record, 'from' => request()->input('from', 'user-training.trainee')]) }}">
                        @csrf
                        <input type="hidden" name="from" value="{{ request()->input('from', 'user-training.trainee') }}">
                        <div class="row mt-4">
                            <div class="col-7">
                                @php 
                                    use App\Helper\FileHelper;
                                    
                                    $path = $track_record->task->data_type =='url' ? [$track_record->task->data_path] : unserialize($track_record->task->data_path);                                         
                                    $src = reset($path);
                                    $src = Storage::url($src);
                                    
                                    // Détecter le type réel du fichier au lieu d'utiliser data_type
                                    $realFileType = FileHelper::detectFileType($src);
                                    // Utiliser le type détecté si disponible, sinon utiliser data_type
                                    $displayType = $realFileType ?: $track_record->data_type;
                                @endphp
                                
                                @if ($displayType === 'image')
                                    <img src="{{ $src }}" class="img-responsive rounded" style="width:100%;">
                                @elseif ($displayType === 'video')
                                    <video src="{{ $src }}" id="task-video" {{ ((int)$company->task_video_restrict_fstforward === 1 || (int)$track_record->user_training->training->task_video_restrict_fstforward === 1) && $track_record->user_training->training->category_id == 1 ? '' : 'controls' }} autoplay="" controlslist="nodownload" disablePictureInPicture oncontextmenu="return false;" class="rounded" style="width:100%;"></video>
                                @elseif ($displayType === 'pdf' || $track_record->data_type === 'pdf')
                                    <iframe src="{{ $src }}" width="100%" height="500px" class="rounded"></iframe>
                                @elseif ($track_record->data_type === 'media')
                                    {{-- Cas media : afficher toutes les images --}}
                                    @php
                                        $mediaPaths = [];
                                        $unserialized = unserialize($track_record->task->data_path);
                                        if (is_array($unserialized)) {
                                            foreach ($unserialized as $key => $val) {
                                                $keyFormatted = $key;
                                                if (strpos($keyFormatted, 'page-') === 0) {
                                                    $keyFormatted = str_replace('page-', '', $keyFormatted);
                                                }
                                                if (strlen($keyFormatted) == 5) {
                                                    $keyFormatted = str_pad($keyFormatted, 6, '0', STR_PAD_LEFT);
                                                }
                                                $mediaPaths[$keyFormatted] = Storage::url($val);
                                            }
                                            ksort($mediaPaths);
                                        }
                                    @endphp
                                    @if (!empty($mediaPaths))
                                        <div class="image-container">
                                            @foreach ($mediaPaths as $mediaKey => $mediaVal)
                                            <div class="mb-3">
                                                <img src="{{ $mediaVal }}" class="img-responsive rounded" style="width:100%;height:auto;" alt="{{ $track_record->task->title ?? '' }}">
                                            </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <img src="{{ $src }}" class="img-responsive rounded" style="width:100%;">
                                    @endif
                                @endif
                            </div>
                            <div class="col-5">
                                <div class="role-card">
                                    @if($isTrainee)
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('assets/images/booklet/apprenti.jpg') }}" class="role-icon me-2">
                                            <select name="trainee" id="trainee" class="form-control">
                                                <option value="">{{ __('app.select') }}</option>
                                                <option value="1" {{ old('trainee', $track_record->trainee) == 1 ? 'selected' : '' }}><iconify-icon icon="ph:check-bold"></iconify-icon>{{ __('app.i_read_the_task') }}</option>
                                                <option value="2" {{ old('trainee', $track_record->trainee) == 2 ? 'selected' : '' }}><iconify-icon icon="ph:spinner-bold"></iconify-icon> {{ __('app.i_read_the_task_and_it_is_in_progress') }}</option>
                                                <option value="3" {{ old('trainee', $track_record->trainee) == 3 ? 'selected' : '' }}><iconify-icon icon="ph:check-bold"></iconify-icon> {{ __('app.i_understand_and_have_mastered_the_task') }}</option>
                                            </select>
                                        </div>
                                    @elseif($isInstructor)
                                        <!-- Apprentice Response for Instructor -->
                                        <div class="d-flex align-items-center mb-3">
                                            <img src="{{ asset('assets/images/booklet/apprenti.jpg') }}" class="role-icon me-2">
                                            <select class="form-control" disabled>
                                                <option value="">{{ __('app.select') }}</option>
                                                <option value="1" {{ $track_record->trainee == 1 ? 'selected' : '' }}><iconify-icon icon="ph:check-bold"></iconify-icon>{{ __('app.i_read_the_task') }}</option>
                                                <option value="2" {{ $track_record->trainee == 2 ? 'selected' : '' }}><iconify-icon icon="ph:spinner-bold"></iconify-icon> {{ __('app.i_read_the_task_and_it_is_in_progress') }}</option>
                                                <option value="3" {{ $track_record->trainee == 3 ? 'selected' : '' }}><iconify-icon icon="ph:check-bold"></iconify-icon> {{ __('app.i_understand_and_have_mastered_the_task') }}</option>
                                            </select>
                                        </div>
                                    @else
                                        <!-- Apprentice Response -->
                                        <div class="d-flex align-items-center mb-3">
                                            <img src="{{ asset('assets/images/booklet/apprenti.jpg') }}" class="role-icon me-2">
                                            <select class="form-control" disabled>
                                                <option value="">{{ __('app.select') }}</option>
                                                <option value="1" {{ $track_record->trainee == 1 ? 'selected' : '' }}><iconify-icon icon="ph:check-bold"></iconify-icon>{{ __('app.i_read_the_task') }}</option>
                                                <option value="2" {{ $track_record->trainee == 2 ? 'selected' : '' }}><iconify-icon icon="ph:spinner-bold"></iconify-icon> {{ __('app.i_read_the_task_and_it_is_in_progress') }}</option>
                                                <option value="3" {{ $track_record->trainee == 3 ? 'selected' : '' }}><iconify-icon icon="ph:check-bold"></iconify-icon> {{ __('app.i_understand_and_have_mastered_the_task') }}</option>
                                            </select>
                                        </div>

                                        <!-- Instructor Response -->
                                        <div class="d-flex align-items-center mb-3">
                                            <img src="{{ asset('assets/images/booklet/instructor.jpg') }}" class="role-icon me-2">
                                            <div class="checkbox-wrapper">
                                                <input type="checkbox" disabled {{ $track_record->instructor == 1 ? 'checked' : '' }}>
                                                <label class="role-label">{{ __('app.the_trainee_can_perform_the_task_autonomously_and_safely') }}</label>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Instructor Checkbox -->
                                    @if ($isInstructor)
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('assets/images/booklet/instructor.jpg') }}" class="role-icon me-2">
                                            <div class="checkbox-wrapper">
                                                <input type="checkbox" name="instructor" value="1" {{ old('instructor', $track_record->instructor) == 1 ? 'checked' : '' }} {{($isInstructor && $track_record->trainee == 3) ? '' : 'disabled' }}>
                                                <label class="role-label">{{ __('app.the_trainee_can_perform_the_task_autonomously_and_safely') }}</label>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Supervisor Checkbox -->
                                    @if ($isSupervisor)
                                        @php
                                            $canSupervisorCheck = $track_record->instructor == 1;
                                            if (!empty($requiresTrainerSelection) && empty(old('trainer_id', $track_record->user_training->booklet_attestor_trainer_id ?? ''))) {
                                                $canSupervisorCheck = false;
                                            }
                                        @endphp
                                        @if (!empty($requiresTrainerSelection))
                                            <div class="mb-3">
                                                <label for="supervisor_trainer_id" class="form-label fw-semibold">{{ __('app.trainer') }}</label>
                                                <select name="trainer_id" id="supervisor_trainer_id" class="form-control" required>
                                                    <option value="">{{ __('app.select') }} ...</option>
                                                    @foreach ($trainers as $trainer)
                                                        <option value="{{ $trainer->id }}" {{ (string) $selectedTrainerId === (string) $trainer->id ? 'selected' : '' }}>
                                                            {{ $trainer->fname }} {{ $trainer->lname }}
                                                            @if ((int) ($trainer->attestor_role_id ?? 0) === \App\Models\Role::SUPER_TRAINER_ROLE_ID)
                                                                ({{ __('users.super_Trainer') }})
                                                            @else
                                                                ({{ __('users.trainer') }})
                                                            @endif
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <small class="text-muted d-block mb-3">{{ __('app.select_trainer_before_confirming_last_task') }}</small>
                                        @endif
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('assets/images/booklet/supervisor.jpg') }}" class="role-icon me-2">
                                            <div class="checkbox-wrapper">
                                                <input type="checkbox"
                                                    id="supervisor_confirm_checkbox"
                                                    name="supervisor"
                                                    value="1"
                                                    data-instructor-ready="{{ $track_record->instructor == 1 ? '1' : '0' }}"
                                                    data-requires-trainer="{{ !empty($requiresTrainerSelection) ? '1' : '0' }}"
                                                    {{ old('supervisor', $track_record->supervisor) == 1 ? 'checked' : '' }}
                                                    {{ $canSupervisorCheck ? '' : 'disabled' }}>
                                                <label class="role-label">{{ __('app.the_trainee_has_mastered_the_task') }}</label>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="comments-section">
                            <label class="form-label fw-bold">{{ __('app.comments') }}</label>
                            @if ($isInstructor)
                                <textarea name="comments2" rows="6" class="form-control mt-2">{{ old('comments2', $track_record->comments2) }}</textarea>
                            @elseif ($isSupervisor)
                                <textarea name="comments3" rows="6" class="form-control mt-2">{{ old('comments3', $track_record->comments3) }}</textarea>
                            @else
                                <textarea name="comments" rows="6" class="form-control mt-2">{{ old('comments', $track_record->comments) }}</textarea>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    @include('lib.training-confirm-dialog')
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const trainerSelect = document.getElementById('supervisor_trainer_id');
    const supervisorCheckbox = document.getElementById('supervisor_confirm_checkbox');

    if (!trainerSelect || !supervisorCheckbox) {
        return;
    }

    function updateSupervisorCheckbox() {
        const instructorReady = supervisorCheckbox.dataset.instructorReady === '1';
        const hasTrainer = trainerSelect.value !== '';

        if (instructorReady && hasTrainer) {
            supervisorCheckbox.disabled = false;
        } else {
            supervisorCheckbox.disabled = true;
            supervisorCheckbox.checked = false;
        }
    }

    trainerSelect.addEventListener('change', updateSupervisorCheckbox);
    updateSupervisorCheckbox();

    const form = document.getElementById('myForm');
    if (form) {
        form.addEventListener('submit', function (event) {
            if (supervisorCheckbox.dataset.requiresTrainer !== '1') {
                return;
            }

            if (supervisorCheckbox.checked && trainerSelect.value === '') {
                event.preventDefault();
                alert(@json(__('app.trainer_required_before_confirming_last_task')));
            }
        });
    }
});
</script>
@endsection
