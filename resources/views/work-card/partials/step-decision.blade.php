@php
    $isSupervisor = $canEditSupervisorFields ?? false;
    $understanding = old('decision_understanding', $workCard?->decision_understanding);
    $safety = old('decision_safety', $workCard?->decision_safety);
    $authorize = old('decision_authorize', $workCard?->decision_authorize);
    $authorizeDetail = old('decision_authorize_detail', $workCard?->decision_authorize_detail);
    $conditions = old('decision_conditions', $workCard?->decision_conditions);
    $actions = old('decision_actions', $workCard?->decision_actions);
    $contact = old('decision_contact', $workCard?->decision_contact);
    $moment = old('contact_radio_moment', $workCard?->contact_radio_moment);
    $timeAm = old('contact_radio_time_am', $workCard?->contact_radio_time_am);
    $timePm = old('contact_radio_time_pm', $workCard?->contact_radio_time_pm);
    $contactBy = old('contact_radio_by', $workCard?->contact_radio_by);
    $clock = function (mixed $value): string {
        $time = (string) ($value ?? '');

        return strlen($time) >= 5 ? substr($time, 0, 5) : $time;
    };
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

<h2 class="h5 my-3 pb-2 border-bottom border-3 border-success">{{ __('work_card.decision.title') }}</h2>

@if ($workCard === null)
    <p class="text-muted mb-0">{{ __('work_card.decision.save_first') }}</p>
@else
    @if ($isSupervisor)
        <form method="POST" action="{{ route('work-card.update-decision', ['locale' => app()->getLocale(), 'workCard' => $workCard]) }}">
            @csrf
            @method('PUT')

            @include('work-card.partials.yn-row', [
                'question' => __('work_card.decision.understanding'),
                'name' => 'decision_understanding',
                'id' => 'decision-understanding',
                'withDetail' => false,
                'selected' => $understanding,
            ])
            @error('decision_understanding')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            @include('work-card.partials.yn-row', [
                'question' => __('work_card.decision.safety'),
                'name' => 'decision_safety',
                'id' => 'decision-safety',
                'withDetail' => false,
                'selected' => $safety,
            ])
            @error('decision_safety')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            @include('work-card.partials.yn-row', [
                'question' => __('work_card.decision.authorize'),
                'name' => 'decision_authorize',
                'id' => 'decision-authorize',
                'selected' => $authorize,
                'detail' => $authorizeDetail,
            ])
            @error('decision_authorize')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
            @error('decision_authorize_detail')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
    @else
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
            <div class="flex-grow-1">{{ __('work_card.decision.understanding') }}</div>
            <p class="mb-0">{{ $answer($understanding) }}</p>
        </div>
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
            <div class="flex-grow-1">{{ __('work_card.decision.safety') }}</div>
            <p class="mb-0">{{ $answer($safety) }}</p>
        </div>
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 py-3 border-bottom">
            <div class="flex-grow-1">{{ __('work_card.decision.authorize') }}</div>
            <p class="mb-0">{{ $answer($authorize) }}</p>
        </div>
        <p class="mt-2 mb-0">{{ $text($authorizeDetail) }}</p>
    @endif

    <div class="row g-3 mt-2">
        <div class="col-12">
            <div class="mb-3">
                <label for="input-decision-conditions" class="form-label">{{ __('work_card.decision.special_conditions') }}</label>
                @if ($isSupervisor)
                    <textarea class="form-control" id="input-decision-conditions" name="decision_conditions" rows="3" placeholder="{{ __('work_card.form.special_conditions_placeholder') }}">{{ $conditions }}</textarea>
                @else
                    <p class="mb-0" id="input-decision-conditions">{{ $text($conditions) }}</p>
                @endif
                @error('decision_conditions')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <label for="input-decision-actions" class="form-label">{{ __('work_card.decision.actions') }}</label>
                @if ($isSupervisor)
                    <textarea class="form-control" id="input-decision-actions" name="decision_actions" rows="3" placeholder="{{ __('work_card.decision.actions_placeholder') }}">{{ $actions }}</textarea>
                @else
                    <p class="mb-0" id="input-decision-actions">{{ $text($actions) }}</p>
                @endif
                @error('decision_actions')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <label for="input-decision-contact" class="form-label">{{ __('work_card.decision.contact_person') }}</label>
                @if ($isSupervisor)
                    <textarea class="form-control" id="input-decision-contact" name="decision_contact" rows="2" placeholder="{{ __('work_card.decision.contact_person_placeholder') }}">{{ $contact }}</textarea>
                @else
                    <p class="mb-0" id="input-decision-contact">{{ $text($contact) }}</p>
                @endif
                @error('decision_contact')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">{{ __('work_card.decision.radio_contact') }}</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    @if ($isSupervisor)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="contact_radio_moment" id="contact-radio-am" value="am" @checked((string) $moment === 'am')>
                            <label class="form-check-label" for="contact-radio-am">{{ __('work_card.decision.am') }}</label>
                        </div>
                        <label for="input-contact-time-am" class="form-label">{{ __('work_card.inspection.time') }}</label>
                        <input type="time" class="form-control" id="input-contact-time-am" name="contact_radio_time_am" value="{{ $clock($timeAm) }}">
                    @else
                        <p class="mb-1">{{ __('work_card.decision.am') }} : {{ (string) $moment === 'am' ? __('app.yes') : __('work_card.form.pending') }}</p>
                        <p class="mb-0">{{ __('work_card.inspection.time') }} : {{ $text($clock($timeAm)) }}</p>
                    @endif
                    @error('contact_radio_time_am')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 col-md-6">
                    @if ($isSupervisor)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="contact_radio_moment" id="contact-radio-pm" value="pm" @checked((string) $moment === 'pm')>
                            <label class="form-check-label" for="contact-radio-pm">{{ __('work_card.decision.pm') }}</label>
                        </div>
                        <label for="input-contact-time-pm" class="form-label">{{ __('work_card.inspection.time') }}</label>
                        <input type="time" class="form-control" id="input-contact-time-pm" name="contact_radio_time_pm" value="{{ $clock($timePm) }}">
                    @else
                        <p class="mb-1">{{ __('work_card.decision.pm') }} : {{ (string) $moment === 'pm' ? __('app.yes') : __('work_card.form.pending') }}</p>
                        <p class="mb-0">{{ __('work_card.inspection.time') }} : {{ $text($clock($timePm)) }}</p>
                    @endif
                    @error('contact_radio_time_pm')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="input-contact-by" class="form-label">{{ __('work_card.decision.by') }}</label>
                    @if ($isSupervisor)
                        <input type="text" class="form-control" id="input-contact-by" name="contact_radio_by" value="{{ $contactBy }}" maxlength="255">
                    @else
                        <p class="mb-0" id="input-contact-by">{{ $text($contactBy) }}</p>
                    @endif
                    @error('contact_radio_moment')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    @error('contact_radio_by')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    @if ($isSupervisor)
            <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
        </form>
    @endif
@endif
