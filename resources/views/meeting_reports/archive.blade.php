@extends('layouts.app-bo')
@section('title', __('meeting_reports.archive_title'))
@section('content')
@php
    use Illuminate\Support\Facades\Storage;
@endphp
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ __('meeting_reports.archive_title') }}</h4>
                <a href="{{ route('meeting-reports.create', [$locale, 'category_id' => $category_id]) }}" class="btn btn-info d-flex align-items-center gap-1">
                    <i class="ti ti-arrow-back-up"></i>
                    {{ __("app.back") }}
                </a>
            </div>
            <div class="card-body">
                @if($meeting_reports->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('meeting_reports.meeting_name') }}</th>
                                    <th>{{ __('meeting_reports.meeting_activity') }}</th>
                                    <th>{{ __('meeting_reports.meeting_date') }}</th>
                                    <th>{{ __('meeting_reports.duration_minutes') }}</th>
                                    <th>{{ __('meeting_reports.animator') }}</th>
                                    <th>{{ __('meeting_reports.participants') }}</th>
                                    <th>{{ __('meeting_reports.attachment') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($meeting_reports as $report)
                                    <tr>
                                        <td>{{ $report->meeting->meeting_name ?? '—' }}</td>
                                        <td>{{ $report->activity->meeting_activity_name ?? '—' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($report->meeting_date)->format('d/m/Y') }}</td>
                                        <td>{{ $report->duration_minutes }} {{ __('app.minutes') }}</td>
                                        <td>
                                            @if($report->creator)
                                                {{ $report->creator->lname }} {{ $report->creator->fname }}
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($report->users->isNotEmpty())
                                                @foreach($report->users as $user)
                                                    {{ $user->lname }} {{ $user->fname }}@if(!$loop->last)<br>@endif
                                                @endforeach
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($report->attachment_path)
                                                <a href="{{ Storage::url($report->attachment_path) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                                    {{ __('app.download') }}
                                                </a>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $meeting_reports->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <p class="text-muted mb-0">{{ __('meeting_reports.history_empty') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>

@endsection

