<div class="tab-pane fade {{ request('tab') === 'competency' ? '' : 'show active' }}" id="pills-account" role="tabpanel" aria-labelledby="pills-account-tab" tabindex="0">
    <div class="card">
        <div class="tab-pane fade show active" id="pills-account" role="tabpanel" aria-labelledby="pills-account-tab" tabindex="0">
            <div class="row">
                <div class="col-lg-6 d-flex align-items-stretch">
                    <div class="card w-100 border position-relative overflow-hidden">
                        <div class="card-body p-4">
                            <h4 class="card-title">Profile</h4>
                            <div class="text-center">
                                <img src="{{ $user->avatar ? Storage::url($user->avatar) : url('assets/images/profile/user-1.jpg') }}" alt="Profile Image" class="img-fluid rounded-circle" width="120" height="120">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card w-100 border position-relative overflow-hidden mb-0">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">{{ __('User Information') }}</h5>
                                <div>                                    
                                    @if($user->status == -10)
                                    <a href="{{ route('users.unlockAccount', ['locale' => $locale, 'user_id' => $user->id]) }}" class="btn btn-success btn-sm">
                                        <i class="ti ti-lock-open"></i> {{ __('Unlock Account') }}
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="py-12">
                            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                                    <div class="max-w-xl">
                                        <section>
                                           
                                            <table class="table table-hover table-sm border-secondary text-nowrap">
                                               
                                                <tbody>
                                                    <!-- Section Informations personnelles -->
                                                    <tr>
                                                        <th colspan="4" class="text-center bg-primary text-white py-2">Informations personnelles</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('app.last_name') }}</td>
                                                        <td class="border-end">{{ $user->lname }}</td>
                                                        <td class="fw-bold text-muted">{{ __('app.first_name') }}</td>
                                                        <td>{{ $user->fname }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('app.username') }}</td>
                                                        <td class="border-end">{{ $user->username }}</td>
                                                        <td class="fw-bold text-muted">{{ __('users.person_id') }}</td>
                                                        <td>{{ $user->person_id }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">Matricule</td>
                                                        <td class="border-end">{{ $user->uid }}</td>
                                                        <td class="fw-bold text-muted">{{ __('users.lang') }}</td>
                                                        <td>{{ $user->LangName }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">Sexe</td>
                                                        <td class="border-end">{{ $user->sex == 0 ? __('users.male') : ($user->sex == 1 ? __('users.female') : __('app.other')) }}</td>
                                                        <td class="fw-bold text-muted">{{ __('users.date_of_birth') }}</td>
                                                        <td>{{ $user->dateofbirth }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('users.corporate_e_mail') }}</td>
                                                        <td class="border-end">{{ $user->email }}</td>
                                                        <td class="fw-bold text-muted">{{ __('users.personal_e_mail') }}</td>
                                                        <td>{{ $user->email2 }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('users.phone_number') }}</td>
                                                        <td class="border-end">{{ $user->phone_number }}</td>
                                                        <td class="fw-bold text-muted">{{ __('users.place_of_birth') }}</td>
                                                        <td>{{ $user->place_of_birth_id && $placeofbirths && $placeofbirths->find($user->place_of_birth_id) ? $placeofbirths->find($user->place_of_birth_id)->name : '' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('users.adress') }}</td>
                                                        <td class="border-end">{{ $user->adress }}</td>
                                                        <td class="fw-bold text-muted">{{ __('users.emergency_contact') }}</td>
                                                        <td>{{ $user->emergency_contact }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('users.emergency_phone_number') }}</td>
                                                        <td class="border-end">{{ $user->emergency_phone_number }}</td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('app.start_date') }}</td>
                                                        <td class="border-end">{{ $user->datestart }}</td>
                                                        <td class="fw-bold text-muted">{{ __('app.stop_date') }}</td>
                                                        <td class="border-end">{{ $user->datestop }}</td>
                                                    </tr>

                                                    <!-- Section Informations professionnelles -->
                                                    <tr>
                                                        <th colspan="4" class="text-center bg-primary text-white py-2">Informations professionnelles</th>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('app.company_id') }}</td>
                                                        @php $company = $user->company_id ? $companies->find($user->company_id) : null; @endphp
                                                        <td class="border-end">{{ $company ? $company['name'] : '' }}</td>
                                                        <td class="fw-bold text-muted">{{ __('app.department') }}</td>
                                                        @php $department = $user->department_id ? $departments->find($user->department_id) : null; @endphp
                                                        <td>{{ $department ? $department['name'] : '' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('app.job') }}</td>
                                                        @php $job = $user->work_id ? $jobs->find($user->work_id) : null; @endphp
                                                        <td class="border-end">{{ $job ? $job['name'] : '' }}</td>
                                                        <td class="fw-bold text-muted">{{ __('users.status') }}</td>
                                                        <td>
                                                            <span class="badge {{ in_array($user->status, \App\Models\User::STATUSES_ACTIVE) ? 'bg-success' : ($user->status == -10 ? 'bg-danger' : 'bg-warning') }}">
                                                                {{ in_array($user->status, \App\Models\User::STATUSES_ACTIVE) ? __('users.active') : ($user->status == -10 ? __('app.blocked') : __('users.inactive')) }}
                                                            </span>
                                                            
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('app.work_status') }}</td>
                                                        <td class="border-end">
                                                            @php
                                                                $jobStatusItem = (isset($job_status) && $user->job_status)
                                                                    ? $job_status->firstWhere('id', $user->job_status)
                                                                    : null;
                                                                $jsLabel = '';
                                                                if ($jobStatusItem) {
                                                                    $jsKey = 'app.' . $jobStatusItem->name;
                                                                    $jsLabel = \Illuminate\Support\Facades\Lang::has($jsKey) ? __($jsKey) : $jobStatusItem->name;
                                                                }
                                                            @endphp
                                                            {{ $jsLabel }}
                                                        </td>
                                                        <td class="fw-bold text-muted"></td>
                                                        <td>
                                                           
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('app.section') }}</td>
                                                        <td class="border-end">
                                                            @php $section = $user->section_id ? $sections->find($user->section_id) : null; @endphp
                                                            {{ $section ? $section['name'] : '' }}</td>
                                                        <td class="fw-bold text-muted">{{ __('app.employer') }}</td>
                                                        <td>
                                                            @php 
                                                                $employers = $user->employer_id 
                                                                    ? $employers->firstWhere('id', $user->employer_id) 
                                                                    : null; 
                                                            @endphp
                                                            {{ $employers?->name ?? '' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('app.team') }}</td>
                                                        <td class="border-end">{{ optional($teams->find($user->team_id))->name ?? '' }}</td>
                                                        <td class="fw-bold text-muted">{{ __('app.location_division') }}</td>
                                                        @php $location = $user->location_id ? $locations->find($user->location_id) : null; @endphp
                                                        <td>{{ $location ? $location['name'] : '' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold text-muted">{{ __('app.employee_categories') }}</td>
                                                        @php 
                                                            $employeeCategory = $user->employee_category_id 
                                                                ? $employeeCategories->firstWhere('id', $user->employee_category_id) 
                                                                : null; 
                                                        @endphp
                                                        <td class="border-end">{{ $employeeCategory?->name ?? '' }}</td>
                                                        
                                                        <td class="fw-bold text-muted">{{ __('app.subdepartment') }}</td>
                                                        <td>
                                                            @php 
                                                                $subdepartment = $user->subdepartment_id 
                                                                    ? $subdepartments->firstWhere('id', $user->subdepartment_id) 
                                                                    : null; 
                                                            @endphp
                                                            {{ $subdepartment?->name ?? '' }}
                                                        </td>
                                                    </tr>
                                                     <tr>
                                                        <td class="fw-bold text-muted">{{ __('app.supervisor') }}</td>
                                                        <td class="border-end">
                                                            @if (isset($user->supervisors))
                                                                @foreach ($user->supervisors as $sup)
                                                                <span class="badge bg-secondary m-1">{{ $sup->fullnames }}</span>
                                                                @endforeach
                                                            @endif
                                                        </td>
                                                        
                                                        <td class="fw-bold text-muted">{{ __('users.job_family') }}</td>
                                                        <td>
                                                            {{ $user->job_family->name ?? '' }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </section>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>