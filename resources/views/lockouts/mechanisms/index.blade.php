@extends('layouts.app-bo')
@section('title', __('mechanisms.mechanism_management'))
@section('')
@section('content')

    <div class="main-content container-fluid">
        <section class="section">
            <div class="card" id="training-demand">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="material-symbols-light:flowsheet-outline"></iconify-icon>
                                {{ __("mechanisms.mechanism_management") }}
                            </h4>
                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($mechanisms) }}</b> {{ __('mechanisms.items') }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                            <a href="{{ route('lockouts.download-pdf', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="streamline:download-file"></iconify-icon>
                                {{ __("lockouts.links.blank_lockout_sheet") }}
                            </a>
                            <a href="{{ route('mechanisms.create', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-plus fs-4"></i>
                                {{ __("app.button.add") }}
                            </a>
                        </div>
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="table-reference">#</th>
                                <th>{{ __("mechanisms.table.id") }}</th>
                                <th>{{ __("mechanisms.table.type") }}</th>
                                <th>{{ __("mechanisms.table.icon") }}</th>

                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($mechanisms as $key => $mechanism)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $mechanism->id }}</td>
                                        <td>{{ $mechanism->type }}</td>
                                        <td>
                                            <img src="{{ $mechanism->icon }}" alt="{{ $mechanism->type }}" title="{{ $mechanism->title }}" class="img-fluid" style="max-width: 50px;">
                                        </td>
                                        <td class="sticky-search-button">
                                            <a href="{{ route('mechanisms.show', [$locale, 'mechanisms' => $mechanism]) }}" class="text-primary view" title="{{ __('app.button.title.show') }}">
                                                <i class="ti ti-eye fs-5"></i>
                                            </a>
                                            <a href="{{ route('mechanisms.edit', [$locale, 'mechanisms' => $mechanism]) }}" class="text-primary check" title="{{ __('app.button.title.edit') }}">
                                                <i class="ti ti-edit fs-5 text-success"></i>
                                            </a>
                                            <form action="{{ route('mechanisms.destroy', [$locale, 'mechanisms' => $mechanism]) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('Êtes-vous sûr de vouloir supprimer ce mécanisme ?') }}')">
                                                    <i class="ti ti-trash fs-5 text-danger" title="{{ __('app.button.title.delete') }}"></i>
                                                </button>
                                            </form>
{{--                                            <a href="{{ route('mechanisms.destroy', [$locale, 'mechanisms' => $mechanism]) }}" onclick="set_data_delete('{{ route('mechanisms.destroy', [$locale, 'mechanisms' => $mechanism]) }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-primary delete">--}}
{{--                                                <i class="ti ti-trash fs-5 text-danger"></i>--}}
{{--                                            </a>--}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            {{ $mechanisms->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
