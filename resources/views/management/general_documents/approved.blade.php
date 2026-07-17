@extends('layouts.app-bo')

@section('title', __('general_documents.list_approved_documents'))

@section('content')
@php
    $defaultSort = 'id';
    $defaultDir = 'desc';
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
<div class="main-content container-fluid">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <a href="{{ route('general-documents.menu', ['locale' => app()->getLocale()]) }}" class="btn btn-info">
                        <i class="fas fa-arrow-left"></i> {{ __('app.back') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('general-documents.approved', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                <input type="hidden" name="sort_by" value="{{ request('sort_by', 'id') }}">
                <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'desc') }}">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>
                                    <a href="{{ $sortUrl('employer_name') }}" class="text-decoration-none text-dark">
                                        {{ __('employer_documents.employer_name') }}{!! $sortIcon('employer_name') !!}
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ $sortUrl('document_name') }}" class="text-decoration-none text-dark">
                                        {{ __('employer_documents.document_name') }}{!! $sortIcon('document_name') !!}
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ $sortUrl('establishment_name') }}" class="text-decoration-none text-dark">
                                        {{ __('employer_documents.establishment_name') }}{!! $sortIcon('establishment_name') !!}
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ $sortUrl('document_date') }}" class="text-decoration-none text-dark">
                                        {{ __('employer_documents.document_date') }}{!! $sortIcon('document_date') !!}
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ $sortUrl('validity_date') }}" class="text-decoration-none text-dark">
                                        {{ __('employer_documents.validity_date') }}{!! $sortIcon('validity_date') !!}
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ $sortUrl('approval_status') }}" class="text-decoration-none text-dark">
                                        {{ __('employer_documents.approval_status') }}{!! $sortIcon('approval_status') !!}
                                    </a>
                                </th>
                                <th>{{ __('employer_documents.actions') }}</th>
                            </tr>
                            <tr>
                                <th>
                                    <input type="text"
                                           name="employer_name"
                                           class="form-control form-control-sm"
                                           value="{{ request('employer_name') }}"
                                           placeholder="{{ __('employer_documents.employer_name') }}">
                                </th>
                                <th>
                                    <input type="text"
                                           name="document_name"
                                           class="form-control form-control-sm"
                                           value="{{ request('document_name') }}"
                                           placeholder="{{ __('employer_documents.document_name') }}">
                                </th>
                                <th>
                                    <input type="text"
                                           name="establishment_name"
                                           class="form-control form-control-sm"
                                           value="{{ request('establishment_name') }}"
                                           placeholder="{{ __('employer_documents.establishment_name') }}">
                                </th>
                                <th>
                                    <input type="text"
                                           name="document_date"
                                           class="form-control form-control-sm filter-daterange"
                                           value="{{ request('document_date') }}"
                                           placeholder="{{ __('employer_documents.document_date') }}"
                                           autocomplete="off">
                                </th>
                                <th>
                                    <input type="text"
                                           name="validity_date"
                                           class="form-control form-control-sm filter-daterange"
                                           value="{{ request('validity_date') }}"
                                           placeholder="{{ __('employer_documents.validity_date') }}"
                                           autocomplete="off">
                                </th>
                                <th>
                                    <select name="approval_status" class="form-select form-select-sm">
                                        <option value="">&nbsp;</option>
                                        <option value="1" {{ request('approval_status') === '1' ? 'selected' : '' }}>{{ __('employer_documents.approved') }}</option>
                                        <option value="0" {{ request('approval_status') === '0' ? 'selected' : '' }}>{{ __('employer_documents.pending') }}</option>
                                    </select>
                                </th>
                                <th>
                                    <div class="d-flex gap-1">
                                        <button type="submit" class="btn btn-primary btn-sm" title="{{ __('app.search') }}">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if(request()->hasAny(['employer_name', 'document_name', 'establishment_name', 'document_date', 'validity_date', 'approval_status']))
                                            <a href="{{ route('general-documents.approved', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary btn-sm" title="{{ __('groups.clear') }}">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        @endif
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($documents as $document)
                                <tr>
                                    <td>{{ $document->employer->name ?? '-' }}</td>
                                    <td>{{ $document->document->name ?? '-' }}</td>
                                    <td>{{ $document->establishment->name ?? '-' }}</td>
                                    <td>{{ optional($document->date)->format('d/m/Y') ?? '-' }}</td>
                                    <td>{{ optional($document->validity)->format('d/m/Y') ?? '-' }}</td>
                                    <td class="text-center">
                                        <div class="d-inline-block bg-success bg-opacity-10 px-3 py-1 rounded-pill">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="green" viewBox="0 0 16 16" class="me-1">
                                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                            </svg>
                                            <span class="text-success">{{ __('employer_documents.approved') }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('employer-documents.show', ['locale' => app()->getLocale(), 'id' => $document->id, 'return_url' => request()->fullUrl()]) }}"
                                               class="btn btn-info btn-sm"
                                               title="{{ __('employer_documents.document_details') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                    <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                                                    <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
                                                </svg>
                                            </a>
                                            @if(auth()->user()->role_user->role_id != 6)
                                                <form action="{{ route('employer-documents.destroy', ['locale' => app()->getLocale(), 'id' => $document->id]) }}"
                                                      method="POST"
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm"
                                                            title="{{ __('employer_documents.delete') }}"
                                                            onclick="return confirm('{{ __('employer_documents.confirm_delete') }}')">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                                            <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">{{ __('general_documents.no_approved_documents') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

            <div class="d-flex justify-content-center mt-4">
                {{ $documents->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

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
