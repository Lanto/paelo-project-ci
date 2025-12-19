@csrf
@isset($theme)
    @method('PUT')
@endisset

<div class="mb-3">
    <label for="theme" class="form-label">{{ __('meeting_themes.name') }}</label>
    <input
        type="text"
        name="theme"
        id="theme"
        class="form-control @error('theme') is-invalid @enderror"
        value="{{ old('theme', $theme->theme ?? '') }}"
        required
        maxlength="255"
    >
    @error('theme')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('meeting-themes.index', $locale) }}" class="btn btn-light">
        <i class="ti ti-arrow-back-up"></i> {{ __('app.back') }}
    </a>
    <button type="submit" class="btn btn-primary">
        <i class="ti ti-device-floppy"></i>
        {{ isset($theme) ? __('meeting_themes.update') : __('meeting_themes.save') }}
    </button>
</div>

