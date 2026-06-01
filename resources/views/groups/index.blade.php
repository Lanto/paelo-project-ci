@extends('layouts.app-bo')
@section('title', __('groups.index_title'))

@section('content')
<style>
    /* --- Global Page Layout --- */
    .main-content {
        padding: 2rem;
    }

    .fs-6 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #2c3e50;
    }

    /* --- Buttons --- */
    .btn {
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background-color: #4361ee;
        border-color: #4361ee;
    }

    .btn-success {
        background-color: #2ea44f;
        border-color: #2ea44f;
    }

    /* --- Table Container --- */
    .table-container {
        overflow-x: auto;
        margin: 1rem 0;
        border-radius: 8px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.05);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 12px 16px;
        border-bottom: 1px solid #e9ecef;
        text-align: left;
        font-size: 0.9rem;
    }

    th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #2c3e50;
        position: sticky;
        top: 0;
        z-index: 2;
    }

    tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.3s ease;
    }

    /* --- Search --- */
    .search-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 1rem;
    }

    .form-control {
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 0.9rem;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        border-color: #4361ee;
        box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
    }

    /* --- Status Text --- */
    .active {
        color: #2ea44f;
        font-weight: 600;
    }

    .inactive {
        color: #e74c3c;
        font-weight: 600;
    }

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
@php
    $sortUrl = function (string $column): string {
        return request()->fullUrlWithQuery([
            'sort_by' => $column,
            'sort_dir' => (request('sort_by', 'name') === $column && request('sort_dir', 'asc') === 'asc') ? 'desc' : 'asc',
        ]);
    };
    $sortIcon = function (string $column): string {
        if (request('sort_by', 'name') !== $column) {
            return '';
        }
        return request('sort_dir', 'asc') === 'asc'
            ? '<i class="ti ti-chevron-up"></i>'
            : '<i class="ti ti-chevron-down"></i>';
    };
@endphp

<div class="main-content container-fluid">
    <!-- Header -->
    <div class="d-md-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fs-6 mb-0">{{ __('groups.index_title') }}</h4>
            <p class="mt-2 text-sm text-gray-700">{{ __('groups.index_description') }}</p>
        </div>
        <div>
            <a href="{{ route('user-groups.create', ['locale' => app()->getLocale()]) }}" class="btn btn-success d-flex align-items-center gap-1">
                <i class="ti ti-plus fs-4"></i>
                {{ __('groups.create') }}
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <!-- Search -->
    <form method="GET" action="{{ route('user-groups.index', ['locale' => app()->getLocale()]) }}" class="search-bar">
        <input type="hidden" name="sort_by" value="{{ request('sort_by', 'name') }}">
        <input type="hidden" name="sort_dir" value="{{ request('sort_dir', 'asc') }}">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control w-auto" placeholder="{{ __('groups.search_placeholder') }}">
        <button type="submit" class="btn btn-primary">{{ __('groups.search') }}</button>
        @if(request('search'))
            <a href="{{ route('user-groups.index', ['locale' => app()->getLocale()]) }}" class="btn btn-light">{{ __('groups.clear') }}</a>
        @endif
    </form>

    <!-- Table -->
    <section class="section">
        <div class="card">
            <div class="card-body table-container">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th style="width: 20%">
                                <a href="{{ $sortUrl('name') }}" class="sortable-col">
                                    {{ __('groups.name') }}
                                    {!! $sortIcon('name') !!}
                                </a>
                            </th>
                            <th style="width: 30%">
                                <a href="{{ $sortUrl('description') }}" class="sortable-col">
                                    {{ __('groups.description') }}
                                    {!! $sortIcon('description') !!}
                                </a>
                            </th>
                            <th style="width: 30%">{{ __('groups.group_users') }}</th>
                            <th style="width: 20%">{{ __('groups.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($groups as $group)
                            <tr>
                                <td>{{ $group->name }}</td>
                                <td>{{ Str::limit($group->description, 80) }}</td>
                                <td>
                                    @if($group->users->count() > 0)
                                        <ul class="list-unstyled mb-0">
                                            @foreach($group->users as $user)
                                                <li><i class="ti ti-user fs-5 me-2"></i>{{ $user->lname }} {{ $user->fname }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-muted">{{ __('groups.no_users') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('user-groups.edit', ['locale' => app()->getLocale(), 'id' => $group->id]) }}" class="btn btn-warning btn-sm">
                                        <i class="ti ti-edit"></i> 
                                    </a>
                                    <form action="{{ route('user-groups.destroy', ['locale' => app()->getLocale(), 'id' => $group->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('groups.delete_confirm') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    {{ __('groups.no_groups') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $groups->links() }}
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
