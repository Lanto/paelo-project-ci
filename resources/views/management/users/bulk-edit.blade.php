@extends('layouts.app-bo')
@section('title', __('users.bulk_edit_users'))
@section('content')

<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0 text-white">{{ __('app.Bulk Edit Employees') }}</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.bulkEditStore', ['locale' => $locale]) }}" class="needs-validation" novalidate>
                @csrf
                @if(isset($selected_users))
                    @foreach($selected_users as $user_id)
                        <input type="hidden" name="user_ids[]" value="{{ $user_id }}">
                    @endforeach
                @endif

                <div class="row">
                    {{-- Colonne 1 --}}
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="location_id" class="form-label">{{ __('users.location_division') }}</label>
                            <select class="form-select" id="location_id" name="location_id">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="job_family_id" class="form-label">{{ __('users.job_family') }}</label>
                            <select class="form-select" id="job_family_id" name="job_family_id">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($jobs_family as $job_family)
                                    <option value="{{ $job_family->id }}">{{ $job_family->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="employer_id" class="form-label">{{ __('users.employer') }}</label>
                            <select class="form-select" id="employer_id" name="employer_id" data-contractor-role-id="{{ \App\Models\Role::CONTRACTOR_RESPONSIBLE_ROLE_ID }}" data-required-message="{{ __('users.employer_required_for_contractor_responsible') }}">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($employers as $employer)
                                    <option value="{{ $employer->id }}">{{ $employer->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="team_id" class="form-label">{{ __('users.team') }}</label>
                            <select class="form-select" id="team_id" name="team_id">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="sex" class="form-label">{{ __('users.sex') }}</label>
                            <select class="form-select" id="sex" name="sex">
                                <option value="">{{ __('users.select') }}</option>
                                <option value="0">{{ __('users.male') }}</option>
                                <option value="1">{{ __('users.female') }}</option>
                                <option value="-1">{{ __('app.other') }}</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="job_status" class="form-label">{{ __('users.work_status') }}</label>
                            <select class="form-select" id="job_status" name="job_status">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($job_status as $job_statu)
                                    <option value="{{ $job_statu->id }}">{{ $job_statu->company_id == 1 ? __($job_statu->name) : $job_statu->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="datestop" class="form-label">{{ __('users.stop_date') }}</label>
                            <input type="date" class="form-control" id="datestop" name="datestop">
                        </div>
                    </div>

                    {{-- Colonne 2 --}}
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="department_id" class="form-label">{{ __('users.department') }}</label>
                            <select class="form-select" id="department_id" name="department_id">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="work_id" class="form-label">{{ __('users.job') }}</label>
                            <select class="form-select" id="work_id" name="work_id">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($jobs as $job)
                                    <option value="{{ $job->id }}">{{ $job->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="employe_category_id" class="form-label">{{ __('users.employee_categories') }}</label>
                            <select class="form-select" id="employe_category_id" name="employe_category_id">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($employeeCategories as $employeeCategory)
                                    <option value="{{ $employeeCategory->id }}">{{ $employeeCategory->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="supervisor" class="form-label">{{ __('users.supervisor') }}</label>
                            <select class="form-select ajax-users-select2-multiple" id="supervisor" name="supervisor[]" aria-label="{{ __('users.supervisor') }}" multiple>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="lang" class="form-label">{{ __('users.language') }}</label>
                            <select class="form-select" id="lang" name="lang">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($langues as $langue)
                                    <option value="{{ $langue->id }}">{{ $langue->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="status" class="form-label">{{ __('users.status') }}</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">{{ __('users.select') }}</option>
                                <option value="0">{{ __('users.inactive') }}</option>
                                <option value="1">{{ __('users.active') }}</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="seniority_date" class="form-label">{{ __('users.seniority_date') }}</label>
                            <input type="date" class="form-control" id="seniority_date" name="seniority_date">
                        </div>
                    </div>

                    {{-- Colonne 3 --}}
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="subdepartment_id" class="form-label">{{ __('users.sub_department') }}</label>
                            <select class="form-select" id="subdepartment_id" name="subdepartment_id">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($subdepartments as $subdepartment)
                                    <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="subjob_id" class="form-label">{{ __('menus.sub_postes') }}</label>
                            <select class="form-select" id="subjob_id" name="subjob_id">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($subjobs as $subjob)
                                    <option value="{{ $subjob->id }}">{{ $subjob->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="section_id" class="form-label">{{ __('users.section') }}</label>
                            <select class="form-select" id="section_id" name="section_id">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="port_attach_id" class="form-label">{{ __('users.portofregistry') }}</label>
                            <select class="form-select" id="port_attach_id" name="port_attach_id">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($portofregistrys as $portofregistry)
                                    <option value="{{ $portofregistry->id }}">{{ $portofregistry->port_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="role_id" class="form-label">{{ __('users.role') }}</label>
                            <select class="form-select" id="role_id" name="role_id" onchange="toggleBulkEmployerRequired()">
                                <option value="">{{ __('users.select') }}</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ __('users.'.$role->name) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="datestart" class="form-label">{{ __('users.start_date') }}</label>
                            <input type="date" class="form-control" id="datestart" name="datestart">
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> {{ __('app.Save Changes') }}
                        </button>
                        <a href="{{ route('users.index', ['locale' => $locale, 'is_temporary' => 0]) }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> {{ __('app.Cancel') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleBulkEmployerRequired() {
        const roleSelect = document.getElementById('role_id');
        const employerSelect = document.getElementById('employer_id');

        if (!roleSelect || !employerSelect) {
            return;
        }

        const contractorRoleId = employerSelect.dataset.contractorRoleId || '6';
        const isContractorResponsible = roleSelect.value === contractorRoleId;

        if (isContractorResponsible) {
            employerSelect.setAttribute('required', 'required');
        } else {
            employerSelect.removeAttribute('required');
            employerSelect.setCustomValidity('');
        }
    }

    $(document).ready(function() {
        toggleBulkEmployerRequired();

        $('#role_id').on('change', toggleBulkEmployerRequired);

        $('#datestart, #datestop, #seniority_date').flatpickr({
            dateFormat: "Y-m-d",
            allowInput: true,
            locale: "fr"
        });

        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    });
</script>
@endpush
@endsection
