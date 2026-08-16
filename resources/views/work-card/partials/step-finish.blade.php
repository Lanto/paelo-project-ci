<h2 class="h5 my-3 pb-2 border-bottom border-3 border-info">{{ __('work_card.finish.title') }}</h2>

@include('work-card.partials.yn-row', [
    'question' => __('work_card.finish.message_next_shift'),
    'name' => 'message_next_shift',
    'id' => 'message-next-shift',
])

@include('work-card.partials.yn-row', [
    'question' => __('work_card.finish.workplace_safe'),
    'name' => 'workplace_safe',
    'id' => 'workplace-safe',
])

@include('work-card.partials.yn-row', [
    'question' => __('work_card.finish.incident'),
    'name' => 'incident',
    'id' => 'incident',
])

@include('work-card.partials.yn-row', [
    'question' => __('work_card.finish.notified_supervisor'),
    'name' => 'notified_supervisor',
    'id' => 'notified-supervisor',
])

<h2 class="h5 mt-4 mb-3 pb-2 border-bottom border-3 border-info">{{ __('work_card.finish.daily_report') }}</h2>

<div class="mb-3">
    <label for="input-daily-report" class="form-label visually-hidden">{{ __('work_card.finish.daily_report') }}</label>
    <textarea class="form-control" id="input-daily-report" name="daily_report" rows="3" placeholder="{{ __('work_card.finish.daily_report_placeholder') }}"></textarea>
</div>

@include('work-card.partials.yn-row', [
    'question' => __('work_card.finish.tablet_returned'),
    'name' => 'tablet_returned',
    'id' => 'tablet-returned',
])

@include('work-card.partials.yn-row', [
    'question' => __('work_card.finish.lock_removed'),
    'name' => 'lock_removed',
    'id' => 'lock-removed',
])

<h2 class="h5 mt-4 mb-3 pb-2 border-bottom border-3 border-danger">{{ __('work_card.finish.sst_comments') }}</h2>

<div class="mb-3">
    <label for="input-sst-comments" class="form-label visually-hidden">{{ __('work_card.finish.sst_comments') }}</label>
    <textarea class="form-control" id="input-sst-comments" name="sst_comments" rows="4" placeholder="{{ __('work_card.finish.sst_comments_placeholder') }}"></textarea>
</div>

<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 mb-4">
    <div class="flex-grow-1">{{ __('work_card.finish.met_supervisor') }}</div>
    @include('work-card.partials.yn-choice', [
        'name' => 'met_supervisor',
        'id' => 'met-supervisor',
        'aria' => __('work_card.finish.met_supervisor'),
    ])
</div>

<div class="row g-3">
    <div class="col-12 col-md-6">
        <button type="button" class="btn btn-primary w-100" disabled>
            <iconify-icon icon="tabler:send"></iconify-icon>
            <span class="ms-2">{{ __('work_card.finish.send_to_supervisor') }}</span>
        </button>
    </div>
    <div class="col-12 col-md-6">
        <button type="button" class="btn btn-secondary w-100" disabled>
            <iconify-icon icon="tabler:printer"></iconify-icon>
            <span class="ms-2">{{ __('work_card.finish.print_if_needed') }}</span>
        </button>
    </div>
</div>
