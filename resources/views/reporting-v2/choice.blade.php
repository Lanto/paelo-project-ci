@extends('layouts.app-bo')
@section('title', __('app.training_reports') . ' V2')
@section('content')
<link rel="stylesheet" href="{{ asset('css/reporting-v2.css') }}">
<div class="main-content container-fluid">
    <div class="rv2-crumb">
        <a href="{{ route('tm-view.index', [$locale]) }}">{{ __('menus.dashboard') }}</a> / {{ __('app.training_reports') }}
    </div>
    <div class="rv2-choice-head">
        <span class="rv2-eyebrow">{{ strtoupper(__('app.reports_and_analyses')) }}</span>
        <h1>{{ __('app.what_do_you_want_to_create') }}</h1>
        <p class="rv2-muted">{{ __('app.choose_instant_or_scheduled_report') }}</p>
    </div>
    <section class="rv2-choice-grid">
        <a href="{{ route('reporting-v2.builder', [$locale, 'mode' => 'instant', 'fresh' => 1]) }}" class="rv2-choice instant">
            <span class="rv2-choice-icon">▥</span>
            <small>{{ strtoupper(__('app.instant_report')) }}</small>
            <h2>{{ __('app.apply_filters_and_see_results') }}</h2>
            <p class="rv2-muted">{{ __('app.instant_report_description') }}</p>
            <ul>
                <li>{{ __('app.dates_chosen_manually') }}</li>
                <li>{{ __('app.results_available_immediately') }}</li>
                <li>{{ __('app.optional_save') }}</li>
            </ul>
            <strong>{{ __('app.create_instant_report') }} →</strong>
        </a>
        <a  href="{{ route('reporting-v2.builder', [$locale, 'mode' => 'scheduled', 'fresh' => 1]) }}" class="rv2-choice scheduled" style='pointer-events:none'>
            <span class="rv2-choice-icon">◷</span>
            <small>{{ strtoupper(__('app.scheduled_report')) }} <span style='color:red'>(En cours de développement / Under development)</span></small>
            <h2>{{ __('app.schedule_results_from_start') }}</h2>
            <p class="rv2-muted">{{ __('app.scheduled_report_description') }}</p>
            <ul>
                <li>{{ __('app.monthly_to_annual') }}</li>
                <li>{{ __('app.previous_or_cumulative_period') }}</li>
                <li>{{ __('app.automatic_send') }}</li>
            </ul>
            <strong>{{ __('app.create_scheduled_report') }} →</strong>
        </a>
    </section>

    @if ($saved_reports->count() > 0)
    <section class="rv2-saved card mt-4">
        <h2>{{ __('app.my_reports_and_schedules') }}</h2>
        <div class="rv2-saved-list">
            @foreach ($saved_reports as $report)
            <div class="rv2-saved-item">
                <a href="{{ route('reporting-v2.load', [$locale, $report->id]) }}" class="d-flex align-items-center gap-3" style="flex:1;text-decoration:none;color:inherit;">
                    <div>
                        <strong>{{ $report->name }}</strong>
                        <small>{{ $report->mode === 'instant' ? __('app.instant_report') : __('app.scheduled_report') }} — {{ $report->created_at->format('Y-m-d H:i') }}</small>
                    </div>
                </a>
                <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('reporting-v2.load', [$locale, $report->id]) }}" class="btn btn-sm btn-outline-primary">{{ __('app.open') }}</a>
                    <a href="{{ route('reporting-v2.edit', [$locale, $report->id]) }}" class="btn btn-sm btn-outline-secondary">✎ {{ __('app.edit') }}</a>
                    <form action="{{ route('reporting-v2.destroy', [$locale, $report->id]) }}" method="POST" onsubmit="return confirm('{{ __('app.are_you_sure') }}')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="ti ti-trash"></i></button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
