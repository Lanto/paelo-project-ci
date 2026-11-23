@extends('layouts.app-bo')
@section('title', __('app.presentiel_to_schedule'))
@section('content')

@php
$locale = app()->getLocale();
@endphp

<style>
    #presentiel-to-schedule .ps-avatar { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 50%; background: var(--bs-primary-bg-subtle, #e7f1ff); color: var(--bs-primary, #0d6efd); font-size: .75rem; font-weight: 600; }
    #presentiel-to-schedule .ps-pill { display: inline-block; padding: 2px 8px; margin: 0 4px 4px 0; border-radius: 12px; background: var(--bs-secondary-bg, #f1f3f5); font-size: .75rem; }
    #presentiel-to-schedule .ps-status { display: inline-block; padding: 2px 8px; border-radius: 12px; background: var(--bs-warning-bg-subtle, #fff3cd); color: var(--bs-warning-text-emphasis, #664d03); font-size: .75rem; font-weight: 600; }
</style>

<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="presentiel-to-schedule">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <i class="ti ti-calendar-time"></i>
                            {{ __('app.presentiel_to_schedule') }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ $rows->total() }}</b> {{ __('app.items') }}</div>
                    </div>
                    <div class="d-flex align-items-center gap-6">
                        <a href="{{ $back_url ?? route('presentiel.list', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __('app.back') }}
                        </a>
                        <button type="button" id="ps-schedule-btn" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9" disabled>
                            <i class="ti ti-calendar-plus fs-4"></i>
                            {{ __('app.ps_schedule_training') }}
                        </button>
                    </div>
                </div>

                <form action="{{ route('presentiel.to-schedule', [$locale]) }}" method="GET" id="form-to-schedule" class="row g-2 mt-2">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="q" id="q" value="{{ $q }}" placeholder="{{ __('app.search') }}" />
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="training_id" id="training_id" aria-label="{{ __('app.training') }}">
                            <option value="">{{ __('app.all_training') }}</option>
                            @foreach ($trainings as $training)
                            <option value="{{ $training->id }}" @selected($training_id == $training->id)>
                                {{ $training->prefix ? $training->prefix . ' · ' : '' }}{{ $training->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="per_page" id="per_page">
                            @foreach ($per_page_options as $option)
                            <option value="{{ $option }}" @selected($per_page == $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" name="sort" id="ps-sort" value="{{ $sort }}" />
                    <input type="hidden" name="dir" id="ps-dir" value="{{ $dir }}" />
                    <div class="col-md-2 d-flex gap-2">
                        <a class="btn bg-danger-subtle text-danger" href="{{ route('presentiel.to-schedule', [$locale]) }}" title="{{ __('app.reset_filter') }}">
                            <i class="ti ti-filter-off fs-4"></i>
                        </a>
                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}">
                            <i class="ti ti-search fs-4"></i>
                        </button>
                    </div>
                </form>

                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3">
                    <div id="ps-selection-info" class="text-muted small">{{ __('app.ps_select_same_training') }}</div>
                </div>
                <div id="ps-selection-alert" class="alert alert-warning py-2 mt-2 d-none" role="alert"></div>

                <div id="to-schedule-results" class="mt-2">
                    @include('training.presentiel.partials.to-schedule-results')
                </div>
            </div>
        </div>
    </section>
</div>

@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('form-to-schedule');
    const results = document.getElementById('to-schedule-results');
    let timer = null;

    function load(url) {
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.text())
            .then(html => { results.innerHTML = html; });
    }

    function search() {
        const params = new URLSearchParams(new FormData(form));
        load(form.action + '?' + params.toString());
    }

    form.addEventListener('submit', function (e) { e.preventDefault(); search(); });
    document.getElementById('q').addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(search, 300);
    });
    ['training_id', 'per_page'].forEach(function (id) {
        document.getElementById(id).addEventListener('change', search);
    });

    // Tri alphabétique par en-tête : 1er clic A→Z, 2e clic Z→A
    results.addEventListener('click', function (e) {
        const head = e.target.closest('[data-ps-sort]');
        if (!head) return;
        e.preventDefault();
        document.getElementById('ps-sort').value = head.dataset.psSort;
        document.getElementById('ps-dir').value = head.dataset.psDir === 'asc' ? 'desc' : 'asc';
        search();
    });

    // Pagination en AJAX
    results.addEventListener('click', function (e) {
        const link = e.target.closest('.pagination a');
        if (!link) return;
        e.preventDefault();
        if (link.getAttribute('href') === '#') return;
        load(link.href);
    });

    // ---- Sélection multiple (conservée d'une page / recherche à l'autre) ----
    const createUrl = @json(route('presentiel.create', [$locale]));
    const msgs = {
        count: @json(__('app.ps_learners_to_schedule')),
        sameTraining: @json(__('app.ps_select_same_training')),
        maxAttendancy: @json(__('app.ps_max_attendancy', ['max' => ':max'])),
    };
    const btn = document.getElementById('ps-schedule-btn');
    const info = document.getElementById('ps-selection-info');
    const alertBox = document.getElementById('ps-selection-alert');
    const selected = new Set();   // ids utilisateurs sélectionnés
    let selTraining = null;       // formation de la sélection en cours
    let selMax = 0;               // max_attendancy de cette formation (0 = illimité)

    function showAlert(text) {
        alertBox.textContent = text;
        alertBox.classList.remove('d-none');
        clearTimeout(showAlert.t);
        showAlert.t = setTimeout(function () { alertBox.classList.add('d-none'); }, 4000);
    }

    function boxes() { return results.querySelectorAll('.ps-check'); }

    function refresh() {
        boxes().forEach(function (cb) {
            const sameTraining = !selTraining || cb.dataset.training === String(selTraining);
            cb.checked = sameTraining && selected.has(cb.dataset.user);
            cb.disabled = !sameTraining;
        });
        const all = document.getElementById('ps-check-all');
        if (all) {
            const usable = Array.from(boxes()).filter(function (cb) { return !cb.disabled; });
            all.checked = usable.length > 0 && usable.every(function (cb) { return cb.checked; });
        }
        btn.disabled = selected.size === 0;
        info.textContent = selected.size
            ? selected.size + ' ' + msgs.count + (selMax > 0 ? ' / ' + selMax : '')
            : msgs.sameTraining;
    }

    // Retourne false si l'ajout est refusé (max atteint)
    function add(cb) {
        if (selTraining && cb.dataset.training !== String(selTraining)) return false;
        if (!selTraining) {
            selTraining = cb.dataset.training;
            selMax = parseInt(cb.dataset.max, 10) || 0;
        }
        if (selMax > 0 && selected.size >= selMax && !selected.has(cb.dataset.user)) {
            showAlert(msgs.maxAttendancy.replace(':max', selMax));
            return false;
        }
        selected.add(cb.dataset.user);
        return true;
    }

    function remove(cb) {
        selected.delete(cb.dataset.user);
        if (!selected.size) { selTraining = null; selMax = 0; }
    }

    results.addEventListener('change', function (e) {
        const t = e.target;
        if (t.id === 'ps-check-all') {
            boxes().forEach(function (cb) {
                if (cb.disabled) return;
                if (t.checked) { if (!add(cb)) return; } else { remove(cb); }
            });
        } else if (t.classList.contains('ps-check')) {
            if (t.checked) { add(t); } else { remove(t); }
        } else {
            return;
        }
        refresh();
    });

    // Réapplique la sélection après chaque rechargement AJAX
    new MutationObserver(refresh).observe(results, { childList: true });

    btn.addEventListener('click', function () {
        if (!selected.size || !selTraining) return;
        const params = new URLSearchParams();
        params.set('training_id', selTraining);
        selected.forEach(function (id) { params.append('trainees[]', id); });
        window.location.href = createUrl + '?' + params.toString();
    });

    refresh();
})();
</script>
@endpush
