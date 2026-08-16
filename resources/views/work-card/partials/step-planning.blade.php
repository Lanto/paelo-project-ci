<h2 class="h5 my-3 pb-2 border-bottom border-3 border-primary">{{ __('work_card.planning.title') }}</h2>

<div class="mb-3">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-2">
        <label for="input-exchanges" class="form-label mb-0">{{ __('work_card.planning.exchanges') }}</label>
        @include('work-card.partials.yn-choice', [
            'name' => 'exchanges_supervisor',
            'id' => 'exchanges-supervisor',
            'aria' => __('work_card.planning.exchanges'),
        ])
    </div>
    <textarea class="form-control" id="input-exchanges" name="exchanges" rows="2" placeholder="{{ __('work_card.planning.exchanges_placeholder') }}"></textarea>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-6">
        <label for="input-gold-rule" class="form-label">{{ __('work_card.planning.gold_rule') }}</label>
        <select class="form-select" id="input-gold-rule" name="gold_rule">
            <option value="" selected disabled>{{ __('work_card.planning.choose_gold_rule') }}</option>
        </select>
    </div>
    <div class="col-12 col-md-6">
        <label class="form-label d-block">{{ __('work_card.planning.plan_on_site') }}</label>
        @include('work-card.partials.yn-choice', [
            'name' => 'plan_on_site',
            'id' => 'plan-on-site',
            'aria' => __('work_card.planning.plan_on_site'),
            'withNa' => true,
        ])
    </div>
</div>

<p class="text-muted small mb-2">{{ __('work_card.planning.legend') }}</p>

<div class="table-responsive mb-4">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th scope="col">{{ __('work_card.planning.task_number') }}</th>
                <th scope="col">{{ __('work_card.planning.risk_number') }}</th>
                <th scope="col" class="table-danger">{{ __('work_card.risks.title') }}</th>
                <th scope="col" class="table-success">{{ __('work_card.control-ways.title') }}</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="4" class="text-center text-muted py-4">{{ __('work_card.planning.empty_rows') }}</td>
            </tr>
        </tbody>
    </table>
</div>
