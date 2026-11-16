{{-- Barre de progression. $caption sert au carnet (apprenti, instructeur, superviseur). --}}
@php
    $percent = max(0, min(100, (int) ($percent ?? 0)));
    $state = $state ?? ($percent >= 100 ? 'completed' : ($percent > 0 ? 'in_progress' : 'none'));
    if ($state === 'completed') {
        $icon = 'ti-circle-check';
        $label = __('app.completed_at_100');
        $value = $percent . ' %';
    } elseif ($state === 'in_progress') {
        $icon = 'ti-clock';
        $label = __('app.in_progress');
        $value = $percent . ' %';
    } elseif ($state === 'unassigned') {
        $icon = 'ti-circle-minus';
        $label = __('app.no_training_assigned');
        $value = '—';
    } else {
        $icon = 'ti-circle-x';
        $label = __('app.no_training_done');
        $value = '0 %';
    }
@endphp
<div class="dossier-metric dossier-metric--{{ $state }} {{ !empty($caption) ? 'dossier-metric--compact' : '' }}">
    <div class="dossier-metric__head">
        @if(!empty($caption))
            <span class="dossier-metric__role">{{ $caption }}</span>
        @else
            <i class="ti {{ $icon }}"></i>
        @endif
        <span>{{ $value }}</span>
    </div>
    <div class="dossier-bar" role="progressbar" aria-valuenow="{{ $state === 'unassigned' ? 0 : $percent }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $caption ?? $label }}">
        <div class="dossier-bar__fill" style="width: {{ $state === 'unassigned' ? 0 : $percent }}%;"></div>
    </div>
    @if(empty($caption))
        <div class="dossier-metric__label">{{ $label }}</div>
    @endif
</div>
