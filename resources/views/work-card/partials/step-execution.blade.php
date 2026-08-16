<h2 class="h5 my-3 pb-2 border-bottom border-3 border-warning">{{ __('work_card.execution.title') }}</h2>

@include('work-card.partials.yn-row', [
    'question' => __('work_card.execution.compliant_decisions'),
    'name' => 'execution_compliant',
    'id' => 'execution-compliant',
])

@include('work-card.partials.yn-row', [
    'question' => __('work_card.execution.methods_safe'),
    'name' => 'execution_methods_safe',
    'id' => 'execution-methods-safe',
])

{{-- <div class="row g-3 mt-3">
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
