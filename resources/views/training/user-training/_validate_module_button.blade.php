@php
    use App\Models\Role;
    use App\Services\BookletNotificationService;

    $requiresTrainerForModule = $isSupervisor
        && $allTasksCompletedByInstructor
        && BookletNotificationService::requiresTrainerSelectionForSupervisorModule($model, $moduleId);
    $trainers = $requiresTrainerForModule
        ? BookletNotificationService::getAttestorTrainerUsers(auth()->user()->company_id)
        : collect();
@endphp

@if($isInstructor && $allTasksCompletedByTrainee)
    <p>
        <a href="{{ route('track-record.validate-module', [$locale, $moduleId, $userTrainingId]) }}" class="btn btn-warning btn-sm" onclick="return confirm(@json(__('app.validate_all_tasks_in_this_module_confirmation')))">
            <iconify-icon icon="codicon:check" class="text-white"></iconify-icon> {{ __('app.validate_all_tasks_in_this_module') }}
        </a>
    </p>
@elseif($isSupervisor && $allTasksCompletedByInstructor)
    @if($requiresTrainerForModule)
        <p>
            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#validate-module-trainer-modal-{{ $moduleId }}">
                <iconify-icon icon="codicon:check" class="text-white"></iconify-icon> {{ __('app.validate_all_tasks_in_this_module') }}
            </button>
        </p>

        <div class="modal fade" id="validate-module-trainer-modal-{{ $moduleId }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('track-record.validate-module', [$locale, $moduleId, $userTrainingId]) }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">{{ __('app.validate_all_tasks_in_this_module') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('app.close') }}"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-3">{{ __('app.select_trainer_before_confirming_last_task') }}</p>
                            <label for="trainer_id_modal_{{ $moduleId }}" class="form-label fw-semibold">{{ __('app.trainer') }}</label>
                            <select name="trainer_id" id="trainer_id_modal_{{ $moduleId }}" class="form-control" required>
                                <option value="">{{ __('app.select') }} ...</option>
                                @foreach ($trainers as $trainer)
                                    <option value="{{ $trainer->id }}">
                                        {{ $trainer->fname }} {{ $trainer->lname }}
                                        @if ((int) ($trainer->attestor_role_id ?? 0) === Role::SUPER_TRAINER_ROLE_ID)
                                            ({{ __('users.super_Trainer') }})
                                        @else
                                            ({{ __('users.trainer') }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                            <button type="submit" class="btn btn-warning">{{ __('app.validate_all') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        <p>
            <a href="{{ route('track-record.validate-module', [$locale, $moduleId, $userTrainingId]) }}" class="btn btn-warning btn-sm" onclick="return confirm(@json(__('app.validate_all_tasks_in_this_module_confirmation')))">
                <iconify-icon icon="codicon:check" class="text-white"></iconify-icon> {{ __('app.validate_all_tasks_in_this_module') }}
            </a>
        </p>
    @endif
@endif
