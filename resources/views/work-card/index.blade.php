@extends('work-card.base')

@section('title', __('work_card.title'))

@section('work-card-content')
    @include('work-card.partials.header', [
        'title' => __('work_card.work_card_title'),
        'counter' => __('work_card.work_card_count', ['count' => $workCards->count()]),
        'icon' => 'fluent-emoji-high-contrast:card-file-box',
    ])
    @if(in_array(auth()->user()->role_user->role_id, App\Models\Role::CAN_ACCESS_WORK_CARD_ADMINISTRATION))
        <div class="row">
            <div class="dropdown d-flex justify-content-end">
                <a href="{{ route('work-card.complete', ['locale' => app()->getLocale()]) }}" class="btn btn-primary me-3">
                    <iconify-icon icon="tabler:plus"></iconify-icon> <span class="d-none d-sm-inline ms-2">{{ __('work_card.create_button') }}</span>
                </a>
                <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-cog"></i><span class="d-none d-sm-inline ms-2">{{ __('work_card.configurations') }}</span>
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                    <li><a class="dropdown-item"
                            href="{{ route('work-card.tools.index', app()->getLocale()) }}">{{ __('work_card.tools.title') }}</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ route('work-card.permits.index', app()->getLocale()) }}">{{ __('work_card.permits.title') }}</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ route('work-card.vehicles.index', app()->getLocale()) }}">{{ __('work_card.vehicles.title') }}</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ route('work-card.parkings.index', app()->getLocale()) }}">{{ __('work_card.parkings.title') }}</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ route('work-card.risks.index', app()->getLocale()) }}">{{ __('work_card.risks.title') }}</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ route('work-card.control-ways.index', app()->getLocale()) }}">{{ __('work_card.control-ways.title') }}</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ route('work-card.rules.index', app()->getLocale()) }}">{{ __('work_card.rules.title') }}</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ route('work-card.questions.index', app()->getLocale()) }}">{{ __('work_card.questions.title') }}</a>
                    </li>
                </ul>
            </div>
        </div>
    @endif
    <div class="row my-3">
        <div class="accordion" id="search-advanced">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button
                        class="accordion-button collapsed {{ request()->has('status') || request()->has('date') || request()->has('shift') || request()->has('worker') || request()->has('supervisor') ? 'show' : '' }}"
                        type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                        aria-controls="collapseOne">
                        {{ __('work_card.advanced_search') }}
                    </button>
                </h2>
                <div id="collapseOne"
                    class="accordion-collapse collapse {{ request()->has('status') || request()->has('date') || request()->has('shift') || request()->has('worker') || request()->has('supervisor') ? 'show' : '' }}"
                    aria-labelledby="headingOne" data-bs-parent="search-advanced">
                    <div class="accordion-body">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-md-2">
                                <label for="status" class="form-label">{{ __('work_card.status_label') }}</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="">{{ __('app.all') }}</option>
                                    <option value="brouillon" {{ request('status') === 'brouillon' ? 'selected' : '' }}>
                                        {{ __('work_card.status.draft') }}
                                    </option>
                                    <option value="en_cours" {{ request('status') === 'en_cours' ? 'selected' : '' }}>
                                        {{ __('work_card.status.in_progress') }}
                                    </option>
                                    <option value="valide" {{ request('status') === 'valide' ? 'selected' : '' }}>
                                        {{ __('work_card.status.locked') }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="date" class="form-label">{{ __('work_card.date') }}</label>
                                <input type="date" name="date" id="date" value="{{ $selectedDate ?? request('date') }}" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label for="shift" class="form-label">{{ __('work_card.shift_label') }}</label>
                                <select name="shift" id="shift" class="form-select">
                                    <option value="">{{ __('app.all') }}</option>
                                    <option value="jour" {{ request('shift') === 'jour' ? 'selected' : '' }}>
                                        {{ __('work_card.shift.1') }}
                                    </option>
                                    <option value="nuit" {{ request('shift') === 'nuit' ? 'selected' : '' }}>
                                        {{ __('work_card.shift.2') }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="worker" class="form-label">{{ __('work_card.worker') }}</label>
                                <input type="text" name="worker" id="worker" value="{{ request('worker') }}"
                                    class="form-control" placeholder="{{ __('work_card.worker_name') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="supervisor" class="form-label">{{ __('work_card.supervisor') }}</label>
                                <input type="text" name="supervisor" id="supervisor" value="{{ request('supervisor') }}"
                                    class="form-control" placeholder="{{ __('work_card.supervisor_name') }}">
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> {{ __('app.filter') }}
                                </button>
                                <a href="{{ route('work-card.index', app()->getLocale()) }}" class="btn btn-link">
                                    {{ __('app.reset') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($isWorkCardAdmin)
        <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-2 mb-3">
            @if($previousDate)
                <a href="{{ route('work-card.index', ['locale' => app()->getLocale(), 'date' => $previousDate]) }}"
                    class="btn btn-secondary"
                    aria-label="{{ __('work_card.previous_day') }}">
                    <iconify-icon icon="tabler:chevron-left"></iconify-icon>
                    <span class="d-none d-md-inline ms-2">{{ __('work_card.previous_day') }}</span>
                </a>
            @else
                <button type="button" class="btn btn-secondary" disabled aria-label="{{ __('work_card.previous_day') }}">
                    <iconify-icon icon="tabler:chevron-left"></iconify-icon>
                    <span class="d-none d-md-inline ms-2">{{ __('work_card.previous_day') }}</span>
                </button>
            @endif
            <span class="text-center fw-semibold">
                {{ \Illuminate\Support\Carbon::parse($selectedDate)->locale(app()->getLocale())->isoFormat('LL') }}
            </span>
            @if($nextDate)
                <a href="{{ route('work-card.index', ['locale' => app()->getLocale(), 'date' => $nextDate]) }}"
                    class="btn btn-secondary"
                    aria-label="{{ __('work_card.next_day') }}">
                    <iconify-icon icon="tabler:chevron-right"></iconify-icon>
                    <span class="d-none d-md-inline ms-2">{{ __('work_card.next_day') }}</span>
                </a>
            @else
                <button type="button" class="btn btn-secondary" disabled aria-label="{{ __('work_card.next_day') }}">
                    <iconify-icon icon="tabler:chevron-right"></iconify-icon>
                    <span class="d-none d-md-inline ms-2">{{ __('work_card.next_day') }}</span>
                </button>
            @endif
        </div>
    @endif
    <div class="row g-3">
        @forelse($workCards as $workCard)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow-lg h-100 position-relative">
                    <div class="card-body pb-0">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">
                                {{ $workCard->affectedTo->fname . ' ' . $workCard->affectedTo->lname }}
                            </h5>
                            @php
                                $statusLabel = match ($workCard->status) {
                                    \App\Models\WorkCards::STATUS_DRAFT => __('work_card.status.draft'),
                                    \App\Models\WorkCards::STATUS_IN_PROGRESS => __('work_card.status.in_progress'),
                                    \App\Models\WorkCards::STATUS_LOCKED => __('work_card.status.locked'),
                                    default => $workCard->status,
                                };
                            @endphp
                            <span class="badge bg-success">{{ $statusLabel }}</span>
                        </div>
                        <p class="card-text mb-1"><strong>{{ __('work_card.date') }} :</strong> {{ $workCard->date }}</p>
                        <p class="card-text mb-1"><strong>{{ __('work_card.shift_label') }} :</strong> {{ $workCard->quart }}
                        </p>
                        <p class="card-text mb-0"><strong>{{ __('work_card.supervisor') }} :</strong>
                            {{ $workCard->createdBy->fname . ' ' . $workCard->createdBy->lname }}</p>
                            <div class="d-flex justify-content-end">
                                @if ($workCard->status === \App\Models\WorkCards::STATUS_LOCKED)
                                    <a href="{{ route('work-card.print', ['locale' => app()->getLocale(), 'workCard' => $workCard]) }}"
                                        target="_blank"
                                        class="btn btn-secondary position-relative z-2"
                                        aria-label="{{ __('app.print') }}">
                                        <iconify-icon icon="tabler:printer"></iconify-icon>
                                        <span class="d-none d-md-inline ms-2">{{ __('app.print') }}</span>
                                    </a>
                                @endif
                                <a href="{{ route('work-card.complete', ['locale' => app()->getLocale(), 'workCard' => $workCard]) }}" class="stretched-link"></a>
                            </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted text-center mb-0">{{ __('work_card.empty') }}</p>
            </div>
        @endforelse
        {{-- <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow-lg h-100">
                <div class="card-body pb-0">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title mb-0">Maintenance</h5>
                        <span class="badge bg-secondary">{{ __('work_card.status.draft') }}</span>
                    </div>
                    <p class="card-text mb-1"><strong>{{ __('work_card.date') }} :</strong> 2026-07-30</p>
                    <p class="card-text mb-1"><strong>{{ __('work_card.shift_label') }} :</strong>
                        {{ __('work_card.shift.1') }}
                    </p>
                    <p class="card-text mb-1"><strong>{{ __('work_card.worker') }} :</strong> Jean Dupont</p>
                    <p class="card-text mb-0"><strong>{{ __('work_card.supervisor') }} :</strong> Marie Tremblay</p>
                    <div class="d-flex justify-content-end">
                        <a href="#" class="stretched-link"></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow-lg h-100">
                <div class="card-body pb-0">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title mb-0">Production</h5>
                        <span class="badge bg-warning text-dark">{{ __('work_card.status.in_progress') }}</span>
                    </div>
                    <p class="card-text mb-1"><strong>{{ __('work_card.date') }} :</strong> 2026-07-29</p>
                    <p class="card-text mb-1"><strong>{{ __('work_card.shift_label') }} :</strong>
                        {{ __('work_card.shift.2') }}
                    </p>
                    <p class="card-text mb-1"><strong>{{ __('work_card.worker') }} :</strong> Pierre Gagnon</p>
                    <p class="card-text mb-0"><strong>{{ __('work_card.supervisor') }} :</strong> Luc Bergeron</p>
                    <div class="d-flex justify-content-end">
                        <a href="#" class="stretched-link"></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow-lg h-100">
                <div class="card-body pb-0">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title mb-0">Électricité</h5>
                        <span class="badge bg-success">{{ __('work_card.status.locked') }}</span>
                    </div>
                    <p class="card-text mb-1"><strong>{{ __('work_card.date') }} :</strong> 2026-07-28</p>
                    <p class="card-text mb-1"><strong>{{ __('work_card.shift_label') }} :</strong>
                        {{ __('work_card.shift.1') }}
                    </p>
                    <p class="card-text mb-1"><strong>{{ __('work_card.worker') }} :</strong> Sophie Lavoie</p>
                    <p class="card-text mb-0"><strong>{{ __('work_card.supervisor') }} :</strong> Marc Fortin</p>
                    <div class="d-flex justify-content-end">
                        <a href="#" class="stretched-link"></a>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
@endsection