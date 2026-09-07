<h2 class="h5 my-3 pb-2 border-bottom border-3 border-danger">{{ __('work_card.inspection.title') }}</h2>

<div class="row g-3">
    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label for="input-task-analyzed" class="form-label">{{ __('work_card.inspection.task_analyzed') }}</label>
            <input type="text" class="form-control" id="input-task-analyzed" name="task_analyzed" placeholder="{{ __('work_card.inspection.task_analyzed_placeholder') }}">
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label for="input-task-observed" class="form-label">{{ __('work_card.inspection.task_observed') }}</label>
            <input type="text" class="form-control" id="input-task-observed" name="task_observed" placeholder="{{ __('work_card.inspection.task_observed_placeholder') }}">
        </div>
    </div>
</div>

<div class="table-responsive mb-4">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ __('work_card.inspection.risk_analysis') }}</th>
                <th scope="col" colspan="2" class="table-danger text-center">{{ __('work_card.worker') }}</th>
                <th scope="col" colspan="2" class="table-primary text-center">{{ __('work_card.supervisor') }}</th>
            </tr>
            <tr>
                <th></th>
                <th></th>
                <th class="table-danger text-center">{{ __('app.yes') }}</th>
                <th class="table-danger text-center">{{ __('app.no') }}</th>
                <th class="table-primary text-center">{{ __('app.yes') }}</th>
                <th class="table-primary text-center">{{ __('app.no') }}</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="6" class="text-center text-muted py-4">{{ __('work_card.inspection.empty_questions') }}</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 class="h5 my-3 pb-2 border-bottom border-3 border-danger">{{ __('work_card.inspection.places_title') }}</h2>

<div class="table-responsive mb-4">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ __('work_card.inspection.place') }}</th>
                <th scope="col">{{ __('work_card.inspection.time') }}</th>
                <th scope="col">{{ __('work_card.inspection.initials') }}</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="4" class="text-center text-muted py-4">{{ __('work_card.inspection.empty_places') }}</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 class="h5 my-3 pb-2 border-bottom border-3 border-danger">{{ __('work_card.inspection.methods_title') }}</h2>

@include('work-card.partials.yn-row', [
    'question' => __('work_card.inspection.methods_safe'),
    'name' => 'methods_safe',
    'id' => 'methods-safe',
])
