@extends('layouts.app-bo')
@section('title', "Import de données de formation")

@push('styles')
    <style>
        .import-card {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            border-radius: 10px;
        }

        .import-card .card-body {
            padding: 2rem;
        }

        .main-content.container-fluid .form-control,
        .main-content.container-fluid input[type="text"],
        .main-content.container-fluid input[type="number"],
        .main-content.container-fluid input[type="date"] {
            border: 1px solid #cfd8e3 !important;
            border-radius: 8px;
        }

        .required-label {
            color: #b00020;
            font-weight: 700;
        }
    </style>
@endpush

@section('content')
    <script>
        function checkField(el) {
            let checkbox = document.getElementById(el.name + "_exists");
            if (!checkbox) {
                return;
            }

            if (el.value === "") {
                checkbox.checked = false;
            } else {
                checkbox.checked = true;
                el.classList.remove('error');

                let errorElement = document.getElementById(el.name + "_errors");
                if (errorElement) {
                    errorElement.innerHTML = "";
                }
            }
        }
    </script>

    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>Import de données de formation</h3>
        </div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if (session('import_report'))
            <div class="card import-card mb-3">
                <div class="card-body">
                    <h5>Rapport d'import ({{ count(session('import_report')) }} lignes)</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Matricule</th>
                                    <th>Préfixe</th>
                                    <th>Statut</th>
                                    <th>Détail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (session('import_report') as $line)
                                    <tr>
                                        <td>{{ $line['uid'] ?? '' }}</td>
                                        <td>{{ $line['training_prefix'] ?? '' }}</td>
                                        <td>{{ $line['status'] ?? '' }}</td>
                                        <td>{{ $line['reason'] ?? '' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <div class="card import-card w-100">
                <div class="card-body">
                    <section class="section">
                        <form action="{{ route('training.import-online-users-handle', ['locale' => $locale]) }}"
                            method="post" enctype="multipart/form-data" id="import_online_users_form">
                            @csrf

                            <div class="row mb-3">
                                <div class="col-lg-12">
                                    <h4>Télécharger un fichier de formation</h4>
                                    <p class="mb-2">Sélectionnez les champs inclus dans le fichier et écrivez les colonnes correspondantes.</p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-lg-6">
                                    <label for="import_category"><b>Catégorie</b></label>
                                    <select class="form-control" name="import_category" id="import_category">
                                        @foreach ($categories as $value => $label)
                                            <option value="{{ $value }}"
                                                {{ old('import_category', $selectedCategory) === $value ? 'selected' : '' }}>
                                                {{ __('app.' . $label) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-6">
                                    <label for="worksheet"><b>Nom de la feuille de calcul dans le fichier Excel</b></label>
                                    <input type="text" class="form-control" name="worksheet" id="worksheet" value="trainings" />
                                </div>
                            </div>

                           

                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div style="border:1px solid #222; border-radius:20px; padding:10px; text-align:center;">
                                        Les doublons seront vérifiés à partir de la combinaison du préfixe de la formation et du matricule de l'utilisateur
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-lg-2 text-center"><b>Existe dans le fichier Excel</b></div>
                                <div class="col-lg-5 text-center"><b>Champs de formation</b></div>
                                <div class="col-lg-5 text-center"><b>Nom de la colonne dans Excel</b></div>
                            </div>

                            <x-import-field :required="true" field_name="uid" translation_file="app" translation="matricule_id" :disabled="true" />
                            <x-import-field :required="true" field_name="training_prefix" translation_file="app" translation="prefix" :disabled="true" />
                            <x-import-field field_name="assigned_date" translation_file="app" translation="assigned_date" />
                            <x-import-field field_name="attest_date" translation_file="app" translation="date_attestation" />
                            <x-import-field field_name="cert_date" translation_file="app" translation="date_certification" />
                            <x-import-field field_name="duration_minutes" translation_file="app" translation="duration" />
                            <div class="row" style="margin-top: 5px;">
                                <div class="col-lg-2"></div>
                                <div class="col-lg-10">
                                    <p style="color:#0d6efd; font-style:italic; margin:0;">
                                        Format de durée attendu : <b>hh:mm:ss</b> (exemple : <b>04:30:00</b>)
                                    </p>
                                </div>
                            </div>

                            <div class="row" style="margin-top: 25px;">
                                <div class="col-md-3"></div>
                                <div class="col-md-6 text-center">
                                    <h4>Fichier Excel</h4>
                                    <input type="file"
                                        accept=".xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel"
                                        name="online_users_file" id="online_users_file" class="form-control" required />
                                    <small class="form-text text-muted d-block mt-2">
                                        <i class="ti ti-info-circle"></i> {{ __('app.import_accepted_files') }}
                                    </small>
                                </div>
                            </div>

                            <div class="row" style="margin-top: 20px;">
                                <div class="col-lg-12 text-center">
                                    <button type="submit" class="btn btn-primary btn-lg">Importer</button>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
