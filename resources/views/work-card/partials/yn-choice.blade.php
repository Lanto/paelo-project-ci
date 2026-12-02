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
    $feedback = (bool) ($feedback ?? false);
    $nonConform = (bool) ($nonConform ?? false);
    if ($feedback) {
        $yesClass = 'btn-outline-muted';
        $noClass = 'btn-outline-muted';
        if ((string) $selected === (string) $yesValue) {
            $yesClass = $nonConform ? 'btn-outline-danger' : 'btn-outline-success';
        } elseif ((string) $selected === (string) $noValue) {
            $noClass = $nonConform ? 'btn-outline-danger' : 'btn-outline-success';
        }
    } else {
        $yesClass = $yesClass ?? 'btn-outline-success';
        $noClass = $noClass ?? 'btn-outline-danger';
    }
@endphp
<div class="btn-group flex-wrap" role="group" aria-label="{{ $aria ?? '' }}">
    <input type="radio" class="btn-check" name="{{ $name }}" id="{{ $id }}-yes" value="{{ $yesValue }}" autocomplete="off" @checked((string) $selected === (string) $yesValue)>
    <label class="btn {{ $yesClass }}" for="{{ $id }}-yes" @if ($feedback) data-yn-choice @endif>{{ $yesLabel }}</label>
    <input type="radio" class="btn-check" name="{{ $name }}" id="{{ $id }}-no" value="{{ $noValue }}" autocomplete="off" @checked((string) $selected === (string) $noValue)>
    <label class="btn {{ $noClass }}" for="{{ $id }}-no" @if ($feedback) data-yn-choice @endif>{{ $noLabel }}</label>
    @if ($withNa)
        <input type="radio" class="btn-check" name="{{ $name }}" id="{{ $id }}-na" value="na" autocomplete="off" @checked((string) $selected === 'na')>
        <label class="btn btn-outline-secondary" for="{{ $id }}-na">{{ __('work_card.form.na') }}</label>
    @endif
</div>
