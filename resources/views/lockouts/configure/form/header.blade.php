<div class="row py-3">
    <form method="POST" action="{{ route('lockouts.update', [$locale, $lockout->id]) }}">
        @csrf
        @method('PUT')
        
        @if(in_array($lockout->status, ['draft', 'writed']))
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="equipment_id" class="form-label">{{ __('lockouts.table.equipment_id') }}</label>
                    <input type="text" class="form-control" id="equipment_id" name="equipment_id" value="{{ old('equipment_id', $lockout->equipment_id) }}" maxlength="255">
                    @error('equipment_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="equipment_description" class="form-label">{{ __('lockouts.table.equipment_description') }}</label>
                    <input type="text" class="form-control" id="equipment_description" name="equipment_description" value="{{ old('equipment_description', $lockout->equipment_description) }}" maxlength="255">
                    @error('equipment_description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="equipment_location" class="form-label">{{ __('lockouts.table.equipment_location') }}</label>
                    <input type="text" class="form-control" id="equipment_location" name="equipment_location" value="{{ old('equipment_location', $lockout->equipment_location) }}" maxlength="255">
                    @error('equipment_location')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">{{ __('lockouts.table.title') }}</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $lockout->title) }}" maxlength="255">
                    @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif

        @if(in_array($lockout->status, ['verified', 'writed']))
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="verification_user" class="form-label">
                        {{ $lockout->status === 'verified' ? __('lockouts.add_verifier') : __('lockouts.verified_by') }}
                    </label>
                    <select class="form-select" name="verification_user" id="verification_user">
                        <option value="">{{ __('lockouts.select_user') }}</option>
                        @foreach($verifiers as $verifier)
                            <option value="{{ $verifier->id }}" {{ old('verification_user') == $verifier->id ? 'selected' : '' }}>
                                {{ $verifier->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('verification_user')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="verification_date" class="form-label">{{ __('lockouts.verification_date') }}</label>
                    <input type="date" class="form-control" id="verification_date" name="verification_date" value="{{ old('verification_date') }}" max="{{ date('Y-m-d') }}">
                    @error('verification_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            @if($lockout->status === 'verified' && !$lockout->approved_by)
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="approval_user" class="form-label">{{ __('lockouts.add_approver') }}</label>
                        <select class="form-select" name="approval_user" id="approval_user">
                            <option value="">{{ __('lockouts.select_user') }}</option>
                            @foreach($approvers as $approver)
                                <option value="{{ $approver->id }}" {{ old('approval_user') == $approver->id ? 'selected' : '' }}>
                                    {{ $approver->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('approval_user')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="approval_date" class="form-label">{{ __('lockouts.approval_date') }}</label>
                        <input type="date" class="form-control" id="approval_date" name="approval_date" value="{{ old('approval_date') }}" max="{{ date('Y-m-d') }}">
                        @error('approval_date')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            @else
                <div class="col-md-6"></div>
            @endif
        @else
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="status" class="form-label">{{ __('lockouts.table.status') }}</label>
                    <select class="form-select" name="status" id="status" {{ isset($current_route) && $current_route === 'create' ? 'disabled' : '' }}>
                        @foreach($statuses as $status => $label)
                            <option value="{{ $status }}" {{ old('status', $lockout->status) == $status ? 'selected' : '' }}>
                                {{ __("lockouts.status.$label") }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif

        @if(in_array($lockout->status, ['draft', 'writed']))
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="location" class="form-label">{{ __('lockouts.table.location') }}</label>
                    <select class="form-select" name="location_id" id="location">
                        <option value="">{{ __('lockouts.select_location') }}</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" {{ old('location', $lockout->location_id) == $location->id ? 'selected' : '' }}>
                                {{ $location->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('location')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="department" class="form-label">{{ __('lockouts.table.department') }}</label>
                    <select class="form-select" name="department_id" id="department">
                        <option value="">{{ __('app.select_department') }}</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department', $lockout->department_id) == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="sub_department" class="form-label">{{ __('lockouts.table.sub_department') }}</label>
                    <select class="form-select" name="sub_department_id" id="sub_department">
                        <option value="">{{ __('app.select_subdepartment') }}</option>
                        @foreach($subDepartments as $subDepartment)
                            <option value="{{ $subDepartment->id }}" {{ old('sub_department', $lockout->sub_department_id) == $subDepartment->id ? 'selected' : '' }}>
                                {{ $subDepartment->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('sub_department')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif

        <div class="col-12 text-center">
            <button type="submit" class="btn btn-primary">{{ __('app.submit') }}</button>
        </div>
    </form>
</div>