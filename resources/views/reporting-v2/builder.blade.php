@extends('layouts.app-bo')
@section('title', __('app.training_reports') . ' V2 - Builder')
@section('content')
<link rel="stylesheet" href="{{ asset('css/reporting-v2.css') }}">
<div class="main-content container-fluid">
    <div class="rv2-crumb">
        <a href="{{ route('tm-view.index', [$locale]) }}">{{ __('menus.dashboard') }}</a> /
        <a href="{{ route('reporting-v2.choice', [$locale]) }}">{{ __('app.training_reports') }}</a> /
        <strong>{{ $mode === 'instant' ? __('app.instant_report') : __('app.scheduled_report') }}</strong>
    </div>

    <div class="rv2-builder-head">
        <div>
            <span class="rv2-mode {{ $mode }}">{{ $mode === 'instant' ? '▥ ' . strtoupper(__('app.instant_report')) : '◷ ' . strtoupper(__('app.scheduled_report')) }}</span>
            <h1>{{ $mode === 'instant' ? __('app.configure_instant_report') : __('app.configure_scheduled_report') }}</h1>
            <p class="rv2-muted">{{ $mode === 'instant' ? __('app.instant_builder_subtitle') : __('app.scheduled_builder_subtitle') }}</p>
        </div>
        <a href="{{ route('reporting-v2.choice', [$locale]) }}" class="btn btn-outline-secondary">← {{ __('app.change_type') }}</a>
    </div>

    <div class="rv2-steps">
        <span><b>1</b> {{ $mode === 'instant' ? __('app.information') : __('app.scheduling') }}</span>
        <i></i>
        <span><b>2</b> {{ __('app.filters') }}</span>
        <i></i>
        <span><b>3</b> {{ __('app.preview') }}</span>
    </div>

    @php
        // Valeurs mémorisées (session) pour pré-remplir le builder
        $pf = $prefill ?? [];
        $pfMetrics = $pf['metrics'] ?? ['trainings'];
        $pfTypes = $pf['types'] ?? null;              // null = tout coché par défaut
        $pfFilters = $pf['filters'] ?? [];
        $pfTrainingIds = $pf['training_ids'] ?? [];
        $pfDateFrom = $pf['date_from'] ?? (date('Y') . '-01-01');
        $pfDateTo = $pf['date_to'] ?? date('Y-m-d');
        $pfSchedule = $pf['schedule'] ?? [];
        $hasPrefill = !empty($pf);
        $pfFilterVals = function($key) use ($pfFilters) {
            $v = $pfFilters[$key] ?? [];
            return is_array($v) ? array_map('strval', $v) : [strval($v)];
        };
    @endphp

    <form action="{{ route('reporting-v2.generate', [$locale]) }}" method="POST" id="reportForm">
        @csrf
        <input type="hidden" name="mode" value="{{ $mode }}">

        {{-- Section programmation (mode scheduled uniquement) --}}
        @if ($mode === 'scheduled')
        <section class="rv2-config card">
            <header>
                <h2>◷ {{ __('app.frequency_and_automatic_period') }}</h2>
                <p class="rv2-muted">{{ __('app.schedule_config_subtitle') }}</p>
            </header>
            <div class="rv2-schedule-grid">
                <label class="rv2-field wide">
                    <span>{{ __('app.schedule_name') }}</span>
                    <input name="schedule[name]" value="{{ $pfSchedule['name'] ?? __('app.monthly_training_report') }}" required>
                </label>
                <label class="rv2-field wide">
                    <span>{{ __('app.recipient') }}</span>
                    <input name="schedule[recipient]" type="email" value="{{ $pfSchedule['recipient'] ?? 'formation@paelo.ca' }}" required>
                </label>
                <label class="rv2-field">
                    <span>{{ __('app.frequency') }}</span>
                    @php $pfFreq = $pfSchedule['frequency'] ?? 'monthly'; @endphp
                    <select name="schedule[frequency]" id="frequency">
                        <option value="monthly" {{ $pfFreq === 'monthly' ? 'selected' : '' }}>{{ __('app.monthly') }}</option>
                        <option value="bimonthly" {{ $pfFreq === 'bimonthly' ? 'selected' : '' }}>{{ __('app.bimonthly') }}</option>
                        <option value="quarterly" {{ $pfFreq === 'quarterly' ? 'selected' : '' }}>{{ __('app.quarterly') }}</option>
                        <option value="semiannual" {{ $pfFreq === 'semiannual' ? 'selected' : '' }}>{{ __('app.semiannual') }}</option>
                        <option value="annual" {{ $pfFreq === 'annual' ? 'selected' : '' }}>{{ __('app.annual') }}</option>
                    </select>
                </label>
                <label class="rv2-field">
                    <span>{{ __('app.delivery_day') }}</span>
                    <select name="schedule[delivery_day]">
                        <option>{{ __('app.first_day_of_month') }}</option>
                        <option>{{ __('app.first_monday') }}</option>
                        <option>{{ __('app.last_friday') }}</option>
                    </select>
                </label>
                <label class="rv2-field rv2-server-time">
                    <span>{{ __('app.execution_time') }}</span>
                    <input type="time" value="00:00" disabled>
                    <small>{{ __('app.locked_time_explanation') }}</small>
                </label>
                <label class="rv2-field">
                    <span>{{ __('app.format') }}</span>
                    @php $pfFmt = $pfSchedule['format'] ?? 'pdf_csv'; @endphp
                    <select name="schedule[format]">
                        <option value="pdf_csv" {{ $pfFmt === 'pdf_csv' ? 'selected' : '' }}>PDF + CSV</option>
                        <option value="pdf" {{ $pfFmt === 'pdf' ? 'selected' : '' }}>PDF</option>
                        <option value="csv" {{ $pfFmt === 'csv' ? 'selected' : '' }}>CSV</option>
                    </select>
                </label>
            </div>

            {{-- Mode de période couverte --}}
            <div class="rv2-period-options" style="display:flex;gap:12px;margin-top:14px;flex-wrap:wrap;">
                <label class="rv2-period-option" style="flex:1;min-width:220px;padding:12px;border:1px solid #dfe5e9;border-radius:8px;cursor:pointer;">
                    <input type="radio" name="period_mode" value="previous" checked onchange="rv2TogglePeriodMode()">
                    <strong>↶ {{ __('app.previous_period') }}</strong>
                    <small style="display:block;color:#7b8998;margin-top:4px;">{{ __('app.previous_period_hint') }}</small>
                </label>
                <label class="rv2-period-option" style="flex:1;min-width:220px;padding:12px;border:1px solid #dfe5e9;border-radius:8px;cursor:pointer;">
                    <input type="radio" name="period_mode" value="cumulative" onchange="rv2TogglePeriodMode()">
                    <strong>↗ {{ __('app.cumulative_since_date') }}</strong>
                    <small style="display:block;color:#7b8998;margin-top:4px;">{{ __('app.cumulative_hint') }}</small>
                </label>
            </div>
            <label class="rv2-field" id="rv2-cumulative-field" style="max-width:260px;margin-top:12px;display:none;">
                <span>{{ __('app.cumulative_start_date') }}</span>
                <input type="date" name="cumulative_start" value="{{ date('Y') }}-01-01">
            </label>
        </section>
        @endif

        {{-- Indicateurs --}}
        <section class="rv2-config card">
            <header>
                <h2>{{ __('app.information_to_display') }}</h2>
                <p class="rv2-muted">{{ __('app.select_one_or_more_indicators') }}</p>
            </header>
            <div class="rv2-metric-grid">
                <label class="rv2-check-card {{ in_array('trainings', $pfMetrics) ? 'selected' : '' }}">
                    <input type="checkbox" name="metrics[]" value="trainings" {{ in_array('trainings', $pfMetrics) ? 'checked' : '' }}>
                    <div>
                        <strong>{{ __('app.number_of_trainings') }}</strong>
                        <small>{{ __('app.assignments_completions_performance') }}</small>
                    </div>
                </label>
                <label class="rv2-check-card {{ in_array('hours_scheduled', $pfMetrics) ? 'selected' : '' }}">
                    <input type="checkbox" name="metrics[]" value="hours_scheduled" {{ in_array('hours_scheduled', $pfMetrics) ? 'checked' : '' }}>
                    <div>
                        <strong>{{ __('app.scheduled_hours') }}</strong>
                        <small>{{ __('app.total_planned_duration') }}</small>
                    </div>
                </label>
                <label class="rv2-check-card {{ in_array('hours_real', $pfMetrics) ? 'selected' : '' }}">
                    <input type="checkbox" name="metrics[]" value="hours_real" {{ in_array('hours_real', $pfMetrics) ? 'checked' : '' }}>
                    <div>
                        <strong>{{ __('app.hours_real') }}</strong>
                        <small>{{ __('app.time_actually_spent') }}</small>
                    </div>
                </label>
            </div>
        </section>

        {{-- Période et catégories --}}
        <section class="rv2-config card">
            <header>
                <h2>{{ __('app.period_and_categories') }}</h2>
            </header>
            @if ($mode === 'instant')
            <div class="rv2-period">
                <label class="rv2-field">
                    <span>{{ __('app.start_date') }}</span>
                    <input type="date" name="date_from" value="{{ $pfDateFrom }}" required>
                </label>
                <span class="rv2-arrow">→</span>
                <label class="rv2-field">
                    <span>{{ __('app.end_date') }}</span>
                    <input type="date" name="date_to" value="{{ $pfDateTo }}" required>
                </label>
            </div>
            @else
            <div class="rv2-preview">
                ◷ {{ __('app.period_calculated_automatically') }}
            </div>
            <input type="hidden" name="date_from" value="{{ $pfDateFrom }}">
            <input type="hidden" name="date_to" value="{{ $pfDateTo }}">
            @endif

            <div class="rv2-type-grid">
                @foreach ($training_types as $key => $label)
                @php $typeChecked = ($pfTypes === null) ? true : in_array((string) $key, array_map('strval', $pfTypes)); @endphp
                <label class="rv2-check-card {{ $typeChecked ? 'selected' : '' }}" data-type-key="{{ $key }}">
                    <input type="checkbox" name="types[]" value="{{ $key }}" {{ $typeChecked ? 'checked' : '' }} onchange="rv2OnTypeChange(this)">
                    <div><strong>{{ $label }}</strong></div>
                </label>
                @endforeach
            </div>

            {{-- Formations incluses dans chaque catégorie --}}
            <div class="rv2-training-scope-head">
                <div>
                    <h3>{{ __('app.trainings_included_per_category') }}</h3>
                    <p class="rv2-muted">{{ __('app.trainings_scope_subtitle') }}</p>
                </div>
                <span id="rv2-training-selection-summary" class="rv2-muted"></span>
            </div>
            <div id="rv2-training-scope" class="rv2-training-scope"></div>
        </section>

        {{-- Filtres avancés --}}
        <section class="rv2-config card">
            <header>
                <h2>{{ __('app.advanced_filters') }}</h2>
                <p class="rv2-muted">{{ __('app.filters_become_columns') }}</p>
            </header>
            <div class="rv2-filters">
                <div class="rv2-filter">
                    <label>{{ __('app.department') }}</label>
                    <select name="filters[department_id][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('department_id'); @endphp
                        @foreach ($filter_options['departments'] as $dept)
                        <option value="{{ $dept->id }}" {{ in_array((string) $dept->id, $sel) ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('app.subdepartment') }}</label>
                    <select name="filters[subdepartment_id][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('subdepartment_id'); @endphp
                        @foreach ($filter_options['subdepartments'] as $sub)
                        <option value="{{ $sub->id }}" {{ in_array((string) $sub->id, $sel) ? 'selected' : '' }}>{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('app.employer') }}</label>
                    <select name="filters[employer_id][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('employer_id'); @endphp
                        @foreach ($filter_options['employers'] as $emp)
                        <option value="{{ $emp->id }}" {{ in_array((string) $emp->id, $sel) ? 'selected' : '' }}>{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('app.location_division') }}</label>
                    <select name="filters[location_id][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('location_id'); @endphp
                        @foreach ($filter_options['locations'] as $loc)
                        <option value="{{ $loc->id }}" {{ in_array((string) $loc->id, $sel) ? 'selected' : '' }}>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('app.team') }}</label>
                    <select name="filters[team_id][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('team_id'); @endphp
                        @foreach ($filter_options['teams'] as $team)
                        <option value="{{ $team->id }}" {{ in_array((string) $team->id, $sel) ? 'selected' : '' }}>{{ $team->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.sex') }}</label>
                    <select name="filters[sex][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('sex'); @endphp
                        <option value="0" {{ in_array('0', $sel) ? 'selected' : '' }}>{{ __('users.male') }}</option>
                        <option value="1" {{ in_array('1', $sel) ? 'selected' : '' }}>{{ __('users.female') }}</option>
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.lang') }}</label>
                    <select name="filters[lang][]" multiple class="select2 rv2-select">
                        @php $langs = \App\Models\Langs::all(); $sel = $pfFilterVals('lang'); @endphp
                        @foreach ($langs as $lang)
                        <option value="{{ $lang->id }}" {{ in_array((string) $lang->id, $sel) ? 'selected' : '' }}>{{ $lang->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('app.status') }}</label>
                    @php $pfUserStatus = $pfFilters['user_status'] ?? ''; @endphp
                    <select name="filters[user_status]" class="select2 rv2-select">
                        <option value="">{{ __('app.all') }}</option>
                        <option value="active" {{ $pfUserStatus === 'active' ? 'selected' : '' }}>{{ __('app.active') }}</option>
                        <option value="inactive" {{ $pfUserStatus === 'inactive' ? 'selected' : '' }}>{{ __('app.inactive') }}</option>
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('app.employee_category') }}</label>
                    <select name="filters[employe_category_id][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('employe_category_id'); @endphp
                        @foreach ($filter_options['employe_categories'] as $cat)
                        <option value="{{ $cat->id }}" {{ in_array((string) $cat->id, $sel) ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.section') }}</label>
                    <select name="filters[section_id][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('section_id'); @endphp
                        @foreach ($filter_options['sections'] as $section)
                        <option value="{{ $section->id }}" {{ in_array((string) $section->id, $sel) ? 'selected' : '' }}>{{ $section->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.job') }}</label>
                    <select name="filters[work_id][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('work_id'); @endphp
                        @foreach ($filter_options['works'] as $work)
                        <option value="{{ $work->id }}" {{ in_array((string) $work->id, $sel) ? 'selected' : '' }}>{{ $work->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.sub_posts') }}</label>
                    <select name="filters[subjob_id][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('subjob_id'); @endphp
                        @foreach ($filter_options['subjobs'] as $subjob)
                        <option value="{{ $subjob->id }}" {{ in_array((string) $subjob->id, $sel) ? 'selected' : '' }}>{{ $subjob->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.job_family') }}</label>
                    <select name="filters[job_family_id][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('job_family_id'); @endphp
                        @foreach ($filter_options['job_families'] as $jf)
                        <option value="{{ $jf->id }}" {{ in_array((string) $jf->id, $sel) ? 'selected' : '' }}>{{ $jf->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.job_status') }}</label>
                    <select name="filters[job_status][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('job_status'); @endphp
                        @foreach ($filter_options['work_statuses'] as $ws)
                        <option value="{{ $ws->id }}" {{ in_array((string) $ws->id, $sel) ? 'selected' : '' }}>{{ $ws->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.supervisor') }}</label>
                    <select name="filters[supervisor_id][]" multiple class="select2 rv2-select">
                        @php $sel = $pfFilterVals('supervisor_id'); @endphp
                        @foreach ($filter_options['supervisors'] as $sup)
                        <option value="{{ $sup->id }}" {{ in_array((string) $sup->id, $sel) ? 'selected' : '' }}>{{ $sup->lname }} {{ $sup->fname }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        {{-- Actions --}}
        <div class="rv2-actions">
            <a href="{{ route('reporting-v2.choice', [$locale]) }}" class="btn btn-secondary">{{ __('app.cancel') }}</a>
            <button type="submit" class="btn btn-primary">
                {{ $mode === 'instant' ? __('app.generate_report') : __('app.activate_and_preview') }} →
            </button>
        </div>
    </form>
</div>

<script>
document.querySelectorAll('.rv2-check-card input[type="checkbox"]').forEach(cb => {
    cb.addEventListener('change', function() {
        this.closest('.rv2-check-card').classList.toggle('selected', this.checked);
    });
});

// Affiche/masque le champ "date de début du cumul" selon le mode de période
function rv2TogglePeriodMode() {
    var cumulative = document.querySelector('input[name="period_mode"]:checked');
    var field = document.getElementById('rv2-cumulative-field');
    if (field && cumulative) {
        field.style.display = cumulative.value === 'cumulative' ? '' : 'none';
    }
}
document.addEventListener('DOMContentLoaded', rv2TogglePeriodMode);

// ============================================================
// Sélection des formations par catégorie
// ============================================================
var rv2TrainingsByType = @json($trainings_by_type ?? []);
var rv2TypeLabels = @json($training_types ?? []);
// Etat : { "cat|plat": null (toutes) | [ids...] (spécifiques) }
// Pré-rempli depuis les paramètres mémorisés (session) : si une catégorie a des
// formations spécifiques choisies, on initialise son tableau d'ids.
var rv2TrainingSelections = (function() {
    var prefill = @json($pfTrainingIds ?? []);
    var state = {};
    for (var key in prefill) {
        if (Object.prototype.hasOwnProperty.call(prefill, key)) {
            var ids = prefill[key];
            if (Array.isArray(ids)) {
                state[key] = ids.map(String);
            }
        }
    }
    return state;
})();

var rv2Labels = {
    all: @json(__('app.all_trainings_of_this_category')),
    choose: @json(__('app.choose_some_trainings')),
    search: @json(__('app.search_in_this_category')),
    selected: @json(__('app.selected')),
    on: @json(__('app.on_word')),
    noTraining: @json(__('app.no_training_available')),
};

function rv2SelectedTypes() {
    return Array.from(document.querySelectorAll('#reportForm input[name="types[]"]:checked')).map(i => i.value);
}

function rv2OnTypeChange(input) {
    input.closest('.rv2-check-card').classList.toggle('selected', input.checked);
    rv2RenderTrainingScope();
}

function rv2SetTrainingMode(typeKey, scope) {
    rv2TrainingSelections[typeKey] = (scope === 'all') ? null : [];
    rv2RenderTrainingScope();
}

function rv2ToggleTraining(typeKey, trainingId, checked) {
    var selected = Array.isArray(rv2TrainingSelections[typeKey]) ? rv2TrainingSelections[typeKey].slice() : [];
    trainingId = String(trainingId);
    if (checked) {
        if (selected.indexOf(trainingId) === -1) selected.push(trainingId);
    } else {
        selected = selected.filter(id => id !== trainingId);
    }
    rv2TrainingSelections[typeKey] = selected;
    rv2UpdateScopeSummary();
    // Mettre à jour le compteur de la catégorie sans re-render complet
    var block = document.querySelector('.rv2-scope-category[data-type-key="' + CSS.escape(typeKey) + '"]');
    if (block) {
        var available = (rv2TrainingsByType[typeKey] || []).length;
        var countEl = block.querySelector('.rv2-scope-count');
        if (countEl) countEl.textContent = selected.length + ' ' + rv2Labels.on + ' ' + available;
    }
}

function rv2FilterTrainingList(input, typeKey) {
    var q = input.value.toLowerCase();
    var list = input.closest('.rv2-scope-body').querySelector('.rv2-training-list');
    list.querySelectorAll('.rv2-training-item').forEach(function(item) {
        item.style.display = item.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
    });
}

function rv2UpdateScopeSummary() {
    var types = rv2SelectedTypes();
    var specific = 0, all = 0;
    types.forEach(function(t) {
        if (Array.isArray(rv2TrainingSelections[t])) specific++;
        else all++;
    });
    var summary = document.getElementById('rv2-training-selection-summary');
    if (summary) {
        summary.textContent = types.length + ' ' + rv2Labels.selected.toLowerCase();
    }
}

function rv2RenderTrainingScope() {
    var types = rv2SelectedTypes();
    var container = document.getElementById('rv2-training-scope');
    if (!container) return;

    // Mémoriser les accordéons actuellement ouverts pour les rouvrir après re-render,
    // afin de ne pas refermer la catégorie quand on sélectionne un mode / une formation.
    var openKeys = {};
    container.querySelectorAll('details.rv2-scope-category[open]').forEach(function(d) {
        openKeys[d.getAttribute('data-type-key')] = true;
    });

    container.innerHTML = types.map(function(typeKey) {
        var available = rv2TrainingsByType[typeKey] || [];
        var label = rv2TypeLabels[typeKey] || typeKey;
        var selection = rv2TrainingSelections[typeKey];
        var custom = Array.isArray(selection);
        var selectedCount = custom ? selection.length : available.length;
        var safeKey = typeKey.replace(/"/g, '&quot;');

        var itemsHtml = available.map(function(tr) {
            var checked = custom && selection.indexOf(String(tr.id)) !== -1;
            var name = (tr.prefix ? tr.prefix + ' - ' : '') + tr.name;
            return '<label class="rv2-training-item">' +
                '<input type="checkbox" ' + (checked ? 'checked' : '') + ' ' + (custom ? '' : 'disabled') +
                ' onchange="rv2ToggleTraining(\'' + safeKey + '\',\'' + tr.id + '\',this.checked)">' +
                '<span>' + rv2Escape(name) + '</span>' +
                (custom ? '<input type="hidden" name="training_ids[' + safeKey + '][]" value="' + tr.id + '" class="rv2-ti-hidden" data-id="' + tr.id + '"' + (checked ? '' : ' disabled') + '>' : '') +
                '</label>';
        }).join('');

        if (available.length === 0) {
            itemsHtml = '<p class="rv2-muted" style="padding:8px;">' + rv2Labels.noTraining + '</p>';
        }

        var isOpen = openKeys[safeKey] ? ' open' : '';
        return '<details class="rv2-scope-category" data-type-key="' + safeKey + '"' + isOpen + '>' +
            '<summary class="rv2-scope-summary"><strong>' + rv2Escape(label) + '</strong>' +
            '<span class="rv2-scope-count">' + selectedCount + ' ' + rv2Labels.on + ' ' + available.length + '</span></summary>' +
            '<div class="rv2-scope-body">' +
                '<div class="rv2-scope-modes">' +
                    '<label class="rv2-scope-radio ' + (!custom ? 'active' : '') + '">' +
                        '<input type="radio" name="scope_mode_' + safeKey + '" ' + (!custom ? 'checked' : '') + ' onchange="rv2SetTrainingMode(\'' + safeKey + '\',\'all\')"> ' + rv2Labels.all +
                    '</label>' +
                    '<label class="rv2-scope-radio ' + (custom ? 'active' : '') + '">' +
                        '<input type="radio" name="scope_mode_' + safeKey + '" ' + (custom ? 'checked' : '') + ' onchange="rv2SetTrainingMode(\'' + safeKey + '\',\'custom\')"> ' + rv2Labels.choose +
                    '</label>' +
                '</div>' +
                (custom && available.length > 0 ? '<input type="text" class="form-control form-control-sm rv2-scope-search" placeholder="' + rv2Labels.search + '..." oninput="rv2FilterTrainingList(this,\'' + safeKey + '\')">' : '') +
                '<div class="rv2-training-list">' + itemsHtml + '</div>' +
            '</div>' +
        '</details>';
    }).join('');

    // Synchroniser l'état disabled des inputs cachés avec les checkboxes
    container.querySelectorAll('.rv2-training-item input[type="checkbox"]').forEach(function(cb) {
        cb.addEventListener('change', function() {
            var hidden = cb.parentElement.querySelector('.rv2-ti-hidden');
            if (hidden) hidden.disabled = !cb.checked;
        });
    });

    rv2UpdateScopeSummary();
}

function rv2Escape(str) {
    var div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

document.addEventListener('DOMContentLoaded', rv2RenderTrainingScope);
</script>
@push('scripts')
<script>
$(function() {
    // Détruire l'init automatique de select2.init.js puis ré-initialiser avec nos options
    $('.rv2-select').each(function() {
        var $select = $(this);
        // Détruire si déjà initialisé
        if ($select.hasClass('select2-hidden-accessible')) {
            $select.select2('destroy');
        }
        // Ré-initialiser avec les bonnes options
        $select.select2({
            placeholder: "{{ __('app.all_values') }}",
            allowClear: true,
            width: '100%',
            closeOnSelect: false
        });
    });

    // Ajouter bouton "Sélectionner tout" / "Effacer" à chaque filtre multiple
    $('.rv2-filter select[multiple]').each(function() {
        var $select = $(this);
        var $wrapper = $select.closest('.rv2-filter');
        var $btnGroup = $('<div class="mt-1" style="display:flex;gap:4px;"></div>');
        var $selectAll = $('<button type="button" class="btn btn-xs btn-outline-secondary" style="font-size:9px;padding:2px 6px;">{{ __("app.select_all") }}</button>');
        var $clearAll = $('<button type="button" class="btn btn-xs btn-outline-danger" style="font-size:9px;padding:2px 6px;">{{ __("app.clear") }}</button>');

        $selectAll.on('click', function() {
            $select.find('option').prop('selected', true);
            $select.trigger('change');
        });
        $clearAll.on('click', function() {
            $select.val(null).trigger('change');
        });

        $btnGroup.append($selectAll).append($clearAll);
        $wrapper.append($btnGroup);
    });
});
</script>
@endpush
@endsection
