<div class="row">
    <div class="mb-4 mb-md-0">
        <h4 class="card-title">
            <iconify-icon icon="{{ $icon }}"></iconify-icon>
            {{ $title }}
        </h4>
        @if(isset($counter))
            <p class="text-muted">{{ $counter }}</p>
        @endif
    </div>
</div>