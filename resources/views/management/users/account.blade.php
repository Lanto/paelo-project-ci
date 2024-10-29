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
                                                        <td>
                                                            {{ $user->department_id && $departments->find($user->department_id) ? $departments->find($user->department_id)->name : '' }}
                                                        </td>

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
                                                        <td>
                                                            {{ $user->subdepartment_id && $subdepartments->find($user->subdepartment_id) ? $subdepartments->find($user->subdepartment_id)->name : '' }}
                                                        </td>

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