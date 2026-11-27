@extends('layouts.app-bo')

@section('title', __('app.live_readings'))

@section('content')
<div class="main-content container-fluid">
    <div class="page-title"></div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-4">
                        <h3 class="card-title">{{ __('app.live_readings') }}</h3>
                    </div>
                    <div class="col-md-8 text-end">
                        
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('training.live-reading.index', [$locale]) }}" method="POST">
                    @csrf
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="form-floating">
                                <select class="form-select" id="category_id" name="category_id" aria-label="{{ __('app.category') }}" onchange="this.form.submit()">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ $category->id == $category_id ? 'selected' : ''}}>
                                        {{ __('menus.' . $category->code) }}
                                    </option>
                                    @endforeach
                                </select>
                                <label for="category_id">{{ __('app.category') }}</label>
                            </div>
                        </div>
                    </div>
                    @if ($category_id)
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-floating select2-auto-height">
                                    <select class="form-select select2" id="training_id" name="training_id" aria-label="{{ __('app.training') }}" onchange="this.form.submit()">
                                        <option value="">{{ __('app.select') }} ...</option>
                                        @foreach ($trainings as $training)
                                        <option value="{{ $training->id }}" {{ $training->id == $training_id ? 'selected' : ''}}>
                                            {{ $training->name }} [{{ $training->prefix }}]
                                        </option>
                                        @endforeach
                                    </select>
                                    <label for="training_id">{{ __('app.training') }}</label>
                                </div>
                            </div>
                        </div>
                        @if ($training_id)
                        <div class="row">
                            <div class="col-md-12 text-center mb-3">
                                <a href="{{ route('training.live-reading.select-trainees', [$locale, $training_id]) }}" class="btn btn-success">
                                    {{ __("app.select_participants") }}
                                    <i class="ti ti-user-plus fs-4"></i>
                                </a>
                            </div>
                        </div>
                        @endif
                    @endif
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="col-md-5">
                        <h4 class="card-title">
                            {{ __('app.live_readings_history') }}
                        </h4>
                    </div>
                    <div class="col-md-7 text-end">
                        <div class="row">
                            <div class="col-md-4">
                                <button type="button" class="btn d-flex bg-info-subtle w-100 d-block text-info">
                                    {{ __('app.total') }}
                                    <span class="badge ms-auto text-bg-info">{{ $count_total }}</span>
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn d-flex bg-success-subtle w-100 d-block text-success">
                                    {{ __('app.completed') }}
                                    <span class="badge ms-auto text-bg-success">{{ $count_completed }}</span>
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn d-flex bg-danger-subtle w-100 d-block text-danger">
                                    {{ __('app.not_completed') }}
                                    <span class="badge ms-auto text-bg-danger">{{ $count_not_completed }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('training.live-reading.index', [$locale]) }}" method="GET">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mt-3 mb-3">
                        <div class="text-muted">
                            @if ($live_readings->total())
                                {{ __('pagination.Showing') }}
                                {{ $live_readings->firstItem() }}
                                {{ __('pagination.to') }}
                                {{ $live_readings->lastItem() }}
                                {{ __('pagination.of') }}
                                {{ $live_readings->total() }}
                                {{ __('pagination.results') }}
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="btn-group">
                                <button class="btn btn-secondary dropdown-toggle" type="button" id="liveReadingExportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ti ti-file-export fs-4"></i>
                                    {{ __('app.export') }}
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="liveReadingExportDropdown">
                                    <li>
                                        <a href="{{ route('training.live-reading.export', ['locale' => $locale, 'format' => 'csv', 'search' => $search]) }}" class="dropdown-item">
                                            <i class="ti ti-file-type-csv fs-5"></i>
                                            {{ __('app.csv') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('training.live-reading.export', ['locale' => $locale, 'format' => 'xlsx', 'search' => $search]) }}" class="dropdown-item">
                                            <i class="ti ti-file-type-xls fs-5"></i>
                                            {{ __('app.excel') }}
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            {{ $live_readings->appends(request()->query())->links('training.live-reading.pagination') }}
                        </div>
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th>{{ __('app.category') }}</th>
                                    <th>{{ __('app.training') }}</th>
                                    <th>{{ __('app.trainer') }}</th>
                                    <th>{{ __('app.date') }}</th>
                                    <th>{{ __('app.duration') }} (h:m:s)</th>
                                    <th>{{ __('app.completed') }}</th>
                                    <th>{{ __('app.trainees') }}</th>
                                    <th class="table-actions sticky-search-button">{{ __('app.actions') }}</th>
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                @php
                                $category_id = $search['category_id'] ?? false;
                                $training_id = $search['training_id'] ?? false;
                                $trainer_id = $search['trainer_id'] ?? false;
                                $date = $search['date'] ?? false;
                                $completed = $search['completed'] ?? '-';
                                @endphp
                                <tr>
                                    <th>
                                        <select class="form-select" name="search[category_id]" aria-label="{{ __('app.category') }}" onchange="this.form.submit()">
                                            <option value="">{{ __('app.select') }} ...</option>
                                            @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ $category->id == $category_id ? 'selected' : ''}}>
                                                {{ __('menus.' . $category->code) }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <select class="form-select" name="search[training_id]" aria-label="{{ __('app.training') }}" onchange="this.form.submit()">
                                            <option value="">{{ __('app.select') }} ...</option>
                                            @foreach ($search_trainings as $training)
                                            <option value="{{ $training->id }}" {{ $training->id == $training_id ? 'selected' : ''}}>
                                                {{ $training->name }} [{{ $training->prefix }}]
                                            </option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <select class="form-select" name="search[trainer_id]" aria-label="{{ __('app.trainer') }}" onchange="this.form.submit()">
                                            <option value="">{{ __('app.select') }} ...</option>
                                            @foreach ($trainers as $trainer)
                                            <option value="{{ $trainer->id }}" {{ $trainer->id == $trainer_id ? 'selected' : ''}}>
                                                {{ $trainer->fname}} {{ $trainer->lname}}
                                            </option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <input type="date" class="form-control" name="search[date]" value="{{ $date }}" onchange="this.form.submit()"/>
                                    </th>
                                    <th></th>
                                    <th>
                                        <select class="form-select" name="search[completed]" aria-label="{{ __('app.completed') }}" onchange="this.form.submit()">
                                            <option value="-">&nbsp;</option>
                                            @foreach ($completeds as $key => $val)
                                            <option value="{{ $key }}" {{ $key == $completed ? 'selected' : ''}}>
                                                {{ $val }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th></th>
                                    <th class="table-actions sticky-search-button">
                                        <a class="btn bg-danger-subtle text-danger" href="{{ route('training.live-reading.index', [$locale]) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-filter-off fs-4"></i>
                                        </a>
                                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-search fs-4"></i>
                                        </button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($live_readings as $live_reading)
                                @php
                                $action = route('training.live-reading.destroy', [$locale]);
                                $id = $live_reading->id;
                                $name = $live_reading->training->name;
                                $message_question = __('message.confirmation_delete_item');
                                $message_warning = __('message.live_readin_delete_training_users_profils');
                                @endphp
                                <tr>
                                    <td>{{ __('menus.' . $live_reading->training->category->code) }}</td>
                                    <td class="text-wrap" style="min-width: 200px; max-width: 350px; word-break: break-word;">{{ $live_reading->training->name }} [{{ $live_reading->training->prefix }}]</td>
                                    <td>{{ $live_reading->trainer->lname }} {{ $live_reading->trainer->fname }}</td>
                                    <td class="text-center">{{ $live_reading->date }}</td>
                                    <td class="text-center">{{ $live_reading->duration }}</td>
                                    <td class="text-center">
                                        {!! $live_reading->completed ? '<i class="ti ti-circle-check text-success fs-4"></i>' : '<i class="ti ti-circle-x text-danger fs-4"></i>' !!}
                                    </td>
                                    <td>
                                        @foreach ($live_reading->getTraineesList() as $trainee)
                                        <div>[{{ $trainee->uid}}] {{ $trainee->fname}} {{ $trainee->lname}}</div>
                                        @endforeach</td>
                                    <td class="table-actions sticky-search-button">
                                        @if (!$live_reading->completed) 
                                        <a href="{{ route('training.live-reading.attestation', [$locale, $live_reading->id]) }}" class="text-primary" data-bs-toggle-tooltip="{{ __('title.attestation') }}">
                                            <i class="ti ti-star fs-5 text-primary"></i>
                                        </a>
                                        @if ($live_reading->trainer_id == $user->id && $track_records[$live_reading->id])
                                        <a href="{{ route('training.live-reading.resume', [$locale, $live_reading->id]) }}" class="text-success" data-bs-toggle-tooltip="{{ __('app.continue') }}">
                                            <i class="ti ti-player-track-next fs-5 text-success"></i>
                                        </a>
                                        @endif
                                        <a href="javascript:void(0)" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                            <i class="ti ti-trash fs-5 text-danger"></i>
                                        </a>
                                        @else
                                        <a href="{{ route('training.live-reading.upload', [$locale, $live_reading->id]) }}" class="text-primary" data-bs-toggle-tooltip="{{ __('app.upload') }}">
                                            <i class="ti ti-files fs-5 text-primary"></i>
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                                @if (!count($live_readings))
                                <tr>
                                    <td colspan="8">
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