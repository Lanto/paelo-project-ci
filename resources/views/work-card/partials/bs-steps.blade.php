<style>
    #bs-steps-tab {
        flex-wrap: nowrap;
        width: 100%;
    }

    #bs-steps-tab .nav-item {
        flex: 1 1 0;
        min-width: 0;
        text-align: center;
    }

    #bs-steps-tab .nav-link {
        /* font-size: 11px; */
        padding: 10px 4px;
        width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<ul class="nav nav-tabs flex-nowrap" id="bs-steps-tab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="bs-steps-start-tab" data-bs-toggle="tab" data-bs-target="#bs-steps-start-pane" type="button" role="tab" aria-controls="bs-steps-start-pane" aria-selected="true" title="{{ __('work_card.steps.start') }}">{{ __('work_card.steps.start') }}</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="bs-steps-inspection-tab" data-bs-toggle="tab" data-bs-target="#bs-steps-inspection-pane" type="button" role="tab" aria-controls="bs-steps-inspection-pane" aria-selected="false" title="{{ __('work_card.steps.inspection') }}" disabled>{{ __('work_card.steps.inspection') }}</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="bs-steps-planning-tab" data-bs-toggle="tab" data-bs-target="#bs-steps-planning-pane" type="button" role="tab" aria-controls="bs-steps-planning-pane" aria-selected="false" title="{{ __('work_card.steps.planning') }}" disabled>{{ __('work_card.steps.planning') }}</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="bs-steps-decision-tab" data-bs-toggle="tab" data-bs-target="#bs-steps-decision-pane" type="button" role="tab" aria-controls="bs-steps-decision-pane" aria-selected="false" title="{{ __('work_card.steps.decision') }}" disabled>{{ __('work_card.steps.decision') }}</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="bs-steps-execution-tab" data-bs-toggle="tab" data-bs-target="#bs-steps-execution-pane" type="button" role="tab" aria-controls="bs-steps-execution-pane" aria-selected="false" title="{{ __('work_card.steps.execution') }}" disabled>{{ __('work_card.steps.execution') }}</button>
    </li>
    <li class="nav-item" role="presentation">
    <button class="nav-link" id="bs-steps-finish-tab" data-bs-toggle="tab" data-bs-target="#bs-steps-finish-pane" type="button" role="tab" aria-controls="bs-steps-finish-pane" aria-selected="false" title="{{ __('work_card.steps.finish') }}" disabled>{{ __('work_card.steps.finish') }}</button>
    </li>
</ul>
  <div class="tab-content pb-5" id="bs-steps-content">
    <div class="tab-pane fade show active" id="bs-steps-start-pane" role="tabpanel" aria-labelledby="bs-steps-start-tab" tabindex="0">
        @include('work-card.partials.step-start', ['workCard' => $workCard ?? null])
    </div>
    <div class="tab-pane fade" id="bs-steps-inspection-pane" role="tabpanel" aria-labelledby="bs-steps-inspection-tab" tabindex="0">
        @include('work-card.partials.step-inspection', ['workCard' => $workCard ?? null])
    </div>
    <div class="tab-pane fade" id="bs-steps-planning-pane" role="tabpanel" aria-labelledby="bs-steps-planning-tab" tabindex="0">
        @include('work-card.partials.step-planning', ['workCard' => $workCard ?? null])
    </div>
    <div class="tab-pane fade" id="bs-steps-decision-pane" role="tabpanel" aria-labelledby="bs-steps-decision-tab" tabindex="0">
        @include('work-card.partials.step-decision', ['workCard' => $workCard ?? null])
    </div>
    <div class="tab-pane fade" id="bs-steps-execution-pane" role="tabpanel" aria-labelledby="bs-steps-execution-tab" tabindex="0">
        @include('work-card.partials.step-execution', ['workCard' => $workCard ?? null])
    </div>
    <div class="tab-pane fade" id="bs-steps-finish-pane" role="tabpanel" aria-labelledby="bs-steps-finish-tab" tabindex="0">
        @include('work-card.partials.step-finish', ['workCard' => $workCard ?? null])
    </div>
  </div>