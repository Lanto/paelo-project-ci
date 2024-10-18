@extends('layouts.app-bo')
@section('title', __('app.select_trainees'))
@section('content')

    <div class="main-content container-fluid">
        <section class="section">
            <div class="card">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="solar:book-bookmark-minimalistic-outline"></iconify-icon>
                                {{ __("app.select_trainees") }}
                            </h4>
                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($users) }}</b> {{ __('app.items') }}</div>
                        </div>

                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="table-reference">#</th>
                                <th>{{ __("app.username") }}</th>

                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($users as $user)

                                <tr>
                                    <td class="table-reference">{{ $user->id }}</td>
                                    <td>{{ $user->username }}</td>

                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal dialog -->

    <!-- Javascript -->
@endsection
