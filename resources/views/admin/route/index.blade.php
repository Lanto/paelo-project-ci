@extends('layouts.app-bo')

@section('title', __('admin.routes'))

@section('content')
<div class="main-content container-fluid">
    <div class="page-title"></div>
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __('admin.routes') }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('admin-route.sync', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9 synch-route">
                            <i class="ti ti-refresh fs-4"></i>
                            {{ __("admin.synchronize") }}
                        </a>
                    </div>
                </div>
                <form action="{{ route('admin-route.index', [$locale]) }}" method="GET">
                    <div class="mt-3">
                        {{ $routes->appends(request()->query())->links() }}
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="table-reference">#</th>
                                    <th>{{ __('app.name') }}</th>
                                    <th>{{ __('admin.method') }}</th>
                                    <th>{{ __('admin.uri') }}</th>
                                    <th>{{ __('admin.roles') }}</th>
                                    <th class="table-actions sticky-search-button">{{ __('app.actions') }}</th>
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                <tr>
                                    <th class="table-reference"></th>
                                    <th>
                                        <input type="text" class="form-control" name="search[name]" value="{{ $name ?? '' }}" onchange="this.form.submit()"/>
                                    </th>
                                    <th>
                                        <input type="text" class="form-control" name="search[method]" value="{{ $method ?? '' }}" onchange="this.form.submit()"/>
                                    </th>
                                    <th>
                                        <input type="text" class="form-control" name="search[uri]" value="{{ $uri ?? '' }}" onchange="this.form.submit()"/>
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
                                        <a class="btn bg-danger-subtle text-danger" href="{{ route('admin-route.index', [$locale]) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-filter-off fs-4"></i>
                                        </a>
                                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-search fs-4"></i>
                                        </button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($routes as $route)
                                @php
                                $action = route('admin-route.destroy', [$locale]);
                                $id = $route->id;
                                $name = $route->name;
                                $message_question = __('message.confirmation_delete_item');
                                $message_warning = '';
                                @endphp
                                <tr>
                                    <td class="table-reference">{{ $route->id }}</td>
                                    <td>{{ $route->name }}</td>
                                    <td>{{ $route->method }}</td>
                                    <td>{{ $route->uri }}</td>
                                    <td>
                                        @foreach($route->roles as $i => $role)
                                            <div>{{ $role->name }}</div>
                                        @endforeach
                                    </td>
                                    <td class="table-actions sticky-search-button">
                                        <a href="{{ route('admin-route.view', [$locale, $route->id]) }}" class="text-primary view" data-bs-toggle-tooltip="{{ __('title.view') }}">
                                            <i class="ti ti-eye fs-5"></i>
                                        </a>
                                        <a href="javascript:void(0)" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                            <i class="ti ti-trash fs-5 text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                                @if (!count($routes))
                                <tr>
                                    <td colspan="6">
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