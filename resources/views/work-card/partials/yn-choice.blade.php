@php
    $name = $name ?? 'yn';
    $id = $id ?? $name;
    $withNa = $withNa ?? false;
    $yesLabel = $yesLabel ?? __('app.yes');
    // $yesLabel = $yesLabel ?? 'Conforme';
    $noLabel = $noLabel ?? __('app.no');
    // $noLabel = $noLabel ?? 'Non conforme';
    $yesValue = $yesValue ?? 'oui';
    $noValue = $noValue ?? 'non';
    $selected = old($name, $selected ?? null);
@endphp
<div class="btn-group flex-wrap" role="group" aria-label="{{ $aria ?? '' }}">
    <input type="radio" class="btn-check" name="{{ $name }}" id="{{ $id }}-yes" value="{{ $yesValue }}" autocomplete="off" @checked((string) $selected === (string) $yesValue)>
    <label class="btn btn-outline-success" for="{{ $id }}-yes">{{ $yesLabel }}</label>
    <input type="radio" class="btn-check" name="{{ $name }}" id="{{ $id }}-no" value="{{ $noValue }}" autocomplete="off" @checked((string) $selected === (string) $noValue)>
    <label class="btn btn-outline-danger" for="{{ $id }}-no">{{ $noLabel }}</label>
    @if ($withNa)
        <input type="radio" class="btn-check" name="{{ $name }}" id="{{ $id }}-na" value="na" autocomplete="off" @checked((string) $selected === 'na')>
        <label class="btn btn-outline-secondary" for="{{ $id }}-na">{{ __('work_card.form.na') }}</label>
    @endif
</div>
