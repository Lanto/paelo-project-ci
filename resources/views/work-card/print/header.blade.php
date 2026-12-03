@php
    $formulaLogo = public_path('images/work-card/formule-supervision-amq.png');
    $formulaLogo = is_file($formulaLogo) ? $formulaLogo : null;

    $companyLogo = null;
    if (filled($workCard->company?->logo)) {
        $candidate = storage_path('app/public/' . $workCard->company->logo);
        $companyLogo = is_file($candidate) ? $candidate : null;
    }
@endphp

<table class="logos">
    <tr>
        <td class="logo-left">
            @if ($formulaLogo)
                <img src="{{ $formulaLogo }}" alt="{{ __('work_card.print.formula_alt') }}" class="logo-formula">
            @endif
        </td>
        <td class="logo-right">
            @if ($companyLogo)
                <img src="{{ $companyLogo }}" alt="{{ $printText($workCard->company?->name) }}" class="logo-company">
            @endif
        </td>
    </tr>
</table>

{{-- <p class="company">{{ $printText($workCard->company?->name) }}</p> --}}
<h1>{{ __('work_card.print.filename') }}</h1>

<table class="grid meta">
    <tr>
        <td>
            <div class="label">{{ __('work_card.date') }}</div>
            <p class="value">{{ $workCard->date ? $workCard->date->format('Y-m-d') : $printText(null) }}</p>
        </td>
        <td>
            <div class="label">{{ __('work_card.shift_label') }}</div>
            <p class="value">{{ $printShift($workCard->quart) }}</p>
        </td>
    </tr>
    <tr>
        <td>
            <div class="label">{{ __('work_card.department') }}</div>
            <p class="value">{{ $printText($workCard->department?->name) }}</p>
        </td>
        <td>
            <div class="label">{{ __('work_card.subdepartment') }}</div>
            <p class="value">{{ $printText($workCard->subdepartment?->name) }}</p>
        </td>
    </tr>
    <tr>
        <td>
            <div class="label">{{ __('work_card.worker') }}</div>
            <p class="value">{{ $printText($workCard->affectedTo?->full_name) }}</p>
        </td>
        <td>
            <div class="label">{{ __('work_card.supervisor') }}</div>
            <p class="value">{{ $printText($workCard->createdBy?->full_name) }}</p>
        </td>
    </tr>
</table>