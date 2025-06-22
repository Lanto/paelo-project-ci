@extends('layouts.app-bo')

@section('title', __('admin.assignments'))

@section('content')
<div class="main-content container-fluid">
    <div class="page-title"></div>
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __('admin.assignments') }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        
                    </div>
                </div>
                <form action="{{ route('admin-assignment.index', [$locale]) }}" method="GET">
                    <div class="mt-3">
                        {{ $users->appends(request()->query())->links() }}
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="table-reference">#</th>
                                    <th>{{ __('app.username') }}</th>
                                    <th>{{ __('admin.roles') }}</th>
                                    <th class="table-actions sticky-search-button">{{ __('app.actions') }}</th>
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                <tr>
                                    <th class="table-reference"></th>
                                    <th>
                                        <input type="text" class="form-control" name="search[username]" value="{{ $username ?? '' }}" onchange="this.form.submit()"/>
                                    </th>
                                    <th>
                                        <select class="form-select" id="role_id" name="search[role_id]" onchange="this.form.submit()">
                                            <option value="" {{ '' == $role_id ? 'selected' : ''}}></option>
                                            <option value="0" {{ '0' == $role_id ? 'selected' : ''}}>[{{ __('admin.none') }}]</option>
                                            @foreach ($roles as $role)
                                            <option value="{{ $role->id }}" {{ $role->id == $role_id ? 'selected' : ''}}>{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th class="table-actions sticky-search-button">
                                        <a class="btn bg-danger-subtle text-danger" href="{{ route('admin-assignment.index', [$locale]) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-filter-off fs-4"></i>
                                        </a>
                                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-search fs-4"></i>
                                        </button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($users as $user)
                                <tr>
                                    <td class="table-reference">{{ $user->id }}</td>
                                    <td>{{ $user->username }}</td>
                                    <td>
                                        @foreach($user->roles as $i => $role)
                                            <div>{{ $role->name }}</div>
                                        @endforeach
                                    </td>
                                    <td class="table-actions sticky-search-button">
                                        <a href="{{ route('admin-assignment.view', [$locale, $user->id]) }}" class="text-primary view">
                                            <i class="ti ti-eye fs-5"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                                @if (!count($users))
                                <tr>
                                    <td colspan="4">
                                        {{ __('app.no_results_found') }}
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection