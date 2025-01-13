<form action="{{ route('lockouts.store', $locale) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="equipment_id" class="form-label">{{ __('lockouts.form.label.equipment_id') }}</label>
                <input type="text" class="form-control" id="equipment_id" name="equipment_id" required>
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
                <textarea class="form-control" id="equipment_description" name="equipment_description" rows="3" required></textarea>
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
                <input type="file" class="form-control" id="equipment_image" name="equipment_image" value="" required onchange="previewImage(this)">
                <img id="preview" src="#" alt="Aperçu de l'image" style="display: none; max-width: 200px; margin-top: 10px;">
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
                <input type="text" class="form-control" id="code" name="code" required>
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
                <input type="text" class="form-control" id="version" name="version" required>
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
                <input type="text" class="form-control" id="equipment_location" name="equipment_location" required>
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
                <input type="text" class="form-control" id="title" name="title" required>
                @error("title")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="department_id" class="form-label">{{ __('lockouts.form.label.department') }}</label>
                <select class="form-control" id="department_id" name="department_id" required>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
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
                        <option value="{{ $subDepartment->id }}">{{ $subDepartment->name }}</option>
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
                <label for="location_id" class="form-label">{{ __('lockouts.form.label.location') }}</label>
                <select class="form-control" id="location_id" name="location_id" required>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}">{{ $location->name }}</option>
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
            <input class="btn btn-primary" type="submit" name="valider" value="Valider" >
            <a href="{{ route('lockouts.index', $locale)  }}" class="btn btn-secondary">Annuler</a>
        </div>
    </div>
</form>

<script>
    console.log('we are here');
    function previewImage(input) {
        console.log('we are here', input);
        const $preview = $('#preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $preview.attr('src', e.target.result)
                       .show();
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            $preview.attr('src', '#')
                   .hide();
        }
    }
</script>
