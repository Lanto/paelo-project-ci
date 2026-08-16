@php
    $name = $name ?? 'yn';
    $id = $id ?? $name;
    $withNa = $withNa ?? false;
    $yesLabel = $yesLabel ?? __('app.yes');
    $noLabel = $noLabel ?? __('app.no');
    $yesValue = $yesValue ?? 'oui';
    $noValue = $noValue ?? 'non';
@endphp
<div class="btn-group flex-wrap" role="group" aria-label="{{ $aria ?? '' }}">
    <input type="radio" class="btn-check" name="{{ $name }}" id="{{ $id }}-yes" value="{{ $yesValue }}" autocomplete="off">
    <label class="btn btn-outline-success" for="{{ $id }}-yes">{{ $yesLabel }}</label>
    <input type="radio" class="btn-check" name="{{ $name }}" id="{{ $id }}-no" value="{{ $noValue }}" autocomplete="off">
    <label class="btn btn-outline-danger" for="{{ $id }}-no">{{ $noLabel }}</label>
    @if ($withNa)
        <input type="radio" class="btn-check" name="{{ $name }}" id="{{ $id }}-na" value="na" autocomplete="off">
        <label class="btn btn-outline-secondary" for="{{ $id }}-na">{{ __('work_card.form.na') }}</label>
    @endif
</div>
