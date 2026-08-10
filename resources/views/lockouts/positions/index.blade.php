@extends('layouts.app-bo')
@section('title', __('positions.position_management'))

@section('content')

    <div class="main-content container-fluid">
        <section class="section">
            <div class="card" id="training-demand">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="material-symbols-light:flowsheet-outline"></iconify-icon>
                                {{ __("positions.position_management") }}
                            </h4>
                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($positions) }}</b> {{ __('positions.items') }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                            @if(Auth::user()->is_lockout_resp)
                            <a href="{{ route('positions.create', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-plus fs-4"></i>
                                {{ __("app.button.add") }}
                            </a>
                            @endif
                        </div>
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                                <th>{{ __("positions.table.id") }}</th>
                                <th>{{ __("positions.table.label_fr") }}</th>
                                <th>{{ __("positions.table.label_en") }}</th>

                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($positions as $key => $position)
                                    <tr>
                                        <td class="sticky-search-button">
                                            <a href="{{ route('positions.show', [$locale, 'position' => $position]) }}" class="text-primary view" title="{{ __('app.button.title.show') }}">
                                                <i class="ti ti-eye fs-5"></i>
                                            </a>
                                            @if(Auth::user()->is_lockout_resp)
                                            <a href="{{ route('positions.edit', [$locale, 'position' => $position]) }}" class="text-primary check" title="{{ __('app.button.title.edit') }}">
                                                <i class="ti ti-edit fs-5 text-success"></i>
                                            </a>
                                            <form action="{{ route('positions.destroy', [$locale, 'position' => $position]) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('Êtes-vous sûr de vouloir supprimer cette position ?') }}')">
                                                    <i class="ti ti-trash fs-5 text-danger" title="{{ __('app.button.title.delete') }}"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </td>
                                        <td>{{ $position->id }}</td>
                                        <td>{{ $position->label_fr }}</td>
                                        <td>{{ $position->label_en }}</td>
                                        
                                        </tr>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            {{ $positions->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
