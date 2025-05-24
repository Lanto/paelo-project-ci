<form action="{{ route('lockouts.store_link', [$locale, 'lockout' => $lockout]) }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="current_lockout" class="form-label">{{ __('lockouts.form.label.current_lockout') }}</label>
                <input type="text" class="form-control" id="current_lockout" value="{{ $lockout->code }} - {{ $lockout->title }}" disabled>
                <input type="hidden" name="current_lockout_id" value="{{ $lockout->id }}">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="linked_lockout_id" class="form-label">{{ __('lockouts.form.label.linked_lockout') }}</label>
                <select class="form-control" id="linked_lockout_id" name="linked_lockout_id" required>
                    <option value="">{{ __('lockouts.form.select.linked_lockout') }}</option>
                    @foreach ($availableLockouts as $availableLockout)
                        <option value="{{ $availableLockout->id }}" {{ $availableLockout->id == old('linked_lockout_id') ? 'selected' : '' }}>
                            {{ $availableLockout->code }} - {{ $availableLockout->title }}
                        </option>
                    @endforeach
                </select>
                @error("linked_lockout_id")
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md6">
            <input class="btn btn-primary" type="submit" name="valider" value="Valider" >
            <a href="{{ route('lockouts.index', $locale)  }}" class="btn btn-secondary">Annuler</a>
        </div>
    </div>
</form>
