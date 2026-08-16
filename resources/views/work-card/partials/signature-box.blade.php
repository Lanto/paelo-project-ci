<div class="card h-100">
    <div class="card-header">{{ $title }}</div>
    <div class="card-body">
        <div class="border border-2 border-dashed rounded p-4 text-center text-muted mb-3">
            {{ __('work_card.form.signature_pending') }}
        </div>
        <button type="button" class="btn btn-primary" disabled>
            <iconify-icon icon="tabler:signature"></iconify-icon>
            <span class="d-none d-md-inline ms-2">{{ __('work_card.form.add_signature') }}</span>
        </button>
    </div>
</div>
