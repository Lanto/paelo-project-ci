<style>
    #bs-steps-tab {
        flex-wrap: nowrap;
        width: 100%;
        border-bottom: 0;
    }

    #bs-steps-tab .nav-item {
        flex: 1 1 0;
        min-width: 0;
        text-align: center;
    }

    #bs-steps-tab .nav-link {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2px;
        width: 100%;
        padding: 10px 4px;
        border: 0;
        border-radius: 0;
        opacity: 0.55;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #bs-steps-tab .nav-link:hover,
    #bs-steps-tab .nav-link:focus,
    #bs-steps-tab .nav-link.active {
        opacity: 1;
    }

    #bs-steps-tab .nav-link.active::after {
        content: '';
        display: block;
        width: 40%;
        min-width: 16px;
        height: 3px;
        margin-top: 4px;
        background: currentColor;
        border-radius: 2px;
    }

    #bs-steps-start-tab,
    #bs-steps-start-tab:hover,
    #bs-steps-start-tab:focus,
    #bs-steps-start-tab.active {
        background-color: var(--bs-secondary);
        color: #fff;
    }

    #bs-steps-inspection-tab,
    #bs-steps-inspection-tab:hover,
    #bs-steps-inspection-tab:focus,
    #bs-steps-inspection-tab.active {
        background-color: var(--bs-danger);
        color: #fff;
    }

    #bs-steps-planning-tab,
    #bs-steps-planning-tab:hover,
    #bs-steps-planning-tab:focus,
    #bs-steps-planning-tab.active {
        background-color: var(--bs-primary);
        color: #fff;
    }

    #bs-steps-decision-tab,
    #bs-steps-decision-tab:hover,
    #bs-steps-decision-tab:focus,
    #bs-steps-decision-tab.active {
        background-color: var(--bs-success);
        color: #fff;
    }

    #bs-steps-execution-tab,
    #bs-steps-execution-tab:hover,
    #bs-steps-execution-tab:focus,
    #bs-steps-execution-tab.active {
        background-color: var(--bs-warning);
        color: var(--bs-dark);
    }

    #bs-steps-finish-tab,
    #bs-steps-finish-tab:hover,
    #bs-steps-finish-tab:focus,
    #bs-steps-finish-tab.active {
        background-color: var(--bs-info);
        color: #fff;
    }
</style>

@php
    $finishActive = request('step') === 'finish'
        || $errors->hasAny([
            'message_next_shift',
            'message_next_shift_detail',
            'workplace_safe',
            'workplace_safe_detail',
            'incident',
            'incident_detail',
            'notified_supervisor',
            'notified_supervisor_detail',
            'daily_report',
            'tablet_returned',
            'tablet_returned_detail',
            'lock_removed',
            'lock_removed_detail',
            'sst_comments',
            'met_supervisor',
        ]);
    $executionActive = ! $finishActive && (
        request('step') === 'execution'
        || $errors->hasAny(['execution_compliant', 'execution_methods_safe'])
    );
    $decisionActive = ! $finishActive && ! $executionActive && (
        request('step') === 'decision'
        || $errors->hasAny([
            'decision_understanding',
            'decision_safety',
            'decision_authorize',
            'decision_authorize_detail',
            'decision_conditions',
            'decision_actions',
            'decision_contact',
            'contact_radio_moment',
            'contact_radio_time_am',
            'contact_radio_time_pm',
            'contact_radio_by',
        ])
    );
    $planningActive = ! $finishActive && ! $executionActive && ! $decisionActive && (
        request('step') === 'planning'
        || $errors->hasAny(['exchanges', 'exchanges_comment', 'rule_id', 'plan_on_site'])
        || collect($errors->keys())->contains(
            fn ($key) => $key === 'lines' || str_starts_with((string) $key, 'lines.')
        )
    );
    $inspectionActive = ! $finishActive && ! $executionActive && ! $decisionActive && ! $planningActive && (
        request('step') === 'inspection'
        || $errors->hasAny(['task_observed', 'task_analyzed', 'safe_zone', 'safe_zone_comment'])
        || collect($errors->keys())->contains(
            fn ($key) => str_starts_with((string) $key, 'answers.') || str_starts_with((string) $key, 'places.')
        )
    );
    $startActive = ! $finishActive && ! $executionActive && ! $decisionActive && ! $planningActive && ! $inspectionActive;
@endphp

<ul class="nav nav-tabs flex-nowrap" id="bs-steps-tab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $startActive ? 'active' : '' }}" id="bs-steps-start-tab" data-bs-toggle="tab" data-bs-target="#bs-steps-start-pane" type="button" role="tab" aria-controls="bs-steps-start-pane" aria-selected="{{ $startActive ? 'true' : 'false' }}" aria-label="{{ __('work_card.steps.start') }}" title="{{ __('work_card.steps.start') }}">
            <iconify-icon icon="tabler:clipboard-text" class="fs-5"></iconify-icon>
            <span class="d-none d-md-inline">{{ __('work_card.steps.start') }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $inspectionActive ? 'active' : '' }}" id="bs-steps-inspection-tab" data-bs-toggle="tab" data-bs-target="#bs-steps-inspection-pane" type="button" role="tab" aria-controls="bs-steps-inspection-pane" aria-selected="{{ $inspectionActive ? 'true' : 'false' }}" aria-label="{{ __('work_card.steps.inspection') }}" title="{{ __('work_card.steps.inspection') }}">
            <iconify-icon icon="tabler:search" class="fs-5"></iconify-icon>
            <span class="d-none d-md-inline">{{ __('work_card.steps.inspection') }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $planningActive ? 'active' : '' }}" id="bs-steps-planning-tab" data-bs-toggle="tab" data-bs-target="#bs-steps-planning-pane" type="button" role="tab" aria-controls="bs-steps-planning-pane" aria-selected="{{ $planningActive ? 'true' : 'false' }}" aria-label="{{ __('work_card.steps.planning') }}" title="{{ __('work_card.steps.planning') }}">
            <iconify-icon icon="tabler:calendar" class="fs-5"></iconify-icon>
            <span class="d-none d-md-inline">{{ __('work_card.steps.planning') }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $decisionActive ? 'active' : '' }}" id="bs-steps-decision-tab" data-bs-toggle="tab" data-bs-target="#bs-steps-decision-pane" type="button" role="tab" aria-controls="bs-steps-decision-pane" aria-selected="{{ $decisionActive ? 'true' : 'false' }}" aria-label="{{ __('work_card.steps.decision') }}" title="{{ __('work_card.steps.decision') }}">
            <iconify-icon icon="tabler:circle-check" class="fs-5"></iconify-icon>
            <span class="d-none d-md-inline">{{ __('work_card.steps.decision') }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $executionActive ? 'active' : '' }}" id="bs-steps-execution-tab" data-bs-toggle="tab" data-bs-target="#bs-steps-execution-pane" type="button" role="tab" aria-controls="bs-steps-execution-pane" aria-selected="{{ $executionActive ? 'true' : 'false' }}" aria-label="{{ __('work_card.steps.execution') }}" title="{{ __('work_card.steps.execution') }}">
            <iconify-icon icon="tabler:settings" class="fs-5"></iconify-icon>
            <span class="d-none d-md-inline">{{ __('work_card.steps.execution') }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $finishActive ? 'active' : '' }}" id="bs-steps-finish-tab" data-bs-toggle="tab" data-bs-target="#bs-steps-finish-pane" type="button" role="tab" aria-controls="bs-steps-finish-pane" aria-selected="{{ $finishActive ? 'true' : 'false' }}" aria-label="{{ __('work_card.steps.finish') }}" title="{{ __('work_card.steps.finish') }}">
            <iconify-icon icon="tabler:flag" class="fs-5"></iconify-icon>
            <span class="d-none d-md-inline">{{ __('work_card.steps.finish') }}</span>
        </button>
    </li>
</ul>
<div class="tab-content p-3 p-md-4 pb-5" id="bs-steps-content">
    <div class="tab-pane fade {{ $startActive ? 'show active' : '' }}" id="bs-steps-start-pane" role="tabpanel" aria-labelledby="bs-steps-start-tab" tabindex="0">
        @include('work-card.partials.step-start', ['workCard' => $workCard ?? null])
    </div>
    <div class="tab-pane fade {{ $inspectionActive ? 'show active' : '' }}" id="bs-steps-inspection-pane" role="tabpanel" aria-labelledby="bs-steps-inspection-tab" tabindex="0">
        @include('work-card.partials.step-inspection', ['workCard' => $workCard ?? null])
    </div>
    <div class="tab-pane fade {{ $planningActive ? 'show active' : '' }}" id="bs-steps-planning-pane" role="tabpanel" aria-labelledby="bs-steps-planning-tab" tabindex="0">
        @include('work-card.partials.step-planning', ['workCard' => $workCard ?? null])
    </div>
    <div class="tab-pane fade {{ $decisionActive ? 'show active' : '' }}" id="bs-steps-decision-pane" role="tabpanel" aria-labelledby="bs-steps-decision-tab" tabindex="0">
        @include('work-card.partials.step-decision', ['workCard' => $workCard ?? null])
    </div>
    <div class="tab-pane fade {{ $executionActive ? 'show active' : '' }}" id="bs-steps-execution-pane" role="tabpanel" aria-labelledby="bs-steps-execution-tab" tabindex="0">
        @include('work-card.partials.step-execution', ['workCard' => $workCard ?? null])
    </div>
    <div class="tab-pane fade {{ $finishActive ? 'show active' : '' }}" id="bs-steps-finish-pane" role="tabpanel" aria-labelledby="bs-steps-finish-tab" tabindex="0">
        @include('work-card.partials.step-finish', ['workCard' => $workCard ?? null])
    </div>
</div>
