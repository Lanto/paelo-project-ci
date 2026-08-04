@extends('layouts.app-bo')
@section('title', __('app.training'))
@section('content')
@php
    $statusFilter = $statusFilter ?? request('status', 'active');
    $sortUrl = function (string $column) use ($statusFilter): string {
        return request()->fullUrlWithQuery([
            'sort_by' => $column,
            'sort_dir' => (request('sort_by', 'fname') === $column && request('sort_dir', 'asc') === 'asc') ? 'desc' : 'asc',
            'status' => $statusFilter,
        ]);
    };
    $sortIcon = function (string $column): string {
        if (request('sort_by', 'fname') !== $column) {
            return '';
        }
        return request('sort_dir', 'asc') === 'asc'
            ? '<i class="ti ti-chevron-up"></i>'
            : '<i class="ti ti-chevron-down"></i>';
    };
@endphp
<style>
    .table thead th a.sortable-col {
        color: inherit;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }
    .table thead th a.sortable-col:hover {
        text-decoration: underline;
    }
</style>
    <div class="main-content container-fluid">
        <section>
            <div class="card">
                <div class="card-header">
                    <h4>{{ __('app.trainee_list') }}</h4>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('users.mytrainees', $locale) }}" class="mb-3" id="filterForm">
                        <input type="hidden" name="sort_by" value="{{ request('sort_by', 'fname') }}">
                        <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'asc') }}">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <div class="d-flex gap-2">
                                    <div style="flex: 1;">
                                        <select name="search" id="traineeFilter" class="form-control select2" style="width: 100%;">
                                            <option value="">{{ __('app.select') }}</option>
                                            @foreach($allTrainees as $trainee)
                                                <option value="{{ $trainee->id }}" {{ ($search ?? '') == $trainee->id ? 'selected' : '' }}>
                                                    {{ $trainee->fname }} {{ $trainee->lname }}
                                                    @if(!empty($trainee->uid))
                                                        [{{ str_pad($trainee->uid, 3, '0', STR_PAD_LEFT) }}]
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <select name="status" id="statusFilter" class="form-select">
                                    <option value="active" {{ $statusFilter === 'active' ? 'selected' : '' }}>{{ __('users.active') }}</option>
                                    <option value="inactive" {{ $statusFilter === 'inactive' ? 'selected' : '' }}>{{ __('users.inactive') }}</option>
                                    <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>{{ __('app.all') }}</option>
                                </select>
                            </div>
                            <div class="col-md-auto">
                                @if(($search ?? '') || $statusFilter !== 'active')
                                    <a href="{{ route('users.mytrainees', $locale) }}" class="btn btn-secondary" style="white-space: nowrap;">
                                        <iconify-icon icon="ph:x-bold"></iconify-icon>
                                        {{ __('app.reset') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>
                                    <a href="{{ $sortUrl('fname') }}" class="sortable-col">
                                        {{ __('app.trainee_list') }}
                                        {!! $sortIcon('fname') !!}
                                    </a>
                                </th>
                                <th>{{ __('app.status') }}</th>
                                @if($isSupervisor || $isInstructor)
                                    <th>{{ __('app.progress') }}</th>
                                    <th>{{ __('app.attestations') }}</th>
                                    <th>{{ __('app.certifications') }}</th>
                                    <th>{{ __('app.time_spent') }}</th>
                                @endif
                                <th>{{ __('app.actions') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($trainees as $trainee)
                                <tr>
                                    <td>
                                        {{ $trainee->fname }} {{ $trainee->lname }}
                                        @if(!empty($trainee->uid))
                                            [{{ str_pad($trainee->uid, 3, '0', STR_PAD_LEFT) }}]
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $isActive = in_array((int) $trainee->status, \App\Models\User::STATUSES_ACTIVE, true);
                                        @endphp
                                        <span class="badge {{ $isActive ? 'bg-success' : 'bg-danger' }}">
                                            {{ \App\Models\User::statusLabel((int) $trainee->status) }}
                                        </span>
                                    </td>
                                    
                                @if($isSupervisor || $isInstructor)
                                    <td>
                                        @if($isSupervisor)
                                            @php
                                                    $progress = \App\Models\TrackRecord::where('trainee', 3)
                                                    ->join('user_training', 'track_record.user_training_id', '=', 'user_training.id')
                                                    ->join('supervisors', 'user_training.id', '=', 'supervisors.user_training_id')
                                                    ->where('user_training.user_id', $trainee->id)
                                                    ->where('supervisors.user_id', auth()->user()->id)
                                                
                                                    ->count();

                                                $total = \App\Models\TrackRecord::join('user_training', 'track_record.user_training_id', '=', 'user_training.id')
                                                    ->join('training', 'user_training.training_id', '=', 'training.id')
                                                    ->join('supervisors', 'user_training.id', '=', 'supervisors.user_training_id')
                                                    ->where('user_training.user_id', $trainee->id)
                                                    ->where('supervisors.user_id', auth()->user()->id)
                                                    ->where('training.category_id', 3)
                                                    ->count();

                                                $percentage = $total > 0 ? round(($progress / $total) * 100) : 0;
                                            @endphp

                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-primary" role="progressbar" 
                                                    style="width: {{ $percentage }}%; height: 20px;" 
                                                    aria-valuenow="{{ $percentage }}" 
                                                    aria-valuemin="0" 
                                                    aria-valuemax="100">
                                                    {{ $percentage }}%
                                                </div>
                                            </div>
                                        @endif
                                        @if($isInstructor)
                                            @php
                                                $progress = \App\Models\TrackRecord::where('trainee', 3)
                                                    ->join('user_training', 'track_record.user_training_id', '=', 'user_training.id')
                                                    ->join('instructors', 'user_training.id', '=', 'instructors.user_training_id')
                                                    ->where('user_training.user_id', $trainee->id)
                                                    ->where('instructors.user_id', auth()->user()->id)
                                                
                                                    ->count();

                                                $total = \App\Models\TrackRecord::join('user_training', 'track_record.user_training_id', '=', 'user_training.id')
                                                    ->join('training', 'user_training.training_id', '=', 'training.id')
                                                    ->join('instructors', 'user_training.id', '=', 'instructors.user_training_id')
                                                    ->where('user_training.user_id', $trainee->id)
                                                    ->where('instructors.user_id', auth()->user()->id)
                                                    ->where('training.category_id', 3)
                                                    ->count();

                                                $percentage = $total > 0 ? round(($progress / $total) * 100) : 0;
                                            @endphp

                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-primary" role="progressbar" 
                                                    style="width: {{ $percentage }}%; height: 20px;" 
                                                    aria-valuenow="{{ $percentage }}" 
                                                    aria-valuemin="0" 
                                                    aria-valuemax="100">
                                                    {{ $percentage }}%
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                    <td></td>   
                                    <td></td>
                                    <td></td>
                                @endif
                                    <td>
                                        <a href="{{ route('users.traineedetails', [$locale, 'trainee_id' => $trainee->id]) }}" class="btn btn-sm btn-primary">
                                            <iconify-icon icon="ph:select"></iconify-icon>
                                            {{ __('app.select') }}
                                        </a>

                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="{{ ($isSupervisor || $isInstructor) ? 7 : 3 }}" class="text-center">{{ __('app.no_trainees_found') }}</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
        </section>
    </div>

    @include('lib.training-confirm-dialog')
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('#traineeFilter').select2({
            placeholder: '{{ __('app.search_by_name_or_family_name_or_matricule_id') }}',
            allowClear: true,
            width: '100%',
            language: {
                noResults: function() {
                    return '{{ __('app.no_results_found') }}';
                },
                searching: function() {
                    return '{{ __('app.search') }}...';
                }
            }
        });

        // Auto-submit on change
        $('#traineeFilter').on('change', function() {
            $('#filterForm').submit();
        });

        $('#statusFilter').on('change', function() {
            $('#filterForm').submit();
        });
    });
</script>
@endpush
