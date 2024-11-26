<div class="library-video-search">

    <form id="searchForm" action="/index.php/fr/library-video/index" method="get" data-pjax="1">
    <div class="row">
        <div class="col-lg-3 col-md-3">
            <div class="form-group field-nameInput">
<label class="control-label" for="nameInput">Nom de la vidéo</label>
<input type="text" id="nameInput" class="form-control" name="LibraryVideoSearch[name]">

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-3 col-md-3">
            <div class="form-group field-departmentInput">
<label class="control-label" for="departmentInput">Département</label>
<select id="departmentInput" class="form-control" name="LibraryVideoSearch[departmentID]">
<option value="">Selectionner...</option>
<option value="612">Bureau/ administration</option>
<option value="455">departement test 27 mars  malala</option>
<option value="734">Department 1</option>
<option value="735">Department 2</option>
<option value="736">Department 3</option>
<option value="614">Direction</option>
<option value="49">Entrepôt</option>
<option value="50">Environnement</option>
<option value="51">Human Resources (HR)</option>
<option value="657">MADA</option>
<option value="659">MADA12</option>
<option value="46">Maintenance </option>
<option value="69">Maintenance  2</option>
<option value="613">Mécaniciens</option>
<option value="45">Mine</option>
<option value="717">PAELO</option>
<option value="611">Production</option>
<option value="44">Ressources Humaines</option>
<option value="43">Santé-Sécurité</option>
<option value="48">Services Surface</option>
<option value="737">SODA</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-3 col-md-3">
            <div class="form-group field-jobInput">
<label class="control-label" for="jobInput">Poste</label>
<select id="jobInput" class="form-control" name="LibraryVideoSearch[jobID]">
<option value="">Selectionner...</option>
<option value="2788">Administration</option>
<option value="108">Contremaitre</option>
<option value="107">Coordonnateur-trice</option>
<option value="2789">Directeur(trice)</option>
<option value="2908">Électricien</option>
<option value="113">Formateur</option>
<option value="2787">Journalier</option>
<option value="2907">Mécanicien</option>
<option value="112">Mécanicien machinerie mobile</option>
<option value="529">Opérateur</option>
<option value="110">Opérateur Usine</option>
<option value="3474">PAELO</option>
<option value="2670">Poste Mai</option>
<option value="2519">poste test 27 mars malala</option>
<option value="109">Surintendant(e)</option>
</select>

<p class="help-block help-block-error"></p>
</div>        </div>
        <div class="col-lg-3 col-md-3">
            <div class="form-group field-dateInput">
<label class="control-label" for="dateInput">Date de la création</label>
<input type="date" id="dateInput" class="form-control" name="LibraryVideoSearch[date_creation]">

<p class="help-block help-block-error"></p>
</div>        </div>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-success">Chercher</button>        <button type="button" id="resetButton" class="btn btn-default" onclick="resetButtonClicked()">Réinitialiser</button>        <!-- <a class="btn btn-success" href="/index.php/fr/library-video/create">Téléverser une vidéo dans la bibliothèque</a> -->
        <a class="btn btn-primary" href="/index.php/fr/library-video/view">Ajouter un nouvel élément</a>        <a class="btn btn-warning" href="/index.php/fr/library-video-history/index">Voir historique</a>        <span class="not-allowed">
            <a class="btn btn-info disabled" href="/index.php/fr/library-video/group-videos" disabled title="Non disponible, car il n&#039;y a pas d&#039;entreprises dans les mêmes groupes que le vôtre pour le moment.">Voir les vidéos des autres sociétés de mon groupe</a>        </span>     
    </div>

    </form>
</div>

<div class="card">
    <div class="card-body">
        <div class="row">
            @foreach ($user_trainings as $user_training)
            @php
            $images = $user_training->training->image;
            $image_name = '';
            $image_path = 'assets/images/backgrounds/active-bg.png';
            foreach ($images as $key => $val)
            {
            $image_name = $key;
            $image_path = $val;
            }
            @endphp
            <div class="col-lg-4 col-md-6 card-hover">
                <div class="card" style="cursor: pointer;">
                    <div class="card-header text-bg-primary">
                        <h4 class="mb-0 text-white card-title">{{ $user_training->training->name }}</h4>
                    </div>
                    <div class="h-200px">
                        @if ($image_name)
                        <img class="card-img-top img-responsive w-100 h-200px" src="{{ Storage::url($image_path) }}" alt="{{ $image_name }}">
                        @else
                        <img class="card-img-top img-responsive w-100 h-200px" src="{{ url($image_path) }}">
                        @endif
                    </div>
                    @if ($user_training->is_completed && $user_training->date)
                    <div class="text-overlay text-primary">
                        {{ __('app.attestation') }} {{ $user_training->date }}
                    </div>
                    @endif
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div>
                                    <b>{{ __('app.department') }} : </b>
                                    <span>{{ $user_training->training->department->name ? : '-' }}</span>
                                </div>
                                <div>
                                    <b>{{ __('app.prefix') }} : </b>
                                    <span>{{ $user_training->training->prefix ? : '-' }}</span>
                                </div>
                                <div>
                                    <b>{{ __('app.revision') }} : </b>
                                    <span>{{ $user_training->training->rev ? : '-' }}</span>
                                </div>
                                <div>
                                    <b>{{ __('app.renewal_date') }} : </b>
                                    <span>{{ 'xxxx' ? : '-' }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div>
                                    <b>{{ __('app.time_taken') }} : </b>
                                    <span>{{ $user_training->track_record_duration }}</span>
                                </div>
                                <div>
                                    @if (!$user_training->track_record_duration_second)
                                    <a href="{{ route('track-record.view', [$locale, $user_training->id]) }}" class="btn btn-md btn-success align-items-center gap-1 fs-3">
                                        <i class="ti ti-player-play fs-4"></i>
                                        {{ __('app.start') }}
                                    </a>
                                    @else
                                    <a href="{{ route('track-record.view', [$locale, $user_training->id]) }}" class="btn btn-md btn-danger align-items-center gap-1 fs-3">
                                        {{ __('app.completed') }}
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-1"></div>
                            <div class="col-md-10 text-center">
                                <a class="btn btn-xs btn-warning align-items-center gap-1 fs-3" data-id="{{ $user_training->training->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-details-training" id="details-training">
                                    {{ __('app.details') }}
                                </a>
                            </div>
                            <div class="col-md-1"></div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>