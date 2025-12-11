<style>
.custom-help-btn {
    position: fixed;
    bottom: 20px;
    left: 20px;
    z-index: 1001;
}

</style>

<a class="btn btn-primary p-3 rounded-circle d-flex align-items-center justify-content-center custom-help-btn" 
            href="{{ route('guide.index', $locale) }}" data-bs-toggle-tooltip="{{ __('other.guides') }}">
            <i class="icon ti ti-help fs-7"></i>
</a>