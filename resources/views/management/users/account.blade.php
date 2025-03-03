<div class="tab-pane fade show active" id="pills-account" role="tabpanel" aria-labelledby="pills-account-tab" tabindex="0">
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
                        <div class="py-12">
                            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                                    <div class="max-w-xl">
                                        <section>
                                            <header>
                                                <h2 class="text-lg font-medium text-gray-900">{{ __('Profile Information') }}</h2>
                                                <p class="mt-1 text-sm text-gray-600">{{ __("Update your account's profile information and email address.") }}</p>
                                            </header>
                                            <table class="table table-bordered">
                                               
                                                <tbody>
                                                    <!-- Section Informations personnelles -->
                                                    <tr>
                                                        <th colspan="4" class="text-center bg-light">Informations personnelles</th>
                                                    </tr>
                                                    <tr>
                                                        <td>UID</td>
                                                        <td>{{ $user->uid }}</td>
                                                        <td>{{ __('app.first_name') }}</td>
                                                        <td>{{ $user->fname }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('app.last_name') }}</td>
                                                        <td>{{ $user->lname }}</td>
                                                        <td>NAS</td>
                                                        <td>{{ $user->nas }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Sexe</td>
                                                        <td>{{ $user->sex }}</td>
                                                        <td>{{ __('users.date_of_birth') }}</td>
                                                        <td>{{ $user->dateofbirth }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('users.personal_e_mail') }}</td>
                                                        <td>{{ $user->email }}</td>
                                                        <td>{{ __('users.phone_number') }}</td>
                                                        <td>{{ $user->phone_number }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('users.place_of_birth') }}</td>
                                                        <td>{{ $user->place_of_birth_id ? $placeofbirths->find($user->place_of_birth_id)->name : '' }}</td>
                                                        <td>{{ __('users.adress') }}</td>
                                                        <td>{{ $user->adress }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('users.emergency_contact') }}</td>
                                                        <td>{{ $user->emergency_contact }}</td>
                                                        <td>{{ __('users.emergency_phone_number') }}</td>
                                                        <td>{{ $user->emergency_phone_number }}</td>
                                                    </tr>

                                                    <!-- Section Informations professionnelles -->
                                                    <tr>
                                                        <th colspan="4" class="text-center bg-light">Informations professionnelles</th>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('app.company_id') }}</td>
                                                        <td>{{ $user->company_id ? $companies->find($user->company_id)->name : '' }}</td>
                                                        <td>{{ __('app.department') }}</td>
                                                        <td>{{ $user->department_id && $departments->find($user->department_id) ? $departments->find($user->department_id)->name : '' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('users.work_id') }}</td>
                                                        <td>{{ $user->work_id ? $jobs->find($user->work_id)->name : '' }}</td>
                                                        <td>{{ __('users.status') }}</td>
                                                        <td>{{ $user->status }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('users.job_status') }}</td>
                                                        <td>{{ $user->job_status }}</td>
                                                        <td>{{ __('users.start_date') }}</td>
                                                        <td>{{ $user->datestart }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('users.stop_date') }}</td>
                                                        <td>{{ $user->datestop }}</td>
                                                        <td>{{ __('users.section') }}</td>
                                                        <td>{{ $user->section_id ? $sections->find($user->section_id)->name : '' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('users.team') }}</td>
                                                        <td>{{ $user->team_id ? $teams->find($user->team_id)->name : '' }}</td>
                                                        <td>{{ __('users.location_division') }}</td>
                                                        <td>{{ $user->location_id ? $locations->find($user->location_id)->name : '' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('users.employee_categories') }}</td>
                                                        <td>{{ $user->employe_category_id ? $employeeCategories->find($user->employe_category_id)->name : '' }}</td>
                                                        <td>{{ __('users.requisition_s_adminnistrator') }}</td>
                                                        <td>{{ $user->is_adminreq }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>{{ __('users.date_create') }}</td>
                                                        <td>{{ $user->created_at }}</td>
                                                        <td>{{ __('users.date_modify') }}</td>
                                                        <td>{{ $user->updated_at }}</td>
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