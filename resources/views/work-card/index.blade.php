@extends('layouts.app-bo')

@section('title', __('work_card.title'))

@section('content')
    <div class="card mx-2 mx-md-4 my-4">
        <div class="card-body">
            <div class="row">
                <div class="mb-4 mb-md-0">
                    <h4 class="card-title">
                        <iconify-icon icon="fluent-emoji-high-contrast:card-file-box"></iconify-icon>
                        {{ __('work_card.work_card_title') }}
                    </h4>
                    <p class="text-muted">{{ __('work_card.work_card_count', ['count' => 3]) }}</p>
                </div>
            </div>
    @if(in_array(auth()->user()->role_user->role_id, App\Models\Role::CAN_ACCESS_WORK_CARD_ADMINISTRATION))
        <div class="row">
            <div class="dropdown d-flex justify-content-end">
                <a href="#" class="btn btn-primary me-3">
                    <i class="fas fa-plus"></i> <span
                        class="d-none d-sm-inline ms-2">{{ __('work_card.create_button', ['default' => 'Create Work Card']) }}</span>
                </a>
                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="fas fa-cog"></i><span class="d-none d-sm-inline ms-2">Configurations</span>
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                    <li><a class="dropdown-item" href="{{ route('work-card.tools.index', app()->getLocale()) }}">{{ __('work_card.tools.title') }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('work-card.permits.index', app()->getLocale()) }}">{{ __('work_card.permits.title') }}</a>
                    </li>
                    <li><a class="dropdown-item" href="{{ route('work-card.vehicles.index', app()->getLocale()) }}">{{ __('work_card.vehicles.title') }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('work-card.parkings.index', app()->getLocale()) }}">{{ __('work_card.parkings.title') }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('work-card.risks.index', app()->getLocale()) }}">{{ __('work_card.risks.title') }}</a>
                    </li>
                    <li><a class="dropdown-item" href="{{ route('work-card.control-ways.index', app()->getLocale()) }}">{{ __('work_card.control-ways.title') }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('work-card.rules.index', app()->getLocale()) }}">{{ __('work_card.rules.title') }}</a>
                    </li>
                </ul>
            </div>
        </div>
    @endif
    <div class="row my-3">
        <div class="accordion" id="search-advanced">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button collapsed {{ request()->has('status') || request()->has('date') || request()->has('shift') || request()->has('worker') || request()->has('supervisor') ? 'show' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                        aria-expanded="true" aria-controls="collapseOne">
                        Recherche avancée
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse {{ request()->has('status') || request()->has('date') || request()->has('shift') || request()->has('worker') || request()->has('supervisor') ? 'show' : '' }}" aria-labelledby="headingOne"
                    data-bs-parent="search-advanced">
                    <div class="accordion-body">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-md-2">
                                <label for="status" class="form-label">{{ __('Statut') }}</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="">{{ __('Tous') }}</option>
                                    <option value="brouillon" {{ request('status') === 'brouillon' ? 'selected' : '' }}>
                                        {{ __('Brouillon') }}</option>
                                    <option value="en_cours" {{ request('status') === 'en_cours' ? 'selected' : '' }}>
                                        {{ __('En cours') }}</option>
                                    <option value="valide" {{ request('status') === 'valide' ? 'selected' : '' }}>
                                        {{ __('Validé') }}</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="date" class="form-label">{{ __('Date') }}</label>
                                <input type="date" name="date" id="date" value="{{ request('date') }}"
                                    class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label for="shift" class="form-label">{{ __('Quart de jour') }}</label>
                                <select name="shift" id="shift" class="form-select">
                                    <option value="">{{ __('Tous') }}</option>
                                    <option value="jour" {{ request('shift') === 'jour' ? 'selected' : '' }}>
                                        {{ __('Jour') }}</option>
                                    <option value="nuit" {{ request('shift') === 'nuit' ? 'selected' : '' }}>
                                        {{ __('Nuit') }}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="worker" class="form-label">{{ __('Travailleur') }}</label>
                                <input type="text" name="worker" id="worker" value="{{ request('worker') }}"
                                    class="form-control" placeholder="{{ __('Nom du travailleur') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="supervisor" class="form-label">{{ __('Superviseur') }}</label>
                                <input type="text" name="supervisor" id="supervisor" value="{{ request('supervisor') }}"
                                    class="form-control" placeholder="{{ __('Nom du superviseur') }}">
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> {{ __('Filtrer') }}
                                </button>
                                <a href="{{ route('work-card.index', app()->getLocale()) }}" class="btn btn-link">
                                    {{ __('Réinitialiser') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow-lg h-100">
                <div class="card-body pb-0">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title mb-0">Maintenance</h5>
                        <span class="badge bg-secondary">Brouillon</span>
                    </div>
                    <p class="card-text mb-1"><strong>Date :</strong> 2026-07-30</p>
                    <p class="card-text mb-1"><strong>Quart :</strong> Jour</p>
                    <p class="card-text mb-1"><strong>Travailleur :</strong> Jean Dupont</p>
                    <p class="card-text mb-0"><strong>Superviseur :</strong> Marie Tremblay</p>
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('work-card.complete', app()->getLocale()) }}" class="btn btn-primary stretched-link">Compléter</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow-lg h-100">
                <div class="card-body pb-0">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title mb-0">Production</h5>
                        <span class="badge bg-warning text-dark">En cours</span>
                    </div>
                    <p class="card-text mb-1"><strong>Date :</strong> 2026-07-29</p>
                    <p class="card-text mb-1"><strong>Quart :</strong> Nuit</p>
                    <p class="card-text mb-1"><strong>Travailleur :</strong> Pierre Gagnon</p>
                    <p class="card-text mb-0"><strong>Superviseur :</strong> Luc Bergeron</p>
                    <div class="d-flex justify-content-end">
                        <a href="#" class="btn btn-primary stretched-link">Compléter</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow-lg h-100">
                <div class="card-body pb-0">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title mb-0">Électricité</h5>
                        <span class="badge bg-success">Validé</span>
                    </div>
                    <p class="card-text mb-1"><strong>Date :</strong> 2026-07-28</p>
                    <p class="card-text mb-1"><strong>Quart :</strong> Jour</p>
                    <p class="card-text mb-1"><strong>Travailleur :</strong> Sophie Lavoie</p>
                    <p class="card-text mb-0"><strong>Superviseur :</strong> Marc Fortin</p>
                    <div class="d-flex justify-content-end">
                        <a href="#" class="btn btn-primary stretched-link">Compléter</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
@endsection
