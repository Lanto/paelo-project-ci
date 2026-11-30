@php
    $isSupervisor = $canEditSupervisorFields ?? false;
    $locked = ($workCard?->status ?? null) === \App\Models\WorkCards::STATUS_LOCKED;
    $canEdit = ! $isSupervisor && $workCard !== null && ! $locked;
    $messageNext = old('message_next_shift', $workCard?->message_next_shift);
    $messageNextDetail = old('message_next_shift_detail', $workCard?->message_next_shift_detail);
    $workplace = old('workplace_safe', $workCard?->workplace_safe);
    $workplaceDetail = old('workplace_safe_detail', $workCard?->workplace_safe_detail);
    $incident = old('incident', $workCard?->incident);
    $incidentDetail = old('incident_detail', $workCard?->incident_detail);
    $notified = old('notified_supervisor', $workCard?->notified_supervisor);
    $notifiedDetail = old('notified_supervisor_detail', $workCard?->notified_supervisor_detail);
    $dailyReport = old('daily_report', $workCard?->daily_report);
    $tablet = old('tablet_returned', $workCard?->tablet_returned);
    $tabletDetail = old('tablet_returned_detail', $workCard?->tablet_returned_detail);
    $lockRemoved = old('lock_removed', $workCard?->lock_removed);
    $lockRemovedDetail = old('lock_removed_detail', $workCard?->lock_removed_detail);
    $sstComments = old('sst_comments', $workCard?->sst_comments);
    $metSupervisor = old('met_supervisor', $workCard?->met_supervisor);
    $answer = function (?string $value): string {
        return match ($value) {
            \App\Models\WorkCards::FITNESS_YES => __('app.yes'),
            \App\Models\WorkCards::FITNESS_NO => __('app.no'),
            default => __('work_card.form.pending'),
        };
    };
    $text = function (mixed $value): string {
        return filled($value) ? (string) $value : __('work_card.form.pending');
    };
@endphp

<h2 class="h5 my-3 pb-2 border-bottom border-3 border-info">{{ __('work_card.finish.title') }}</h2>

@if ($workCard === null)
    <p class="text-muted mb-0">{{ __('work_card.finish.save_first') }}</p>
@else
    @if ($canEdit)
        <form method="POST" action="{{ route('work-card.update-finish', ['locale' => app()->getLocale(), 'workCard' => $workCard]) }}">
            @csrf
            @method('PUT')
    @endif

    @if ($canEdit)
        @include('work-card.partials.yn-row', [
            'question' => __('work_card.finish.message_next_shift'),
            'name' => 'message_next_shift',
            'id' => 'message-next-shift',
            'selected' => $messageNext,
            'detail' => $messageNextDetail,
        ])
    @else
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
            <div class="flex-grow-1">{{ __('work_card.finish.message_next_shift') }}</div>
            <p class="mb-0">{{ $answer($messageNext) }}</p>
        </div>
        <p class="mt-2 mb-0">{{ $text($messageNextDetail) }}</p>
    @endif
    @error('message_next_shift')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
    @error('message_next_shift_detail')
        <div class="text-danger small">{{ $message }}</div>
    @enderror

    @if ($canEdit)
        @include('work-card.partials.yn-row', [
            'question' => __('work_card.finish.workplace_safe'),
            'name' => 'workplace_safe',
            'id' => 'workplace-safe',
            'selected' => $workplace,
            'detail' => $workplaceDetail,
        ])
    @else
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
            <div class="flex-grow-1">{{ __('work_card.finish.workplace_safe') }}</div>
            <p class="mb-0">{{ $answer($workplace) }}</p>
        </div>
        <p class="mt-2 mb-0">{{ $text($workplaceDetail) }}</p>
    @endif
    @error('workplace_safe')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
    @error('workplace_safe_detail')
        <div class="text-danger small">{{ $message }}</div>
    @enderror

    @if ($canEdit)
        @include('work-card.partials.yn-row', [
            'question' => __('work_card.finish.incident'),
            'name' => 'incident',
            'id' => 'incident',
            'selected' => $incident,
            'detail' => $incidentDetail,
        ])
    @else
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
            <div class="flex-grow-1">{{ __('work_card.finish.incident') }}</div>
            <p class="mb-0">{{ $answer($incident) }}</p>
        </div>
        <p class="mt-2 mb-0">{{ $text($incidentDetail) }}</p>
    @endif
    @error('incident')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
    @error('incident_detail')
        <div class="text-danger small">{{ $message }}</div>
    @enderror

    @if ($canEdit)
        @include('work-card.partials.yn-row', [
            'question' => __('work_card.finish.notified_supervisor'),
            'name' => 'notified_supervisor',
            'id' => 'notified-supervisor',
            'selected' => $notified,
            'detail' => $notifiedDetail,
        ])
    @else
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
            <div class="flex-grow-1">{{ __('work_card.finish.notified_supervisor') }}</div>
            <p class="mb-0">{{ $answer($notified) }}</p>
        </div>
        <p class="mt-2 mb-0">{{ $text($notifiedDetail) }}</p>
    @endif
    @error('notified_supervisor')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
    @error('notified_supervisor_detail')
        <div class="text-danger small">{{ $message }}</div>
    @enderror

    <h2 class="h5 mt-4 mb-3 pb-2 border-bottom border-3 border-info">{{ __('work_card.finish.daily_report') }}</h2>
    <div class="mb-3">
        <label for="input-daily-report" class="form-label visually-hidden">{{ __('work_card.finish.daily_report') }}</label>
        @if ($canEdit)
            <textarea class="form-control" id="input-daily-report" name="daily_report" rows="3" placeholder="{{ __('work_card.finish.daily_report_placeholder') }}">{{ $dailyReport }}</textarea>
        @else
            <p class="mb-0" id="input-daily-report">{{ $text($dailyReport) }}</p>
        @endif
        @error('daily_report')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    @if ($canEdit)
        @include('work-card.partials.yn-row', [
            'question' => __('work_card.finish.tablet_returned'),
            'name' => 'tablet_returned',
            'id' => 'tablet-returned',
            'selected' => $tablet,
            'detail' => $tabletDetail,
        ])
    @else
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
            <div class="flex-grow-1">{{ __('work_card.finish.tablet_returned') }}</div>
            <p class="mb-0">{{ $answer($tablet) }}</p>
        </div>
        <p class="mt-2 mb-0">{{ $text($tabletDetail) }}</p>
    @endif
    @error('tablet_returned')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
    @error('tablet_returned_detail')
        <div class="text-danger small">{{ $message }}</div>
    @enderror

    @if ($canEdit)
        @include('work-card.partials.yn-row', [
            'question' => __('work_card.finish.lock_removed'),
            'name' => 'lock_removed',
            'id' => 'lock-removed',
            'selected' => $lockRemoved,
            'detail' => $lockRemovedDetail,
        ])
    @else
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
            <div class="flex-grow-1">{{ __('work_card.finish.lock_removed') }}</div>
            <p class="mb-0">{{ $answer($lockRemoved) }}</p>
        </div>
        <p class="mt-2 mb-0">{{ $text($lockRemovedDetail) }}</p>
    @endif
    @error('lock_removed')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
    @error('lock_removed_detail')
        <div class="text-danger small">{{ $message }}</div>
    @enderror

    <h2 class="h5 mt-4 mb-3 pb-2 border-bottom border-3 border-danger">{{ __('work_card.finish.sst_comments') }}</h2>
    <div class="mb-3">
        <label for="input-sst-comments" class="form-label visually-hidden">{{ __('work_card.finish.sst_comments') }}</label>
        @if ($canEdit)
            <textarea class="form-control" id="input-sst-comments" name="sst_comments" rows="4" placeholder="{{ __('work_card.finish.sst_comments_placeholder') }}">{{ $sstComments }}</textarea>
        @else
            <p class="mb-0" id="input-sst-comments">{{ $text($sstComments) }}</p>
        @endif
        @error('sst_comments')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 mb-4">
        <div class="flex-grow-1">{{ __('work_card.finish.met_supervisor') }}</div>
        @if ($canEdit)
            @include('work-card.partials.yn-choice', [
                'name' => 'met_supervisor',
                'id' => 'met-supervisor',
                'aria' => __('work_card.finish.met_supervisor'),
                'selected' => $metSupervisor,
            ])
        @else
            <p class="mb-0">{{ $answer($metSupervisor) }}</p>
        @endif
    </div>
    @error('met_supervisor')
        <div class="text-danger small">{{ $message }}</div>
    @enderror

    @if ($canEdit)
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <button type="submit" class="btn btn-primary w-100">
                    <iconify-icon icon="tabler:send"></iconify-icon>
                    <span class="ms-2">{{ __('work_card.finish.send_to_supervisor') }}</span>
                </button>
            </div>
        </div>
        </form>
    @endif

    <div class="row g-3">
        <div class="col-12 col-md-6">
            @if ($locked)
                <a href="{{ route('work-card.print', ['locale' => app()->getLocale(), 'workCard' => $workCard]) }}"
                    target="_blank"
                    class="btn btn-secondary w-100">
                    <iconify-icon icon="tabler:printer"></iconify-icon>
                    <span class="ms-2">{{ __('app.print') }}</span>
                </a>
            @else
                <button type="button" class="btn btn-secondary w-100" disabled>
                    <iconify-icon icon="tabler:printer"></iconify-icon>
                    <span class="ms-2">{{ __('work_card.finish.print_if_needed') }}</span>
                </button>
            @endif
        </div>
    </div>
@endif
