@extends('layouts.app-bo')

@section('content')
@php
    $defaultSort = 'last_name';
    $defaultDir = 'asc';
    $sortUrl = function (string $column) use ($defaultSort, $defaultDir) {
        return request()->fullUrlWithQuery([
            'sort_by' => $column,
            'sort_dir' => (request('sort_by', $defaultSort) === $column && request('sort_dir', $defaultDir) === 'asc') ? 'desc' : 'asc',
            'page' => null,
        ]);
    };
    $sortIcon = function (string $column) use ($defaultSort, $defaultDir) {
        if (request('sort_by', $defaultSort) !== $column) {
            return '';
        }
        return request('sort_dir', $defaultDir) === 'asc'
            ? ' <i class="fas fa-sort-up"></i>'
            : ' <i class="fas fa-sort-down"></i>';
    };
@endphp
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('app.contractor_inventory') }}</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <form action="{{ route('users.contractor-inventory', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                        <input type="hidden" name="sort_by" value="{{ request('sort_by', 'last_name') }}">
                        <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'asc') }}">
                        <table class="table table-hover text-nowrap" id="contractorTable">
                            <thead>
                                <tr>
                                    <th>
                                        <a href="{{ $sortUrl('company') }}" class="text-decoration-none text-dark">
                                            {{ __('app.company') }}{!! $sortIcon('company') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('last_name') }}" class="text-decoration-none text-dark">
                                            {{ __('app.last_name') }}{!! $sortIcon('last_name') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('first_name') }}" class="text-decoration-none text-dark">
                                            {{ __('app.first_name') }}{!! $sortIcon('first_name') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('training_service') }}" class="text-decoration-none text-dark">
                                            {{ __('app.training_service') }}{!! $sortIcon('training_service') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('competency') }}" class="text-decoration-none text-dark">
                                            {{ __('app.competency') }}{!! $sortIcon('competency') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('employer') }}" class="text-decoration-none text-dark">
                                            {{ __('app.employer') }}{!! $sortIcon('employer') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('date') }}" class="text-decoration-none text-dark">
                                            {{ __('app.date') }}{!! $sortIcon('date') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('validity') }}" class="text-decoration-none text-dark">
                                            {{ __('app.validity') }}{!! $sortIcon('validity') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('certificate') }}" class="text-decoration-none text-dark">
                                            {{ __('app.certificate') }}{!! $sortIcon('certificate') !!}
                                        </a>
                                    </th>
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
                                               class="form-control form-control-sm filter-daterange"
                                               value="{{ request('date') }}"
                                               placeholder="{{ __('app.date') }}"
                                               autocomplete="off">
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
                                            $years = (int) ($competency->validity ?? 0);
                                            $isLifetime = $years === 0;
                                            $refreshDate = (!$isLifetime && $competency->date)
                                                ? date('Y-m-d', strtotime('+'.$years.' years', strtotime($competency->date)))
                                                : null;
                                        @endphp
                                        @if($isLifetime || ($competency->date && $refreshDate >= date('Y-m-d')))
                                            <span class="badge bg-success">{{ __('app.valid') }}</span>
                                        @elseif($competency->date)
                                            <span class="badge bg-danger">{{ __('app.expired') }}</span>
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

@push('scripts')
<script>
$(document).ready(function () {
    $('.filter-daterange').each(function () {
        var $this = $(this);
        $this.daterangepicker({
            autoUpdateInput: false,
            locale: {
                cancelLabel: '{{ __("groups.clear") }}',
                applyLabel: '{{ __("app.search") }}',
                format: 'YYYY-MM-DD'
            }
        }).on('apply.daterangepicker', function (ev, picker) {
            $(this).val(picker.startDate.format('YYYY-MM-DD') + '|' + picker.endDate.format('YYYY-MM-DD'));
        }).on('cancel.daterangepicker', function () {
            $(this).val('');
        });

        if ($this.val()) {
            var parts = $this.val().split('|');
            if (parts.length === 2) {
                $this.data('daterangepicker').setStartDate(parts[0]);
                $this.data('daterangepicker').setEndDate(parts[1]);
            }
        }
    });
});
</script>
@endpush
@endsection
