@extends('layouts.app-bo')
@section('title', __('users.user'))
@section('content')

<div class="main-content container-fluid">
  <div class="page-title text-left">
    <h3>{{ $user->id }}</h3>
  </div>
  <div class="card">
    <ul class="nav nav-pills user-profile-tab" id="pills-tab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link position-relative rounded-0 active d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-account-tab" data-bs-toggle="pill" data-bs-target="#pills-account" type="button" role="tab" aria-controls="pills-account" aria-selected="true">
          <i class="ti ti-user-circle me-2 fs-6"></i>
          <span class="d-none d-md-block">Account</span>
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-notifications-tab" data-bs-toggle="pill" data-bs-target="#pills-notifications" type="button" role="tab" aria-controls="pills-notifications" aria-selected="false">
          <i class="ti ti-bell me-2 fs-6"></i>
          <span class="d-none d-md-block">Training</span>
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-bills-tab" data-bs-toggle="pill" data-bs-target="#pills-bills" type="button" role="tab" aria-controls="pills-bills" aria-selected="false">
          <i class="ti ti-article me-2 fs-6"></i>
          <span class="d-none d-md-block">Competancy Cards</span>
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-security-tab" data-bs-toggle="pill" data-bs-target="#pills-security" type="button" role="tab" aria-controls="pills-security" aria-selected="false">
          <i class="ti ti-lock me-2 fs-6"></i>
          <span class="d-none d-md-block">Security</span>
        </button>
      </li>
    </ul>
    <div class="card-body">
      <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-account" role="tabpanel" aria-labelledby="pills-account-tab" tabindex="0">
          <div class="card">
            <div class="tab-pane fade show active" id="pills-account" role="tabpanel" aria-labelledby="pills-account-tab" tabindex="0">
              <div class="row">
                <div class="col-lg-6 d-flex align-items-stretch">
                  <div class="card w-100 border position-relative overflow-hidden">
                    <div class="card-body p-4">
                      <h4 class="card-title">Profile</h4>
                      <div class="text-center">
                        <img src="{{ $user->avatar ? asset('/' . $user->avatar) : url('assets/images/profile/user-1.jpg') }}" alt="Profile Image" class="img-fluid rounded-circle" width="120" height="120">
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
                                <thead>
                                  <tr>
                                    <th>Clé</th>
                                    <th>Valeur</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <tr>
                                    <td>UID</td>
                                    <td>{{ $user->uid }}</td>
                                  </tr>
                                  <tr>
                                    <td>Prénom</td>
                                    <td>{{ $user->fname }}</td>
                                  </tr>
                                  <tr>
                                    <td>Nom</td>
                                    <td>{{ $user->lname }}</td>
                                  </tr>
                                  <tr>
                                    <td>Nom d'utilisateur</td>
                                    <td>{{ $user->username }}</td>
                                  </tr>

                                  <tr>
                                    <td>Nom complet</td>
                                    <td>{{ $user->name }}</td>
                                  </tr>
                                  <tr>
                                    <td>ID Personne</td>
                                    <td>{{ $user->person_id }}</td>
                                  </tr>
                                  <tr>
                                    <td>Référence</td>
                                    <td>{{ $user->ref }}</td>
                                  </tr>
                                  <tr>
                                    <td>Langue</td>
                                    <td>{{ $user->lang ? optional($langues->find($user->lang))->name : 'N/A' }}</td>
                                  </tr>
                                  <tr>
                                    <td>Email</td>
                                    <td>{{ $user->email }}</td>
                                  </tr>
                                  <tr>
                                    <td>Email 2</td>
                                    <td>{{ $user->email2 }}</td>
                                  </tr>
                                  <tr>
                                    <td>Entreprise</td>
                                    <td>{{ $user->company_id ? $companies->find($user->company_id)->name : '' }}</td>
                                  </tr>
                                  <tr>
                                    <td>Département</td>
{{--                                    <td>{{ $user->department_id ? $departments->find($user->department_id)->name : '' }}</td>--}}
                                  </tr>
                                  <tr>
                                    <td>Date de début</td>
                                    <td>{{ $user->datestart }}</td>
                                  </tr>
                                  <tr>
                                    <td>Date de fin</td>
                                    <td>{{ $user->datestop }}</td>
                                  </tr>
                                  <tr>
                                    <td>Lieu de travail</td>
                                    <td>{{ $user->work_id ? $jobs->find($user->work_id)->name : '' }}</td>
                                  </tr>
                                  <tr>
                                    <td>NAS</td>
                                    <td>{{ $user->nas }}</td>
                                  </tr>
                                  <tr>
                                    <td>Sexe</td>
                                    <td>{{ $user->sex }}</td>
                                  </tr>
                                  <tr>
                                    <td>Minorité</td>
                                    <td>{{ $user->minority }}</td>
                                  </tr>
                                  <tr>
                                    <td>Sous-département</td>
                                    <td>{{ $user->subdepartment_id ? $subdepartments->find($user->subdepartment_id)->name : '' }}</td>
                                  </tr>
                                  <tr>
                                    <td>Employeur</td>
                                    <td>{{ $user->employer_id ? $employers->find($user->employer_id)->name : '' }}</td>
                                  </tr>
                                  <tr>
                                    <td>Statut</td>
                                    <td>{{ $user->status }}</td>
                                  </tr>
                                  <tr>
                                    <td>Lieu</td>
                                    <td>{{ $user->location_id ? $locations->find($user->location_id)->name : '' }}</td>
                                  </tr>
                                  <tr>
                                    <td>Statut du poste</td>
                                    <td>{{ $user->job_status }}</td>
                                  </tr>
                                  <tr>
                                    <td>Section</td>
                                    <td>{{ $user->section_id ? $sections->find($user->section_id)->name : '' }}</td>
                                  </tr>
                                  <tr>
                                    <td>Date de naissance</td>
                                    <td>{{ $user->dateofbirth }}</td>
                                  </tr>
                                  <tr>
                                    <td>Catégorie d'employé</td>
                                    <td>{{ $user->employe_category_id ? $employeeCategories->find($user->employe_category_id)->name : '' }}</td>
                                  </tr>
                                  <tr>
                                    <td>Lieu de naissance</td>
                                    <td>{{ $user->place_of_birth_id ? $placeofbirths->find($user->place_of_birth_id)->name : '' }}</td>
                                  </tr>
                                  <tr>
                                    <td>Port de rattachement</td>
                                    <td>{{ $user->port_attach_id ? $portofregistrys->find($user->port_attach_id)->name : '' }}</td>
                                  </tr>
                                  <tr>
                                    <td>Adresse</td>
                                    <td>{{ $user->adress }}</td>
                                  </tr>
                                  <tr>
                                    <td>Numéro de téléphone</td>
                                    <td>{{ $user->phone_number }}</td>
                                  </tr>
                                  <tr>
                                    <td>Contact d'urgence</td>
                                    <td>{{ $user->emergency_contact }}</td>
                                  </tr>
                                  <tr>
                                    <td>Numéro de téléphone d'urgence</td>
                                    <td>{{ $user->emergency_phone_number }}</td>
                                  </tr>
                                  <tr>
                                    <td>Réponse au verrouillage</td>
                                    <td>{{ $user->is_lockout_resp }}</td>
                                  </tr>
                                  <tr>
                                    <td>Requêtes administratives</td>
                                    <td>{{ $user->is_adminreq }}</td>
                                  </tr>
                                  <tr>
                                    <td>Responsable des procédures</td>
                                    <td>{{ $user->is_procedure_resp }}</td>
                                  </tr>
                                  <tr>
                                    <td>Équipe</td>
                                    <td>{{ $user->team_id ? $teams->find($user->team_id)->name : '' }}</td>
                                  </tr>
                                  <tr>
                                    <td>Date de création</td>
                                    <td>{{ $user->created_at }}</td>
                                  </tr>
                                  <tr>
                                    <td>Dernière mise à jour</td>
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
        <div class="tab-pane fade" id="pills-notifications" role="tabpanel" aria-labelledby="pills-notifications-tab" tabindex="0">
          <div class="row justify-content-center">
            <div class="main-content container-fluid">
              <section class="section">
                <div class="card">
                  <div class="main-content container-fluid">
                    <div class="d-md-flex align-items-center justify-content-between">
                      <div class="mb-4 mb-md-0">
                        <div class="card">
                          <div class="card-body">
                            <h4 class="mb-4 card-title">{{ __('app.jump_to') }}</h4>
                            <div class="row gap-2">
                              <div class="col-md-4">
                                <a href="#online_training_and_evaluation" class="btn d-flex bg-success-subtle w-100 d-block text-success ">
                                  {{ __('menus.online_training_and_evaluation') }}
                                  <span class="badge ms-auto text-bg-success">{{ count($training_1) }}</span>
                                </a>
                              </div>
                              <div class="col-md-4">
                                <a href="#inspection_of_equipment_in_3d" class="btn d-flex bg-primary-subtle w-100 d-block text-primary ">
                                  {{ __('menus.inspection_of_equipment_in_3d') }}
                                  <span class="badge ms-auto text-bg-primary">{{ count($training_6) }}</span>
                                </a>
                              </div>
                              <div class="col-md-3">
                                <a href="#form" class="btn d-flex bg-secondary-subtle w-100 d-block text-secondary ">
                                  {{ __('menus.form') }}
                                  <span class="badge ms-auto text-bg-secondary">{{ count($forms_7) }}</span>
                                </a>
                              </div>
                              <div class="col-md-4">
                                <a href="#online_reading_procedures" class="btn d-flex bg-info-subtle w-100 d-block text-info ">
                                  {{ __('menus.online_reading_procedures') }}
                                  <span class="badge ms-auto text-bg-info">{{ count($training_2) }}</span>
                                </a>
                              </div>
                              <div class="col-md-4">
                                <a href="#interactive_survey" class="btn d-flex bg-danger-subtle w-100 d-block text-danger ">
                                  {{ __('menus.interactive_survey') }}
                                  <span class="badge ms-auto text-bg-danger">{{ count($training_4) }}</span>
                                </a>
                              </div>
                              <div class="col-md-3">
                                <a href="#reports" class="btn d-flex bg-info-subtle w-100 d-block text-info ">
                                  {{ __('menus.reports') }}
                                  <span class="badge ms-auto text-bg-info">{{ count($reports) }}</span>
                                </a>
                              </div>
                              <div class="col-md-4">
                                <a href="#interactive_apprentice_booklet" class="btn d-flex bg-warning-subtle w-100 d-block text-warning ">
                                  {{ __('menus.interactive_apprentice_booklet') }}
                                  <span class="badge ms-auto text-bg-warning">{{ count($training_3) }}</span>
                                </a>
                              </div>
                              <div class="col-md-4">
                                <a href="#personal_survey" class="btn d-flex bg-primary-subtle w-100 d-block text-primary ">
                                  {{ __('menus.personal_survey') }}
                                  <span class="badge ms-auto text-bg-primary">{{ count($training_5) }}</span>
                                </a>
                              </div>
                              <div class="col-md-3">
                                <a href="#work_card" class="btn d-flex bg-success-subtle w-100 d-block text-success ">
                                  {{ __('menus.work_card') }}
                                  <span class="badge ms-auto text-bg-success">{{ count($forms_9) }}</span>
                                </a>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="mb-4 mb-md-0">
                        <h4 class="fs-6 mb-0">&nbsp;&nbsp;&nbsp;</h4>
                      </div>
                      <div class="mb-4 mb-md-0">
                        <div class="card">
                          <div class="card-body">
                            <h4 class="mb-4 card-title">{{ __('app.legend') }}</h4>
                            <div class="row gap-2">
                              <div class="col-md-12">
                                <button type="button" class="btn d-flex bg-danger-subtle w-100 d-block text-danger ">
                                  {{ __('app.disable_training') }}
                                  <span class="badge ms-auto text-bg-danger">{{ $count_disable_training }}</span>
                                </button>
                              </div>
                              <div class="col-md-12">
                                <button type="button" class="btn d-flex btn-outline-light w-100 d-block text-dark ">
                                  {{ __('app.paid_training') }}
                                  <span class="badge ms-auto text-bg-dark">{{ $count_paid_training }}</span>
                                </button>
                              </div>
                              <div class="col-md-12">
                                <button type="button" class="btn d-flex bg-success-subtle w-100 d-block text-success ">
                                  {{ __('app.immutable_training') }}
                                  <span class="badge ms-auto text-bg-success">{{ $count_immutable_training }}</span>
                                </button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    @php
                    $color_disable_training = "--bs-table-bg: pink;";
                    $color_paid_training = "";
                    $color_immutable_training = "--bs-table-bg: #c5fcc8;";
                    @endphp
                    <section class="section">
                      <!-- online_training_and_evaluation -->
                      @php
                      $category_id = 1;
                      $training_name = "online_training_and_evaluation";
                      $training_iconify_icon = "healthicons:i-training-class-outline";
                      $trainings = $training_1;
                      $training_button_create = "create";
                      @endphp
                      @include("training.list")

                      <!-- online_reading_procedures -->
                      @php
                      $category_id = 2;
                      $training_name = "online_reading_procedures";
                      $training_iconify_icon = "ant-design:delivered-procedure-outlined";
                      $trainings = $training_2;
                      $training_button_create = "add_a_new_procedure";
                      @endphp
                      @include("training.list")
                      @include("training.modal-choose-procedure-type")

                      <!-- interactive_apprentice_booklet -->
                      @php
                      $category_id = 3;
                      $training_name = "interactive_apprentice_booklet";
                      $training_iconify_icon = "lucide:notebook";
                      $trainings = $training_3;
                      $training_button_create = "create";
                      @endphp
                      @include("training.list")

                      <!-- interactive_survey -->
                      @php
                      $category_id = 4;
                      $training_name = "interactive_survey";
                      $training_iconify_icon = "fluent-mdl2:survey-questions";
                      $trainings = $training_4;
                      $training_button_create = "create";
                      @endphp
                      @include("training.list")

                      <!-- personal_survey -->
                      @php
                      $category_id = 5;
                      $training_name = "personal_survey";
                      $training_iconify_icon = "wpf:survey";
                      $trainings = $training_5;
                      $training_button_create = "create";
                      @endphp
                      @include("training.list")

                      <!-- inspection_of_equipment_in_3d -->
                      @php
                      $category_id = 6;
                      $training_name = "inspection_of_equipment_in_3d";
                      $training_iconify_icon = "tdesign:map-3d";
                      $trainings = $training_6;
                      $training_button_create = "create";
                      @endphp
                      @include("training.list")

                      <!-- form -->
                      @php
                      $category_id = 7;
                      $training_name = "form";
                      $training_iconify_icon = "fluent:notepad-edit-16-regular";
                      $forms = $forms_7;
                      $training_button_create = "create";
                      @endphp
                      @include("training.form-list")

                      <!-- reports -->
                      @php
                      $category_id = 8;
                      $training_name = "reports";
                      $training_iconify_icon = "mdi:report-multiple";
                      $reports = $reports;
                      $training_button_create = "create";
                      @endphp
                      @include("training.report-list")

                      <!-- work_card -->
                      @php
                      $category_id = 9;
                      $training_name = "work_card";
                      $training_iconify_icon = "entypo:v-card";
                      $forms = $forms_9;
                      $training_button_create = "create";
                      @endphp
                      @include("training.form-list")
                    </section>
                  </div>
                </div>
              </section>
            </div>

          </div>



        </div>
      </div>
      <div class="tab-pane fade" id="pills-bills" role="tabpanel" aria-labelledby="pills-bills-tab" tabindex="0">
        <div class="row justify-content-center">
          <div class="col-lg-9">
            <div class="card border shadow-none">
              <div class="card-body p-4">
                <h4 class="card-title mb-3">Billing Information</h4>
                <form>
                  <div class="row">
                    <div class="col-lg-6">
                      <div class="mb-3">
                        <label for="exampleInputtext6" class="form-label">Business
                          Name*</label>
                        <input type="text" class="form-control" id="exampleInputtext6" placeholder="Visitor Analytics">
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputtext7" class="form-label">Business
                          Address*</label>
                        <input type="text" class="form-control" id="exampleInputtext7" placeholder="">
                      </div>
                      <div>
                        <label for="exampleInputtext8" class="form-label">First Name*</label>
                        <input type="text" class="form-control" id="exampleInputtext8" placeholder="">
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="mb-3">
                        <label for="exampleInputtext9" class="form-label">Business
                          Sector*</label>
                        <input type="text" class="form-control" id="exampleInputtext9" placeholder="Arts, Media & Entertainment">
                      </div>
                      <div class="mb-3">
                        <label for="exampleInputtext10" class="form-label">Country*</label>
                        <input type="text" class="form-control" id="exampleInputtext10" placeholder="Romania">
                      </div>
                      <div>
                        <label for="exampleInputtext11" class="form-label">Last Name*</label>
                        <input type="text" class="form-control" id="exampleInputtext11" placeholder="">
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="col-lg-9">
            <div class="card border shadow-none">
              <div class="card-body p-4">
                <h4 class="card-title">Current Plan : <span class="text-success">Executive</span>
                </h4>
                <p class="card-subtitle">Thanks for being a premium member and supporting our development.</p>
                <div class="d-flex align-items-center justify-content-between mt-7 mb-3">
                  <div class="d-flex align-items-center gap-3">
                    <div class="text-bg-light rounded-1 p-6 d-flex align-items-center justify-content-center">
                      <i class="ti ti-package text-dark d-block fs-7" width="22" height="22"></i>
                    </div>
                    <div>
                      <p class="mb-0">Current Plan</p>
                      <h5 class="fs-4 fw-semibold">750.000 Monthly Visits</h5>
                    </div>
                  </div>
                  <a class="text-dark fs-6 d-flex align-items-center justify-content-center bg-transparent p-2 fs-4 rounded-circle" href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Add">
                    <i class="ti ti-circle-plus"></i>
                  </a>
                </div>
                <div class="d-flex align-items-center gap-3">
                  <button class="btn btn-primary">Change Plan</button>
                  <button class="btn bg-danger-subtle text-danger">Reset Plan</button>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-9">
            <div class="card border shadow-none">
              <div class="card-body p-4">
                <h4 class="card-title">Payment Method</h4>
                <p class="card-subtitle">On 26 December, 2023</p>
                <div class="d-flex align-items-center justify-content-between mt-7">
                  <div class="d-flex align-items-center gap-3">
                    <div class="text-bg-light rounded-1 p-6 d-flex align-items-center justify-content-center">
                      <i class="ti ti-credit-card text-dark d-block fs-7" width="22" height="22"></i>
                    </div>
                    <div>
                      <h5 class="fs-4 fw-semibold">Visa</h5>
                      <p class="mb-0 text-dark">*****2102</p>
                    </div>
                  </div>
                  <a class="text-dark fs-6 d-flex align-items-center justify-content-center bg-transparent p-2 fs-4 rounded-circle" href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit">
                    <i class="ti ti-pencil-minus"></i>
                  </a>
                </div>
                <p class="my-2">If you updated your payment method, it will only be dislpayed here after your
                  next billing cycle.</p>
                <div class="d-flex align-items-center gap-3">
                  <button class="btn bg-danger-subtle text-danger">Cancel Subscription</button>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="d-flex align-items-center justify-content-end gap-6">
              <button class="btn btn-primary">Save</button>
              <button class="btn bg-danger-subtle text-danger">Cancel</button>
            </div>
          </div>
        </div>
      </div>
      <div class="tab-pane fade" id="pills-security" role="tabpanel" aria-labelledby="pills-security-tab" tabindex="0">
        <div class="row">
          <div class="col-lg-8">
            <div class="card border shadow-none">
              <div class="card-body p-4">
                <h4 class="card-title mb-3">Two-factor Authentication</h4>
                <div class="d-flex align-items-center justify-content-between pb-7">
                  <p class="card-subtitle mb-0">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Corporis sapiente
                    sunt earum officiis laboriosam ut.</p>
                  <button class="btn btn-primary">Enable</button>
                </div>
                <div class="d-flex align-items-center justify-content-between py-3 border-top">
                  <div>
                    <h5 class="fs-4 fw-semibold mb-0">Authentication App</h5>
                    <p class="mb-0">Google auth app</p>
                  </div>
                  <button class="btn bg-primary-subtle text-primary">Setup</button>
                </div>
                <div class="d-flex align-items-center justify-content-between py-3 border-top">
                  <div>
                    <h5 class="fs-4 fw-semibold mb-0">Another e-mail</h5>
                    <p class="mb-0">E-mail to send verification link</p>
                  </div>
                  <button class="btn bg-primary-subtle text-primary">Setup</button>
                </div>
                <div class="d-flex align-items-center justify-content-between py-3 border-top">
                  <div>
                    <h5 class="fs-4 fw-semibold mb-0">SMS Recovery</h5>
                    <p class="mb-0">Your phone number or something</p>
                  </div>
                  <button class="btn bg-primary-subtle text-primary">Setup</button>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card">
              <div class="card-body p-4">
                <div class="text-bg-light rounded-1 p-6 d-inline-flex align-items-center justify-content-center mb-3">
                  <i class="ti ti-device-laptop text-primary d-block fs-7" width="22" height="22"></i>
                </div>
                <h4 class="card-title mb-0">Devices</h4>
                <p class="mb-3">Lorem ipsum dolor sit amet consectetur adipisicing elit Rem.</p>
                <button class="btn btn-primary mb-4">Sign out from all devices</button>
                <div class="d-flex align-items-center justify-content-between py-3 border-bottom">
                  <div class="d-flex align-items-center gap-3">
                    <i class="ti ti-device-mobile text-dark d-block fs-7" width="26" height="26"></i>
                    <div>
                      <h5 class="fs-4 fw-semibold mb-0">iPhone 14</h5>
                      <p class="mb-0">London UK, Oct 23 at 1:15 AM</p>
                    </div>
                  </div>
                  <a class="text-dark fs-6 d-flex align-items-center justify-content-center bg-transparent p-2 fs-4 rounded-circle" href="javascript:void(0)">
                    <i class="ti ti-dots-vertical"></i>
                  </a>
                </div>
                <div class="d-flex align-items-center justify-content-between py-3">
                  <div class="d-flex align-items-center gap-3">
                    <i class="ti ti-device-laptop text-dark d-block fs-7" width="26" height="26"></i>
                    <div>
                      <h5 class="fs-4 fw-semibold mb-0">Macbook Air</h5>
                      <p class="mb-0">Gujarat India, Oct 24 at 3:15 AM</p>
                    </div>
                  </div>
                  <a class="text-dark fs-6 d-flex align-items-center justify-content-center bg-transparent p-2 fs-4 rounded-circle" href="javascript:void(0)">
                    <i class="ti ti-dots-vertical"></i>
                  </a>
                </div>
                <button class="btn bg-primary-subtle text-primary w-100 py-1">Need Help ?</button>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="d-flex align-items-center justify-content-end gap-6">
              <button class="btn btn-primary">Save</button>
              <button class="btn bg-danger-subtle text-danger">Cancel</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<!-- Javascript -->
<script type="text/javascript">
  $(function() {
    $("#user_ids").select2({
      dropdownParent: $('#modal-dialog-edit .modal-content')
    });
    $("a#create-new-edit").click(function() {
      $("#modal-dialog-edit-form #modal-dialog-edit-label").html("{{ __('message.create_trainers') }}");
      $("#modal-dialog-edit-form div.internal-edit").show();
    });

    $("a.form-edit-edit").click(function() {
      $("#modal-dialog-edit-form div.internal-edit").hide();
      $("#modal-dialog-edit-form #modal-dialog-edit-label").html("{{ __('message.update_trainer') }}");
      $("#modal-dialog-edit-form #id").val("");
      $("#modal-dialog-edit-form #fname").val("");
      $("#modal-dialog-edit-form #lname").val("");
      $("#modal-dialog-edit-form #training_institution").val("");
      var id = $(this).data("id");
      $.ajax({
        url: '{{ route("trainer.get", [$locale]) }}',
        type: 'GET',
        data: {
          _token: '{{ csrf_token() }}',
          id: id,
          model: 'Trainer'
        },
        dataType: 'json',
        success: function(trainer) {
          if (trainer) {
            $("#modal-dialog-edit-form #id").val(trainer.id);
            $("#modal-dialog-edit-form #fname").val(trainer.fname);
            $("#modal-dialog-edit-form #lname").val(trainer.lname);
            $("#modal-dialog-edit-form #training_institution").val(trainer.training_institution);
          }
        }
      });
    });
  });
</script>
@endsection
