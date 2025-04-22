@props(['status'])

@if (session('status'))
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-center']) }}>
        <div class="alert alert-{{ session('status_type') === 'success' ? 'success' : 'danger' }}">
            {{ session('status') }}
        </div>
    </div>
@endif
