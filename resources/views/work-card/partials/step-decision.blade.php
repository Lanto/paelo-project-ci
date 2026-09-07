<h2 class="h5 my-3 pb-2 border-bottom border-3 border-success">{{ __('work_card.decision.title') }}</h2>

@include('work-card.partials.yn-row', [
    'question' => __('work_card.decision.understanding'),
    'name' => 'decision_understanding',
    'id' => 'decision-understanding',
    'withDetail' => false,
])

@include('work-card.partials.yn-row', [
    'question' => __('work_card.decision.safety'),
    'name' => 'decision_safety',
    'id' => 'decision-safety',
    'withDetail' => false,
])

@include('work-card.partials.yn-row', [
    'question' => __('work_card.decision.authorize'),
    'name' => 'decision_authorize',
    'id' => 'decision-authorize',
])

<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="mb-3">
            <label for="input-decision-conditions" class="form-label">{{ __('work_card.decision.special_conditions') }}</label>
            <textarea class="form-control" id="input-decision-conditions" name="decision_conditions" rows="3" placeholder="{{ __('work_card.form.special_conditions_placeholder') }}"></textarea>
        </div>
    </div>
    <div class="col-12">
        <div class="mb-3">
            <label for="input-decision-actions" class="form-label">{{ __('work_card.decision.actions') }}</label>
            <textarea class="form-control" id="input-decision-actions" name="decision_actions" rows="3" placeholder="{{ __('work_card.decision.actions_placeholder') }}"></textarea>
        </div>
    </div>
    <div class="col-12">
        <div class="mb-3">
            <label for="input-decision-contact" class="form-label">{{ __('work_card.decision.contact_person') }}</label>
            <textarea class="form-control" id="input-decision-contact" name="decision_contact" rows="2" placeholder="{{ __('work_card.decision.contact_person_placeholder') }}"></textarea>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">{{ __('work_card.decision.radio_contact') }}</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="contact_radio_moment" id="contact-radio-am" value="am">
                    <label class="form-check-label" for="contact-radio-am">{{ __('work_card.decision.am') }}</label>
                </div>
                <label for="input-contact-time-am" class="form-label">{{ __('work_card.inspection.time') }}</label>
                <input type="time" class="form-control" id="input-contact-time-am" name="contact_radio_time_am">
            </div>
            <div class="col-12 col-md-6">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="contact_radio_moment" id="contact-radio-pm" value="pm">
                    <label class="form-check-label" for="contact-radio-pm">{{ __('work_card.decision.pm') }}</label>
                </div>
                <label for="input-contact-time-pm" class="form-label">{{ __('work_card.inspection.time') }}</label>
                <input type="time" class="form-control" id="input-contact-time-pm" name="contact_radio_time_pm">
            </div>
            <div class="col-12">
                <label for="input-contact-by" class="form-label">{{ __('work_card.decision.by') }}</label>
                <input type="text" class="form-control" id="input-contact-by" name="contact_radio_by">
            </div>
        </div>
    </div>
</div>

{{-- <div class="row g-3">
    <div class="col-12 col-md-6">
        @include('work-card.partials.signature-box', [
            'title' => __('work_card.form.signature_worker'),
        ])
    </div>
    <div class="col-12 col-md-6">
        @include('work-card.partials.signature-box', [
            'title' => __('work_card.form.signature_supervisor'),
        ])
    </div>
</div> --}}
