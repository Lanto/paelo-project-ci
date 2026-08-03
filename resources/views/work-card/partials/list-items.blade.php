@foreach ($workCards as $workCard)
    <article class="work-card-item" data-work-card-id="{{ $workCard->getRouteKey() }}">
        <div class="work-card-item-top">
            <h5 class="work-card-item-title">
                {{ $workCard->work_date?->format('Y-m-d') }}
                · {{ $workCard->shift_label }}
            </h5>
            <span class="badge {{ $workCard->status_badge_class }}">
                {{ $workCard->status_label }}
            </span>
        </div>
        <div class="work-card-item-meta">
            <div>
                <strong>{{ __('work_card.worker') }} :</strong>
                {{ $workCard->worker?->full_name ?? '—' }}
            </div>
            <div>
                <strong>{{ __('work_card.supervisor') }} :</strong>
                {{ $workCard->supervisor?->full_name ?? '—' }}
            </div>
            <div>
                <strong>{{ __('work_card.department') }} :</strong>
                {{ $workCard->department?->name ?? '—' }}
            </div>
            <div>
                <strong>{{ __('work_card.subdepartment') }} :</strong>
                {{ $workCard->subdepartment?->name ?? '—' }}
            </div>
        </div>
    </article>
@endforeach
