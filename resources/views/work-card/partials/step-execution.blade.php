@php
    $isSupervisor = $canEditSupervisorFields ?? false;
    $locked = ($workCard?->status ?? null) === \App\Models\WorkCards::STATUS_LOCKED;
    $canEdit = $isSupervisor && $workCard !== null && ! $locked;
    $compliant = old('execution_compliant', $workCard?->execution_compliant);
    $methodsSafe = old('execution_methods_safe', $workCard?->execution_methods_safe);
    $answer = function (?string $value): string {
        return match ($value) {
            \App\Models\WorkCards::FITNESS_YES => __('app.yes'),
            \App\Models\WorkCards::FITNESS_NO => __('app.no'),
            default => __('work_card.form.pending'),
        };
    };
@endphp

<h2 class="h5 my-3 pb-2 border-bottom border-3 border-warning">{{ __('work_card.execution.title') }}</h2>

@if ($workCard === null)
    <p class="text-muted mb-0">{{ __('work_card.execution.save_first') }}</p>
@else
    @if ($canEdit)
        <form method="POST" action="{{ route('work-card.update-execution', ['locale' => app()->getLocale(), 'workCard' => $workCard]) }}">
            @csrf
            @method('PUT')

            @include('work-card.partials.yn-row', [
                'question' => __('work_card.execution.compliant_decisions'),
                'name' => 'execution_compliant',
                'id' => 'execution-compliant',
                'withDetail' => false,
                'selected' => $compliant,
            ])
            @error('execution_compliant')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            @include('work-card.partials.yn-row', [
                'question' => __('work_card.execution.methods_safe'),
                'name' => 'execution_methods_safe',
                'id' => 'execution-methods-safe',
                'withDetail' => false,
                'selected' => $methodsSafe,
            ])
            @error('execution_methods_safe')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn btn-primary mt-3">{{ __('app.save') }}</button>
        </form>
    @else
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
            <div class="flex-grow-1">{{ __('work_card.execution.compliant_decisions') }}</div>
            <p class="mb-0">{{ $answer($compliant) }}</p>
        </div>
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
            <div class="flex-grow-1">{{ __('work_card.execution.methods_safe') }}</div>
            <p class="mb-0">{{ $answer($methodsSafe) }}</p>
        </div>
    @endif
@endif
