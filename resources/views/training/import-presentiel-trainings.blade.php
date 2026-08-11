@extends('layouts.app-bo')
@section('title', "Import de formations présentielles")

@section('content')
    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>Import des données de formations présentielles</h3>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin-bottom:0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success') || !empty($import_success ?? null))
            <div class="alert alert-success">
                {{ $import_success ?? session('success') }}
            </div>
        @endif

        @if (session('error') || !empty($import_error ?? null))
            <div class="alert alert-danger">
                {{ $import_error ?? session('error') }}
                @php($errorDetails = $import_error_details ?? [])
                @if (!empty($errorDetails))
                    <hr>
                    <p style="margin-bottom:6px;"><b>Détails de l'erreur :</b></p>
                    <ul style="margin-bottom:0;">
                        @foreach ($errorDetails as $errorLine)
                            <li>{{ $errorLine }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body">
                    <form action="{{ route('training.import-presentiel-trainings-handle', ['locale' => $locale]) }}"
                          method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-lg-12">
                                <h4>Télécharger le fichier Excel</h4>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-4">
                                <label for="worksheet"><b>Nom de la feuille</b></label>
                                <input type="text" class="form-control" name="worksheet" id="worksheet" value="{{ old('worksheet', 'trainings') }}" />
                            </div>
                            <div class="col-lg-4">
                                <label for="profile_col"><b>Colonne matricule (lettre Excel)</b></label>
                                <input type="text" class="form-control" name="profile_col" id="profile_col" value="{{ old('profile_col', 'A') }}" />
                            </div>
                            <div class="col-lg-4">
                                <label for="header_row"><b>Ligne préfixe de formation (index)</b></label>
                                <input type="number" class="form-control" name="header_row" id="header_row" min="0" value="{{ old('header_row', 0) }}" />
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-lg-6">
                                <label for="presentiel_file"><b>Fichier Excel</b></label>
                                <input type="file"
                                       accept=".xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel"
                                       name="presentiel_file"
                                       id="presentiel_file"
                                       class="form-control"
                                       required />
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="ti ti-info-circle"></i> {{ __('app.import_accepted_files') }}
                                </small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <button type="submit" class="btn btn-primary btn-lg">Lancer l'import</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if (session('import_structured_report') || !empty($import_structured_report ?? null))
            @php($report = $import_structured_report ?? session('import_structured_report'))
            @php($importReport = $report['import_report'] ?? [])
            @php($sessions = $report['sessions'] ?? [])
            @php($createdSessions = collect($sessions)->where('session_status', 'créée')->count())

            @if (!empty($sessions))
                <div class="card mt-3">
                    <div class="card-body">
                        <h5>Sessions présentielles ({{ count($sessions) }})</h5>
                        <p><b>Sessions créées :</b> {{ $createdSessions }}</p>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Préfixe</th>
                                        <th>Statut session</th>
                                        <th>Utilisateurs</th>
                                        <th>Date de début</th>
                                        <th>Date de fin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sessions as $sessionLine)
                                        <tr>
                                            <td>{{ $sessionLine['training_prefix'] ?? '' }}</td>
                                            <td>{{ $sessionLine['session_status'] ?? '' }}</td>
                                            <td>{{ $sessionLine['users_count'] ?? '' }}</td>
                                            <td>{{ $sessionLine['start_date'] ?? '' }}</td>
                                            <td>{{ $sessionLine['end_date'] ?? '' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            @if (!empty($importReport))
                <div class="card mt-3">
                    <div class="card-body">
                        <h5>Rapport détaillé ({{ count($importReport) }} lignes)</h5>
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
                                    @foreach ($importReport as $line)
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
        @endif
    </div>
@endsection
