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
                <label class="rv2-check-card selected">
                    <input type="checkbox" name="types[]" value="{{ $key }}" checked>
                    <div><strong>{{ $label }}</strong></div>
                </label>
                @endforeach
            </div>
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
