@csrf
@isset($meeting)
    @method('PUT')
@endisset

<div class="mb-3">
    <label for="meeting_name" class="form-label">{{ __('meetings.name') }}</label>
    <input
        type="text"
        name="meeting_name"
        id="meeting_name"
        class="form-control @error('meeting_name') is-invalid @enderror"
        value="{{ old('meeting_name', $meeting->meeting_name ?? '') }}"
        required
        maxlength="255"
    >
    @error('meeting_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('meetings.index', $locale) }}" class="btn btn-light">
        <i class="ti ti-arrow-back-up"></i> {{ __('app.back') }}
    </a>
    <button type="submit" class="btn btn-primary">
        <i class="ti ti-device-floppy"></i>
        {{ isset($meeting) ? __('meetings.update') : __('meetings.save') }}
    </button>
</div>

