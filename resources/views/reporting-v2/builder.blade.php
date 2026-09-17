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
                    <input name="schedule[name]" value="{{ __('app.monthly_training_report') }}" required>
                </label>
                <label class="rv2-field wide">
                    <span>{{ __('app.recipient') }}</span>
                    <input name="schedule[recipient]" type="email" value="formation@paelo.ca" required>
                </label>
                <label class="rv2-field">
                    <span>{{ __('app.frequency') }}</span>
                    <select name="schedule[frequency]" id="frequency">
                        <option value="monthly">{{ __('app.monthly') }}</option>
                        <option value="bimonthly">{{ __('app.bimonthly') }}</option>
                        <option value="quarterly">{{ __('app.quarterly') }}</option>
                        <option value="semiannual">{{ __('app.semiannual') }}</option>
                        <option value="annual">{{ __('app.annual') }}</option>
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
                    <select name="schedule[format]">
                        <option value="pdf_csv">PDF + CSV</option>
                        <option value="pdf">PDF</option>
                        <option value="csv">CSV</option>
                    </select>
                </label>
            </div>
        </section>
        @endif

        {{-- Indicateurs --}}
        <section class="rv2-config card">
            <header>
                <h2>{{ __('app.information_to_display') }}</h2>
                <p class="rv2-muted">{{ __('app.select_one_or_more_indicators') }}</p>
            </header>
            <div class="rv2-metric-grid">
                <label class="rv2-check-card selected">
                    <input type="checkbox" name="metrics[]" value="trainings" checked>
                    <div>
                        <strong>{{ __('app.number_of_trainings') }}</strong>
                        <small>{{ __('app.assignments_completions_performance') }}</small>
                    </div>
                </label>
                <label class="rv2-check-card">
                    <input type="checkbox" name="metrics[]" value="hours_scheduled">
                    <div>
                        <strong>{{ __('app.scheduled_hours') }}</strong>
                        <small>{{ __('app.total_planned_duration') }}</small>
                    </div>
                </label>
                <label class="rv2-check-card">
                    <input type="checkbox" name="metrics[]" value="hours_real">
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
                    <input type="date" name="date_from" value="{{ date('Y') }}-01-01" required>
                </label>
                <span class="rv2-arrow">→</span>
                <label class="rv2-field">
                    <span>{{ __('app.end_date') }}</span>
                    <input type="date" name="date_to" value="{{ date('Y-m-d') }}" required>
                </label>
            </div>
            @else
            <div class="rv2-preview">
                ◷ {{ __('app.period_calculated_automatically') }}
            </div>
            <input type="hidden" name="date_from" value="{{ date('Y') }}-01-01">
            <input type="hidden" name="date_to" value="{{ date('Y-m-d') }}">
            @endif

            <div class="rv2-type-grid">
                @foreach ($training_types as $key => $label)
                <label class="rv2-check-card selected" data-type-key="{{ $key }}">
                    <input type="checkbox" name="types[]" value="{{ $key }}" checked onchange="rv2OnTypeChange(this)">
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
                        @foreach ($filter_options['departments'] as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('app.subdepartment') }}</label>
                    <select name="filters[subdepartment_id][]" multiple class="select2 rv2-select">
                        @foreach ($filter_options['subdepartments'] as $sub)
                        <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('app.employer') }}</label>
                    <select name="filters[employer_id][]" multiple class="select2 rv2-select">
                        @foreach ($filter_options['employers'] as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('app.location_division') }}</label>
                    <select name="filters[location_id][]" multiple class="select2 rv2-select">
                        @foreach ($filter_options['locations'] as $loc)
                        <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('app.team') }}</label>
                    <select name="filters[team_id][]" multiple class="select2 rv2-select">
                        @foreach ($filter_options['teams'] as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.sex') }}</label>
                    <select name="filters[sex][]" multiple class="select2 rv2-select">
                        <option value="0">{{ __('users.male') }}</option>
                        <option value="1">{{ __('users.female') }}</option>
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.lang') }}</label>
                    <select name="filters[lang][]" multiple class="select2 rv2-select">
                        @php $langs = \App\Models\Langs::all(); @endphp
                        @foreach ($langs as $lang)
                        <option value="{{ $lang->id }}">{{ $lang->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('app.status') }}</label>
                    <select name="filters[user_status]" class="select2 rv2-select">
                        <option value="">{{ __('app.all') }}</option>
                        <option value="active">{{ __('app.active') }}</option>
                        <option value="inactive">{{ __('app.inactive') }}</option>
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('app.employee_category') }}</label>
                    <select name="filters[employe_category_id][]" multiple class="select2 rv2-select">
                        @foreach ($filter_options['employe_categories'] as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.section') }}</label>
                    <select name="filters[section_id][]" multiple class="select2 rv2-select">
                        @foreach ($filter_options['sections'] as $section)
                        <option value="{{ $section->id }}">{{ $section->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.job') }}</label>
                    <select name="filters[work_id][]" multiple class="select2 rv2-select">
                        @foreach ($filter_options['works'] as $work)
                        <option value="{{ $work->id }}">{{ $work->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.sub_posts') }}</label>
                    <select name="filters[subjob_id][]" multiple class="select2 rv2-select">
                        @foreach ($filter_options['subjobs'] as $subjob)
                        <option value="{{ $subjob->id }}">{{ $subjob->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.job_family') }}</label>
                    <select name="filters[job_family_id][]" multiple class="select2 rv2-select">
                        @foreach ($filter_options['job_families'] as $jf)
                        <option value="{{ $jf->id }}">{{ $jf->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.job_status') }}</label>
                    <select name="filters[job_status][]" multiple class="select2 rv2-select">
                        @foreach ($filter_options['work_statuses'] as $ws)
                        <option value="{{ $ws->id }}">{{ $ws->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rv2-filter">
                    <label>{{ __('users.supervisor') }}</label>
                    <select name="filters[supervisor_id][]" multiple class="select2 rv2-select">
                        @foreach ($filter_options['supervisors'] as $sup)
                        <option value="{{ $sup->id }}">{{ $sup->lname }} {{ $sup->fname }}</option>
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

// ============================================================
// Sélection des formations par catégorie
// ============================================================
var rv2TrainingsByType = @json($trainings_by_type ?? []);
var rv2TypeLabels = @json($training_types ?? []);
// Etat : { "cat|plat": null (toutes) | [ids...] (spécifiques) }
var rv2TrainingSelections = {};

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

        return '<details class="rv2-scope-category" data-type-key="' + safeKey + '">' +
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
