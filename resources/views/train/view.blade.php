@extends('layouts.app-bo')
@section('title', $user_training->training->name)
@section('content')
<style>
    .header-group {
        background-color: #AAAADD !important;
    }

    .blink {
        animation: blinker 1s linear infinite;
    }

    @keyframes blinker {
        50% {
            opacity: 0;
        }
    }
</style>
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ $user_training->training->name }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b> {{ __('app.trainee') }} : </b> {{ $user->fname }} {{ $user->lname }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('train-user.index', [$locale, $user_training->training->category->id]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h4 class="mb-4 card-title">{{ __('app.modules') }}</h4>
                    </div>
                    <div class="col-md-8 text-end">
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($user_training->track_records) }}</b> {{ __('app.items') }}</div>
                    </div>
                </div>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="table-reference">#</th>
                                <th>{{ __("app.module") }}</th>
                                <th>{{ __("app.title") }}</th>
                                <th>{{ __("app.time_taken") }}</th>
                                <th class="table-actions">{{ __("app.actions") }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @php $j = 0; @endphp
                            @foreach ($type_modules as $type => $modules)
                            <tr>
                                <td colspan="6" class="header-group">{{ __("app.$type") }}</td>
                            </tr>
                            @foreach ($modules as $module)
                            @foreach ($module->tasks as $i => $task)
                            @php
                            $track_record = $track_records[$module->id][$task->id];
                            @endphp
                            <tr>
                                <td>{{ $task->id }}</td>
                                @if ($i == 0)
                                <td rowspan="{{ count($module->tasks) }}">{{ $module->name }}</td>
                                @endif
                                <td>{{ $task->title }}</td>
                                <td>{{ $track_record->time_taken }}</td>
                                <td class="text-center">
                                    @if ($j == 0)
                                    <a href="{{ route('track-record.exam', [$locale, $track_record->id]) }}">
                                        <i class="ti ti-player-play fs-6 text-primary"></i>
                                    </a>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($j == 0)
                                    <i class="ti ti-arrow-big-left fs-6 text-danger blink"></i>
                                    {{ __('app.here') }}
                                    @endif
                                </td>
                            </tr>
                            @php $j++; @endphp
                            @endforeach
                            @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4"></div>
                    <div class="col-md-8 text-end fs-5">
                        <b>{{ __('app.estimated_time') }} : </b>{{ $user_training->estimated_time }}
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        <b>{{ __('app.time_taken') }} : </b><span class="text-success">{{ $user_training->track_record_duration }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">
                            {{ __("app.training_documents") }} ({{ count($documents_training) }})
                        </h4>
                    </div>
                    <div class="col-md-6">
                        <h4 class="card-title">
                            {{ __("app.uploaded_documents") }} ({{ count($documents_user_training) }})
                        </h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}">
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @foreach ($documents_training as $document_name => $document_path)
                                    @php
                                    $link_path = route('other.download', [$locale, $document_name]);
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ $link_path }}">
                                                <h5>{{ $document_name }}</h5>
                                            </a>
                                        </td>
                                        <td class="table-actions">
                                            <a href="{{ $link_path }}" class="text-primary edit">
                                                <i class="ti ti-download fs-5"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}">
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @foreach ($documents_user_training as $document_name => $document_path)
                                    @php
                                    $link_path = route('other.download', [$locale, $document_name]);
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ $link_path }}">
                                                <h5>{{ $document_name }}</h5>
                                            </a>
                                        </td>
                                        <td class="table-actions">
                                            <a href="{{ $link_path }}" class="text-primary edit">
                                                <i class="ti ti-download fs-5"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection