

    @if ($lockout->status == 'writed')
        @if ($user_verifiers->count() > 0)
            <form action="{{ route('lockout_verifications.store', [$locale, 'lockout' => $lockout]) }}" method="POST">
                @csrf
                <div class="row border py-3 mb-3">
                    <div class="col-12 mb-2">
                        <h5 class="fw-bold">{{ __('lockouts.form.label.verified_section_title') ?? 'Vérification de la fiche' }}</h5>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="verified_by" class="form-label">{{ __('lockouts.form.label.verified_by') }}</label>
                            <select name="verified_by" id="verified_by" class="form-control" required>
                                @foreach ($user_verifiers as $user_verifier)
                                    <option value="{{ $user_verifier->id }}">{{ $user_verifier->fname }} {{ $user_verifier->lname }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="verified_at" class="form-label">{{ __('lockouts.form.label.verified_at') }}</label>
                            <input type="date" class="form-control" id="verified_at" name="verified_at" value="{{ old('verified_at', now()->format('Y-m-d')) }}" required>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">{{ __('app.button.add') }}</button>
                    </div>
                </div>
            </form>
        @else
            @if ($lockout_verifications->count() == 0)
                <div class="col-12 mb-2">
                    <div class="alert alert-success d-flex align-items-center" role="alert">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <span>
                            Vous n'avez pas d'utilisateur désigné pour vérifier la fiche.
                        </span>
                    </div>
                </div>
            @else
                <div class="col-12 mb-2">
                    <div class="alert alert-success d-flex align-items-center" role="alert">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <span>
                            Tous les utilisateurs vérificateurs de fiche on verifié cette fiche de cadenassage
                        </span>
                    </div>
                </div>
            @endif
        @endif
    @endif

    @if ($lockout->status == 'verified' && $user_verifiers->count() > 0)
        <form action="{{ route('lockout_verifications.store', [$locale, 'lockout' => $lockout]) }}" method="POST">
            @csrf
            <div class="row border py-3 mb-3">
                <div class="col-12 mb-2">
                    <h5 class="fw-bold">{{ __('lockouts.form.label.add_verifier_section_title') }}</h5>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="add_verified_by" class="form-label">{{ __('lockouts.form.label.verified_by') }}</label>
                        <select name="verified_by" id="add_verified_by" class="form-control" required>
                            @foreach ($user_verifiers as $user_verifier)
                                <option value="{{ $user_verifier->id }}">{{ $user_verifier->fname }} {{ $user_verifier->lname }}</option>
                            @endforeach
                        </select>
                        @error('verified_by')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="add_verified_at" class="form-label">{{ __('lockouts.form.label.verified_at') }}</label>
                        <input type="date" class="form-control" id="add_verified_at" name="verified_at" value="{{ old('verified_at', now()->format('Y-m-d')) }}" required>
                        @error('verified_at')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">{{ __('app.button.add') }}</button>
                </div>
            </div>
        </form>
    @endif

    @if ($lockout->status == 'verified' && $user_approvers->count() > 0)
        <form action="{{ route('lockouts.configure.approve', [$locale, 'lockout' => $lockout]) }}" method="POST">
            @csrf
            <div class="row border py-3 mb-3">
                <div class="col-12 mb-2">
                    <h5 class="fw-bold">{{ __('lockouts.form.label.approved_section_title') }}</h5>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="approved_by" class="form-label">{{ __('lockouts.form.label.approved_by') }}</label>
                        <select name="approved_by" id="approved_by" class="form-control" required>
                            @foreach ($user_approvers as $user_approver)
                                <option value="{{ $user_approver->id }}">{{ $user_approver->fname }} {{ $user_approver->lname }}</option>
                            @endforeach
                        </select>
                        @error('approved_by')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="approved_at" class="form-label">{{ __('lockouts.form.label.approved_at') }}</label>
                        <input type="date" class="form-control" id="approved_at" name="approved_at" value="{{ old('approved_at', now()->format('Y-m-d')) }}" required>
                        @error('approved_at')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success">{{ __('lockouts.form.button.approve') }}</button>
                </div>
            </div>
        </form>
    @endif

<form action="{{ route('lockouts.update.header', [$locale, 'lockout' => $lockout]) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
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
                <label for="version" class="form-label">{{ __('lockouts.form.label.version') }}</label>
                <input type="text" class="form-control" id="version" name="version" value="{{ $lockout->version }}" required>
                @error("version")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>  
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
                <label for="equipment_location" class="form-label">{{ __('lockouts.form.label.equipment_location') }}</label>
                <input type="text" class="form-control" id="equipment_location" name="equipment_location" value="{{ $lockout->equipment_location }}" required>
                @error("equipment_location")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
        {{-- form input for status --}}
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="status" class="form-label">{{ __('lockouts.table.status') }}</label>
                <select class="form-control" id="status" name="status" required {{ in_array($lockout->status, ['writed', 'verified', 'approved']) ? 'disabled' : '' }}>
                    @if ($lockout->status == 'draft')
                        <option value="draft" {{ $lockout->status == 'draft' ? 'selected' : '' }}>{{ __('lockouts.status.draft') }}</option>
                        <option value="writed" {{ $lockout->status == 'writed' ? 'selected' : '' }}>{{ __('lockouts.status.writed') }}</option>
                    @else
                        <option value="draft" {{ $lockout->status == 'draft' ? 'selected' : '' }}>{{ __('lockouts.status.draft') }}</option>
                        <option value="writed" {{ $lockout->status == 'writed' ? 'selected' : '' }}>{{ __('lockouts.status.writed') }}</option>
                        <option value="in_verification" {{ $lockout->status == 'in_verification' ? 'selected' : '' }}>{{ __('lockouts.status.in_verification') }}</option>
                        <option value="verified" {{ $lockout->status == 'verified' ? 'selected' : '' }}>{{ __('lockouts.status.verified') }}</option>
                        <option value="approved" {{ $lockout->status == 'approved' ? 'selected' : '' }}>{{ __('lockouts.status.approved') }}</option>
                    @endif
                </select>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="equipment_image">{{ __('lockouts.form.label.equipment_image') }}</label>
                <input type="file" class="form-control" id="equipment_image" name="equipment_image" value="{{ $lockout->equipment_image_filepath }}">
                @if ($lockout->equipment_image)
                    <img src="{{ $lockout->equipment_image_filepath }}" alt="Image actuelle" class="img-thumbnail" style="max-width: 50px;">
                @endif
                @error("equipment_image")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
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
                <label for="department_id" class="form-label">{{ __('lockouts.form.label.department') }}</label>
                <select class="form-control" id="department_id" name="department_id" required>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" {{ $department->id == $lockout->department_id ? 'selected' : '' }}>{{ $department->name }}</option>
                    @endforeach
                </select>
                @error("department_id")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="sub_department_id" class="form-label">{{ __('lockouts.form.label.sub_department') }}</label>
                <select class="form-control" id="sub_department_id" name="sub_department_id" required>
                    @foreach ($subDepartments as $subDepartment)
                        <option value="{{ $subDepartment->id }}" {{ $subDepartment->id == $lockout->sub_department_id ? 'selected' : '' }}>{{ $subDepartment->name }}</option>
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
                        <option value="{{ $location->id }}" {{ $location->id == $lockout->location_id ? 'selected' : '' }}>{{ $location->name }}</option>
                    @endforeach
                </select>
                @error("location_id")
                <div>{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-6"></div>
        <div class="col-6"></div>
    </div>

    <div class="row">
        <div class="col-md6">
            <input class="btn btn-primary" type="submit" name="valider" value="Valider" >
        </div>
    </div>
</form>
