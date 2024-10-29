@extends('layouts.app-bo')
@section('title', __('app.libraryvideo'))
@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ $user->fname }} {{ $user->lname }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __("menus.$category->code") }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="#" class="btn bg-primary-subtle text-primary d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-dialog-category-tutorial-video" id="watch-training-tutorial">
                            {{ __("app.watch_the_training_tutorial") }}
                        </a>
                        <a href="{{ route('admin.dashboard', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="container">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label class="form-label" for="videoName">
                                {{ __("menus.name_video") }}
                                </label>
                                <input class="form-control" id="videoName" type="text" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="department">
                                {{ __("users.department") }}
                                </label>
                                <select class="form-select" id="department">
                                    <option selected="">
                                        Selectionner...
                                    </option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                        @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="position">
                                {{ __("users.job") }}
                                </label>
                                <select class="form-select" id="position" name="work_id">
                                    <option selected="">
                                        Selectionner...
                                    </option>
                                    @foreach ($jobs as $job)
                                        <option value="{{ $job->id }}">{{ $job->name }}</option>
                                        @endforeach
                                    </select>
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="creationDate">
                                {{ __("users.Date_of_issue") }}
                                </label>
                                <input type="date"  class="form-control" id="creationDate" placeholder="jj / mm / aaaa" />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-2">
                                <button class="btn btn-success w-100">
                                {{ __("other.recherche") }}
                                </button>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-secondary w-100">
                                {{ __("other.initialise") }}
                                </button>
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-primary w-100">
                                {{ __("other.create") }}
                                </button>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-warning w-100">
                                {{ __("other.historique") }}
                                </button>
                            </div>
                            <div class="col-md-3">
                                <button class="btn btn-custom-lightblue w-100">
                                {{ __("other.historiqueOthercompanies") }}
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 video-card">
                                <img alt="Logo Assistance by Mario" height="200" src="https://storage.googleapis.com/a1aa/image/AupuLUDHiXYsA52IgaOpIoUPN2mAt0ixhM4McEz232TaBh6E.jpg" width="300" />
                                <h5>
                                    Video aout par Mario
                                </h5>
                                <p>
                                    Département: Environnement
                                    <br />
                                    Poste: Contremaitre
                                </p>
                                <button class="btn btn-primary">
                                    Voir
                                </button>
                            </div>
                            <div class="col-md-3 video-card">
                                <img alt="Sécurité Électrique Arc Flash" height="200" src="https://storage.googleapis.com/a1aa/image/9zumLCfxE20QJyQ926fTeq1e752gsQJO4AI3XV5mzQvjWQoOB.jpg" width="300" />
                                <h5>
                                    URL aout Mario
                                </h5>
                                <p>
                                    Département: departement test 27 mars malala
                                    <br />
                                    Poste: Contremaitre
                                </p>
                                <button class="btn btn-primary">
                                    Voir
                                </button>
                            </div>
                            <div class="col-md-3 video-card">
                                <img alt="Example ID Card" height="200" src="https://storage.googleapis.com/a1aa/image/b1xTGKk1TiKbCx3h2ASfFXUv9oWOCcpMatMWJs25q5kzCC1JA.jpg" width="300" />
                                <h5>
                                    test
                                </h5>
                                <p>
                                    Département: Human Resources (HR)
                                </p>
                                <button class="btn btn-primary">
                                    Voir
                                </button>
                            </div>
                            <div class="col-md-3 video-card">
                                <img alt="3D figure working on a laptop" height="200" src="https://storage.googleapis.com/a1aa/image/NDJzxbaEa64nEFrcJjBsKSwjIVCyDssPEeMW9BbGeDqrFEqTA.jpg" width="300" />
                                <h5>
                                    test2
                                </h5>
                                <button class="btn btn-primary">
                                    Voir
                                </button>
                            </div>
                        </div>
                    </div>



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
                            <div class="card-header text-bg-{{ $user_training->is_completed ? 'success' : 'primary' }}">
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
                                    <div class="col-md-7">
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
                                    <div class="col-md-5">
                                        <div>
                                            <b>{{ __('app.time_taken') }} : </b>
                                            <span>{{ $user_training->track_record_duration }}</span>
                                        </div>
                                        <div>
                                            @if (!$user_training->track_record_duration_second)
                                            <a href="{{ route('track-record.view', [$locale, $user_training->id]) }}" class="btn btn-xs btn-success align-items-center gap-1 fs-3 mt-1 w-100">
                                                <i class="ti ti-player-play fs-4"></i>
                                                {{ __('app.start') }}
                                            </a>
                                            @else
                                            <a href="{{ route('track-record.view', [$locale, $user_training->id]) }}" class="btn btn-xs btn-danger align-items-center gap-1 fs-3 mt-1 w-100">
                                                {{ __('app.completed') }}
                                            </a>
                                            @endif
                                            <a class="btn btn-xs btn-warning align-items-center gap-1 fs-3 mt-1 w-100" data-id="{{ $user_training->training->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-details-training" id="details-training">
                                                <i class="ti ti-info-circle fs-4"></i>
                                                {{ __('app.details') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>


@endsection