@extends('layouts.app-bo')
@section('title', __('meeting_reports.create_meeting_report'))
@section('content')
@php
    use Illuminate\Support\Facades\Storage;
@endphp
<div class="main-content container-fluid">
    <section class="section">
        <div class="card" id="meeting-report">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __("meeting_reports.create_meeting_report") }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('admin.dashboard', $locale) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                        <div class="d-flex gap-2">
                            <a href="{{ route('meetings.index', $locale) }}" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-list fs-4"></i>
                                {{ __('meetings.title') }}
                            </a>
                            <a href="{{ route('meeting-activities.index', $locale) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-list fs-4"></i>
                                {{ __('meeting_activities.title') }}
                            </a>
                        </div>
                    </div>
                </div>
                <br />

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Informations de la réunion -->
                <form action="{{ route('meeting-reports.store', [$locale, $category_id]) }}" method="POST" enctype="multipart/form-data" id="form-meeting-report">
                    @csrf
                    <input type="hidden" name="category_id" value="{{ $category_id }}" />

                    <!-- Informations de la réunion -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select @error('meeting_id') is-invalid @enderror" id="meeting_id" name="meeting_id" aria-label="{{ __('meeting_reports.meeting_name') }}" required>
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($meetings as $meeting)
                                    <option value="{{ $meeting->id }}" {{ old('meeting_id') == $meeting->id ? 'selected' : '' }}>
                                        {{ $meeting->meeting_name }}
                                    </option>
                                    @endforeach
                                </select>
                                <label for="meeting_id">{{ __('meeting_reports.meeting_name') }} <span class="text-danger">*</span></label>
                                @error('meeting_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control @error('meeting_date') is-invalid @enderror" id="meeting_date" name="meeting_date" value="{{ old('meeting_date', date('Y-m-d')) }}" required>
                                <label for="meeting_date">{{ __('meeting_reports.meeting_date') }} <span class="text-danger">*</span></label>
                                @error('meeting_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select @error('meeting_activity_id') is-invalid @enderror" id="meeting_activity_id" name="meeting_activity_id" aria-label="{{ __('meeting_reports.meeting_activity') }}" required>
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($activities as $activity)
                                    <option value="{{ $activity->id }}" {{ old('meeting_activity_id') == $activity->id ? 'selected' : '' }}>
                                        {{ $activity->meeting_activity_name }}
                                    </option>
                                    @endforeach
                                </select>
                                <label for="meeting_activity_id">{{ __('meeting_reports.meeting_activity') }} <span class="text-danger">*</span></label>
                                @error('meeting_activity_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control @error('duration_minutes') is-invalid @enderror" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', 0) }}" min="0" required>
                                <label for="duration_minutes">{{ __('meeting_reports.duration_minutes') }} <span class="text-danger">*</span></label>
                                @error('duration_minutes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="attachment" class="form-label">{{ __('meeting_reports.attachment') }}</label>
                                <input type="file" class="form-control @error('attachment') is-invalid @enderror" id="attachment" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                                <small class="form-text text-muted">{{ __('meeting_reports.attachment_hint') }}</small>
                                @error('attachment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12 text-center">
                            <button type="submit" form="form-meeting-report" class="btn btn-success btn-lg">
                                <i class="ti ti-user-plus fs-4"></i>
                                {{ __('meeting_reports.select_participants') }}
                                @if($users_in_group_count > 0)
                                    <span class="badge bg-light text-dark ms-2">{{ $users_in_group_count }}</span>
                                @endif
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ __('meeting_reports.history_title') }}</h5>
            </div>
            @if($meeting_reports->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('meeting_reports.meeting_name') }}</th>
                                <th>{{ __('meeting_reports.meeting_activity') }}</th>
                                <th>{{ __('meeting_reports.meeting_date') }}</th>
                                <th>{{ __('meeting_reports.duration_minutes') }}</th>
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
            @else
                <div class="card-body">
                    <p class="text-muted mb-0">{{ __('meeting_reports.history_empty') }}</p>
                </div>
            @endif
        </div>
    </section>
</div>

@endsection

