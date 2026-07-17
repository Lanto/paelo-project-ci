@extends('layouts.app-bo')

@section('title', __('etablissements.list_establishments'))

@section('content')
@php
    $sortUrl = function (string $column) {
        return request()->fullUrlWithQuery([
            'sort_by' => $column,
            'sort_dir' => (request('sort_by', 'name') === $column && request('sort_dir', 'asc') === 'asc') ? 'desc' : 'asc',
            'page' => null,
        ]);
    };
    $sortIcon = function (string $column) {
        if (request('sort_by', 'name') !== $column) {
            return '';
        }
        return request('sort_dir', 'asc') === 'asc'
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
                    @if(auth()->user()->role_user->role_id != 6)
                        <a href="{{ route('etablissements.create', ['locale' => app()->getLocale()]) }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> {{ __('etablissements.create_establishment') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('etablissements.index', ['locale' => app()->getLocale()]) }}" method="GET" id="form-search">
                <input type="hidden" name="sort_by" value="{{ request('sort_by', 'name') }}">
                <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'asc') }}">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>
                                    <a href="{{ $sortUrl('name') }}" class="text-decoration-none text-dark">
                                        {{ __('etablissements.name') }}{!! $sortIcon('name') !!}
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ $sortUrl('document') }}" class="text-decoration-none text-dark">
                                        {{ __('etablissements.document') }}{!! $sortIcon('document') !!}
                                    </a>
                                </th>
                                <th>{{ __('etablissements.actions') }}</th>
                            </tr>
                            <tr>
                                <th></th>
                                <th>
                                    <input type="text"
                                           name="name"
                                           class="form-control form-control-sm"
                                           value="{{ request('name') }}"
                                           placeholder="{{ __('etablissements.name') }}">
                                </th>
                                <th>
                                    <input type="text"
                                           name="document"
                                           class="form-control form-control-sm"
                                           value="{{ request('document') }}"
                                           placeholder="{{ __('etablissements.document') }}">
                                </th>
                                <th>
                                    <div class="d-flex gap-1">
                                        <button type="submit" class="btn btn-primary btn-sm" title="{{ __('app.search') }}">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if(request()->hasAny(['name', 'document']))
                                            <a href="{{ route('etablissements.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary btn-sm" title="{{ __('groups.clear') }}">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        @endif
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($etablissements as $index => $etablissement)
                                <tr>
                                    <td>{{ $etablissements->firstItem() + $index }}</td>
                                    <td>{{ $etablissement->name }}</td>
                                    <td>{{ $etablissement->document->name }}</td>
                                    <td>
                                        @if(auth()->user()->role_user->role_id != 6)
                                            <div class="btn-group">
                                                <a href="{{ route('etablissements.edit', ['locale' => app()->getLocale(), 'id' => $etablissement->id]) }}"
                                                   class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('etablissements.destroy', ['locale' => app()->getLocale(), 'id' => $etablissement->id]) }}"
                                                      method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                            onclick="return confirm('{{ __('etablissements.delete_confirm') }}')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">{{ __('other.no_results_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

            <div class="d-flex justify-content-center mt-4">
                {{ $etablissements->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection 