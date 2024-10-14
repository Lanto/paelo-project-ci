@extends('layouts.app-bo')
@section('title', __('app.lockout_management'))
@section('content')

    <div class="main-content container-fluid">
        <section class="section">
            <div class="card" id="training-demand">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="material-symbols-light:flowsheet-outline"></iconify-icon>
                                {{ __("app.lockout_management") }}
                            </h4>
{{--                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($presentiels) }}</b> {{ __('app.items') }}</div>--}}
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                            <a href="{{ route('lockouts.download-pdf', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="streamline:download-file"></iconify-icon>
                                {{ __("lockouts.links.blank_lockout_sheet") }}
                            </a>
                        </div>
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="table-reference">#</th>
                                <th>{{ __("lockouts.table.id") }}</th>
                                <th>{{ __("lockouts.table.equipment_id") }}</th>
                                <th>{{ __("lockouts.table.equipment_description") }}</th>
                                <th>{{ __("lockouts.table.equipment_localisation") }}</th>
                                <th>{{ __("lockouts.table.title") }}</th>
                                <th>{{ __("lockouts.table.state") }}</th>
                                <th>{{ __("lockouts.table.created_at") }}</th>
                                <th>{{ __("lockouts.table.lieu_division") }}</th>
                                <th>{{ __("lockouts.table.department") }}</th>
                                <th>{{ __("lockouts.table.sub_department") }}</th>
                                <th>{{ __("lockouts.table.created_by") }}</th>

                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
{{--                            @foreach ($presentiels as $presentiel)--}}
{{--                                @php--}}
{{--                                    $action = route('presentiel.destroy', [$locale]);--}}
{{--                                    $id = $presentiel->id;--}}
{{--                                    $name = '';--}}
{{--                                    $message_question = __('message.confirmation_delete_item');--}}
{{--                                    $message_warning = __('message.confirmation_delete_item_training');--}}
{{--                                @endphp--}}
{{--                                <tr>--}}
{{--                                    <td>{{ $presentiel->id }}</td>--}}
{{--                                    <td>{{ $presentiel->training->prefix }}</td>--}}
{{--                                    <td>{{ $presentiel->training->name }}</td>--}}
{{--                                    <td>{{ $presentiel->start_date }}</td>--}}
{{--                                    <td>{{ $presentiel->end_date }}</td>--}}
{{--                                    <td>{{ $presentiel->time_start }}</td>--}}
{{--                                    <td>{{ $presentiel->training_location->name }}</td>--}}
{{--                                    <td>{{ $presentiel->trainer->fname }} {{ $presentiel->trainer->lname }}</td>--}}
{{--                                    <td>--}}
{{--                                        @foreach ($presentiel->trainees as $trainee)--}}
{{--                                            {{ $trainee->lname }} {{ $trainee->fname }} [{{ $trainee->ref }}]<br />--}}
{{--                                        @endforeach--}}
{{--                                    </td>--}}
{{--                                    <td>--}}
{{--                                        @if ($presentiel->followup)--}}
{{--                                            <i class="ti ti-square-check fs-5 text-success"></i>--}}
{{--                                        @else--}}
{{--                                            <i class="ti ti-square-x fs-5 text-danger"></i>--}}
{{--                                        @endif--}}
{{--                                    </td>--}}
{{--                                    <td class="sticky-search-button">--}}
{{--                                        <a href="{{ route('presentiel.view', [$locale, $presentiel->id]) }}" class="text-primary view">--}}
{{--                                            <i class="ti ti-eye fs-5"></i>--}}
{{--                                        </a>--}}
{{--                                        <a href="{{ route('presentiel.complete', [$locale, $presentiel->id]) }}" class="text-primary check">--}}
{{--                                            <i class="ti ti-check fs-5 text-success"></i>--}}
{{--                                        </a>--}}
{{--                                        <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-primary delete">--}}
{{--                                            <i class="ti ti-trash fs-5 text-danger"></i>--}}
{{--                                        </a>--}}
{{--                                    </td>--}}
{{--                                </tr>--}}
{{--                            @endforeach--}}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
