<form action="{{ route('lockouts.store_copy', [$locale, 'lockout' => $lockout_parent]) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="equipment_id" class="form-label">{{ __('lockouts.form.label.equipment_id') }}</label>
                <input type="text" class="form-control" id="equipment_id" name="equipment_id" value="{{ $lockout->equipment_id }}" required>
                @error("equipment_id")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="equipment_description" class="form-label">{{ __('lockouts.form.label.equipment_description') }}</label>
                <textarea class="form-control" id="equipment_description" name="equipment_description" rows="3" required>{{ $lockout->equipment_description }}</textarea>
                @error("description")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="equipment_image">{{ __('lockouts.form.label.equipment_image') }}</label>
                @if ($lockout->equipment_image)
                    <img src="{{ $lockout->equipment_image_filepath }}" alt="Image actuelle" class="img-thumbnail" style="max-width: 100px;">
                @endif
                <input type="file" class="form-control" id="equipment_image" name="equipment_image" value="{{ $lockout->equipment_image }}">
                @error("equipment_image")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="code" class="form-label">{{ __('lockouts.form.label.code') }}</label>
                <input type="text" class="form-control" id="code" name="code" value="{{ $lockout->code }}" required>
                @error("code")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="version" class="form-label">{{ __('lockouts.form.label.version') }}</label>
                <input type="text" class="form-control" id="version" name="version" value="{{ $lockout->version }}" required>
                @error("version")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="equipment_location" class="form-label">{{ __('lockouts.form.label.equipment_location') }}</label>
                <input type="text" class="form-control" id="equipment_location" name="equipment_location" value="{{ $lockout->equipment_location }}" required>
                @error("equipment_location")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="title" class="form-label">{{ __('lockouts.form.label.title') }}</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ $lockout->title }}" required>
                @error("title")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="status" class="form-label">{{ __('lockouts.table.status') }}</label>
                <select class="form-control" id="status" name="status" required>
                    <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>{{ __('lockouts.status.draft') }}</option>
                    <option value="writed" {{ old('status') === 'writed' ? 'selected' : '' }}>{{ __('lockouts.status.writed') }}</option>
                </select>
                @error("status")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="created_at" class="form-label">{{ __('lockouts.date_de_creation') }}</label>
                <input type="text" class="form-control" id="created_at" value="{{ now()->format('d/m/Y H:i') }}" disabled>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="created_by" class="form-label">{{ __('lockouts.form.label.created_by') }}</label>
                <input type="text" class="form-control" id="created_by" value="{{ auth()->user()->full_name }}" disabled>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="department_id" class="form-label">{{ __('lockouts.form.label.department') }}</label>
                <select class="form-control" id="department_id" name="department_id" required>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" {{ $lockout->department_id == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                    @endforeach
                </select>
                @error("department_id")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="sub_department_id" class="form-label">{{ __('lockouts.form.label.sub_department') }}</label>
                <select class="form-control" id="sub_department_id" name="sub_department_id" required>
                    @foreach ($subDepartments as $subDepartment)
                        <option value="{{ $subDepartment->id }}" {{ $lockout->sub_department_id == $subDepartment->id ? 'selected' : '' }}>{{ $subDepartment->name }}</option>
                    @endforeach
                </select>
                @error("sub_department_id")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="location_id" class="form-label">{{ __('lockouts.form.label.lieu_division') }}</label>
                <select class="form-control" id="location_id" name="location_id" required>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" {{ $lockout->location_id == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                    @endforeach
                </select>
                @error("location_id")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md6">
            <input class="btn btn-primary" type="submit" name="valider" value="Enregistrer la copie" >
            <a href="{{ route('lockouts.index', $locale)  }}" class="btn btn-secondary">Annuler</a>
        </div>
    </div>
</form>
