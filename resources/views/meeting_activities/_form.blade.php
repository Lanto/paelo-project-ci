@csrf
@isset($activity)
    @method('PUT')
@endisset

<div class="mb-3">
    <label for="meeting_activity_name" class="form-label">{{ __('meeting_activities.name') }}</label>
    <input
        type="text"
        name="meeting_activity_name"
        id="meeting_activity_name"
        class="form-control @error('meeting_activity_name') is-invalid @enderror"
        value="{{ old('meeting_activity_name', $activity->meeting_activity_name ?? '') }}"
        required
        maxlength="255"
    >
    @error('meeting_activity_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('meeting-activities.index', $locale) }}" class="btn btn-light">
        <i class="ti ti-arrow-back-up"></i> {{ __('app.back') }}
    </a>
    <button type="submit" class="btn btn-primary">
        <i class="ti ti-device-floppy"></i>
        {{ isset($activity) ? __('meeting_activities.update') : __('meeting_activities.save') }}
    </button>
</div>

