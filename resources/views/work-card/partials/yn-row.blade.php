<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
    <div class="flex-grow-1">{{ $question }}</div>
    @include('work-card.partials.yn-choice', [
        'name' => $name,
        'id' => $id ?? $name,
        'aria' => $question,
        'withNa' => $withNa ?? false,
        'yesLabel' => $yesLabel ?? __('app.yes'),
        'noLabel' => $noLabel ?? __('app.no'),
        'yesValue' => $yesValue ?? 'oui',
        'noValue' => $noValue ?? 'non',
        'selected' => $selected ?? null,
    ])
</div>
@if ($withDetail ?? true)
    <div class="mb-3 mt-2">
        <label for="{{ $id ?? $name }}-detail" class="form-label">{{ __('work_card.form.explanations') }}</label>
        <textarea class="form-control" id="{{ $id ?? $name }}-detail" name="{{ $name }}_detail" rows="2" placeholder="{{ __('work_card.form.explanations_placeholder') }}"></textarea>
    </div>
@endif
