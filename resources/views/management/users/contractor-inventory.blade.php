@extends('layouts.app-bo')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('app.contractor_inventory') }}</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <form action="{{ route('users.contractor-inventory', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                        <table class="table table-hover text-nowrap" id="contractorTable">
                            <thead>
                                <tr>
                                    <th>{{ __('app.company') }}</th>
                                    <th>{{ __('app.last_name') }}</th>
                                    <th>{{ __('app.first_name') }}</th>
                                    <th>{{ __('app.training_service') }}</th>
                                    <th>{{ __('app.competency') }}</th>
                                    <th>{{ __('app.employer') }}</th>
                                    <th>{{ __('app.date') }}</th>
                                    <th>{{ __('app.validity') }}</th>
                                    <th>{{ __('app.certificate') }}</th>
                                    <th>{{ __('other.action') }}</th>
                                </tr>
                                <tr>
                                    <th>
                                        <input type="text"
                                               name="company"
                                               class="form-control form-control-sm"
                                               value="{{ request('company') }}"
                                               placeholder="{{ __('app.company') }}">
                                    </th>
                                    <th>
                                        <input type="text"
                                               name="last_name"
                                               class="form-control form-control-sm"
                                               value="{{ request('last_name') }}"
                                               placeholder="{{ __('app.last_name') }}">
                                    </th>
                                    <th>
                                        <input type="text"
                                               name="first_name"
                                               class="form-control form-control-sm"
                                               value="{{ request('first_name') }}"
                                               placeholder="{{ __('app.first_name') }}">
                                    </th>
                                    <th>
                                        <input type="text"
                                               name="training_service"
                                               class="form-control form-control-sm"
                                               value="{{ request('training_service') }}"
                                               placeholder="{{ __('app.training_service') }}">
                                    </th>
                                    <th>
                                        <input type="text"
                                               name="competency"
                                               class="form-control form-control-sm"
                                               value="{{ request('competency') }}"
                                               placeholder="{{ __('app.competency') }}">
                                    </th>
                                    <th>
                                        <input type="text"
                                               name="employer"
                                               class="form-control form-control-sm"
                                               value="{{ request('employer') }}"
                                               placeholder="{{ __('app.employer') }}">
                                    </th>
                                    <th>
                                        <input type="text"
                                               name="date"
                                               class="form-control form-control-sm"
                                               value="{{ request('date') }}"
                                               placeholder="YYYY-MM-DD">
                                    </th>
                                    <th>
                                        <select name="validity" class="form-select form-select-sm">
                                            <option value="">&nbsp;</option>
                                            <option value="valid" {{ request('validity') === 'valid' ? 'selected' : '' }}>{{ __('app.valid') }}</option>
                                            <option value="expired" {{ request('validity') === 'expired' ? 'selected' : '' }}>{{ __('app.expired') }}</option>
                                        </select>
                                    </th>
                                    <th>
                                        <select name="certificate" class="form-select form-select-sm">
                                            <option value="">&nbsp;</option>
                                            <option value="1" {{ request('certificate') === '1' ? 'selected' : '' }}>{{ __('app.yes') }}</option>
                                            <option value="0" {{ request('certificate') === '0' ? 'selected' : '' }}>{{ __('app.no') }}</option>
                                        </select>
                                    </th>
                                    <th>
                                        <div class="d-flex gap-1">
                                            <button type="submit" class="btn btn-primary btn-sm" title="{{ __('app.search') }}">
                                                <i class="fas fa-search"></i>
                                            </button>
                                            @if(request()->hasAny(['company', 'last_name', 'first_name', 'training_service', 'competency', 'employer', 'date', 'validity', 'certificate']))
                                                <a href="{{ route('users.contractor-inventory', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary btn-sm" title="{{ __('groups.clear') }}">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($competencyUsers as $competency)
                                <tr>
                                    <td>{{ optional($competency->company)->name }}</td>
                                    <td>{{ optional($competency->user)->lname }}</td>
                                    <td>{{ optional($competency->user)->fname }}</td>
                                    <td>{{ optional($competency->service)->name }}</td>
                                    <td>{{ optional($competency->competency)->name }}</td>
                                    <td>{{ optional(optional($competency->user)->employer)->name }}</td>
                                    <td>{{ $competency->date ? date('Y-m-d', strtotime($competency->date)) : '-' }}</td>
                                    <td>
                                        @php
                                            $refreshDate = $competency->date
                                                ? date('Y-m-d', strtotime('+'.$competency->validity.' years', strtotime($competency->date)))
                                                : null;
                                        @endphp
                                        @if($competency->date)
                                            @if($refreshDate > date('Y-m-d'))
                                                <span class="badge bg-success">{{ __('app.valid') }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ __('app.expired') }}</span>
                                            @endif
                                        @else
                                            <span class="badge badge-secondary">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($competency->certification)
                                            <span class="badge bg-success">{{ __('app.yes') }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ __('app.no') }}</span>
                                        @endif
                                    </td>
                                    <td></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted">{{ __('other.no_results_found') }}</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </form>
                </div>
                <div class="card-footer d-flex justify-content-center">
                    {{ $competencyUsers->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .table th {
        background-color: #f4f6f9;
    }
    .badge {
        font-size: 0.9em;
    }
</style>
@endpush
@endsection
