@extends('layouts.app-bo')
@section('title', __('app.training'))
@section('content')

    <div class="main-content container-fluid">
        <section>
            <div class="card">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                {{ __("app.training") }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h5>Statistiques</h5>
                </div>

            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <h4>{{ __('Supervisors') }}</h4>
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th style="text-align:center; width:70px;">{{ __('Primary') }}</th>
                                    <th>{{ __('First Name') }}</th>
                                    <th>{{ __('Last Name') }}</th>
                                    <th>
                                        <a href="{{ route('users.select', [$locale, 'role' => 'Supervisor', 'userID' => auth()->user()->id, 'userTrainingID' => $id]) }}" class="btn btn-success btn-sm">
                                            <iconify-icon icon="codicon:add" class="text-white"></iconify-icon> &nbsp; {{ __('Add New') }}
                                        </a>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($supervisors as $supervisor)

                                    <tr>
                                        <td style="text-align:center;">
                                            @if($supervisor)
                                                @php
                                                    $utID = $id;
                                                    $sup = App\Models\Supervisor::where('user_training_id', $utID)
                                                                ->where('user_id', $supervisor->user_id)
                                                                ->where('prime', true)
                                                                ->get();

                                                @endphp
                                                @if($sup)
                                                    <span class="glyphicon glyphicon-flag green"></span>
                                                @endif
                                            @endif

                                        </td>
                                        <td>
                                            {{ $supervisor->fname }}
                                        </td>
                                        <td>
                                            {{ $supervisor->lname }}
                                        </td>
                                        <td>
                                        @php
                                            $sup = App\Models\Supervisor::where('user_id', $supervisor->user_id)
                                                        ->where('user_training_id', $utID)
                                                        ->first();
                                        @endphp

                                        @if ($sup)
                                            <!-- Delete Button -->
                                                <a href="#"
                                                   class="btn btn-danger"
                                                   data-confirm="{{ __('Are you sure you want to delete this item?') }}"
                                                   data-method="post">
                                                    <iconify-icon icon="codicon:trash" class="text-white"></iconify-icon>
                                                </a>

                                                <!-- Prime Button -->
                                                @if (!$sup->prime)
                                                    <a href="#"
                                                       class="btn btn-warning"
                                                       data-method="post">
                                                        <iconify-icon icon="codicon:flag" class="text-white"></iconify-icon>

                                                    </a>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="col-6">
                            <h4>{{ __('Instructeurs') }}</h4>
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th style="text-align:center; width:70px;">{{ __('Primary') }}</th>
                                    <th>{{ __('First Name') }}</th>
                                    <th>{{ __('Last Name') }}</th>
                                    <th>
                                        <a href="{{ route('users.select', [$locale, 'role' => 'Instructor', 'userID' => auth()->user()->id, 'userTrainingID' => $id]) }}" class="btn btn-success btn-sm">
                                            <iconify-icon icon="codicon:add" class="text-white"></iconify-icon> Add new
                                        </a>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($instructors as $instructor)
                                    <tr>
                                        <td style="text-align:center;">
                                            @if($instructor)
                                                @php
                                                    $utID = $id;
                                                    $sup = App\Models\Instructor::where('user_training_id', $utID)
                                                                ->where('user_id', $instructor->user_id)
                                                                ->where('prime', true)
                                                                ->first();

                                                @endphp


                                                @if($sup)
                                                    <span class="glyphicon glyphicon-flag green"></span>
                                                @endif
                                            @endif

                                        </td>
                                        <td>
                                            {{ $instructor->fname }}
                                        </td>
                                        <td>
                                            {{ $instructor->lname }}
                                        </td>
                                        <td>
                                        @php
                                            $sup = App\Models\Instructor::where('user_id', $instructor->user_id)
                                                        ->where('user_training_id', $utID)
                                                        ->first();
                                        @endphp

                                        @if ($sup)
                                            <!-- Delete Button -->
                                                <a href="#"
                                                   class="btn btn-danger"
                                                   data-confirm="{{ __('Are you sure you want to delete this item?') }}"
                                                   data-method="post">
                                                    <iconify-icon icon="codicon:trash" class="text-white"></iconify-icon>
                                                </a>

                                                <!-- Prime Button -->
                                                @if (!$sup->prime)
                                                    <a href="#"
                                                       class="btn btn-warning"
                                                       data-method="post">
                                                        <iconify-icon icon="codicon:flag" class="text-white"></iconify-icon>
                                                    </a>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>

            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-8">
                            <h2 class="tasks">{{ __('Tasks') }}</h2>
                        </div>
                        <div class="col-4" >

                            <p><span class="fas fa-times text-danger"></span> {{ __('Task not started') }} </p>

                            <p><span class="fas fa-check text-warning"></span> {{ __('I read the task') }} </p>

                            <p> <span class="fas fa-cog text-primary"></span> {{ __('I read the task and it is in progress') }} </p>

                            <p><iconify-icon icon="codicon:check-all" class="text-success"></iconify-icon> {{ __('I understand and have mastered the task') }} </p>

                        </div>

                    </div>
                    @php
                        // Regrouper les tâches par module
                        $groupedTrackRecords = [];
                        foreach ($trackRecords as $trackrecord) {
                            $groupedTrackRecords[$trackrecord->module_name][] = $trackrecord;
                        }
                    @endphp

                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>{{ __('Module') }}</th>
                            <th>{{ __('Titre') }}</th>
                            <th>{{ __('A') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('I') }}</th>
                            <th>{{ __('Instructeur') }}</th>
                            <th>{{ __('S') }}</th>
                            <th>{{ __('Superviseur') }}</th>
                            <th>{{ __('Comments') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($groupedTrackRecords as $moduleName => $records)
                            @php
                                $rowCount = count($records);
                            @endphp

                            @foreach ($records as $index => $trackrecord)
                                <tr>
                                    @if ($index === 0)
                                        <td rowspan="{{ $rowCount }}">
                                            <p> {{ $moduleName }} </p>
                                            @if($isSupervisor)
                                                <p>
                                                    <a href="{{ route('track-record.validate-module', [$locale, $trackrecord->module_id, $trackrecord->user_training_id]) }}" class="btn btn-warning btn-sm" onclick="return confirm('{{ __('Are you sure you want to validate all tasks in this module?') }}')">
                                                    <iconify-icon icon="codicon:check" class="text-white"></iconify-icon> Valider toutes les tâches du module
                                                </a>
                                            </p>
                                            @endif

                                        </td>

                                    @endif

                                    <td>{{ $trackrecord->task_title }}</td>
                                    <td>
                                        @if ($trackrecord->trainee === 0)
                                            <p><span class="fas fa-times text-danger"></span></p>
                                        @elseif ($trackrecord->trainee === 1)
                                            <p><span class="fas fa-check text-warning"></span></p>
                                        @elseif ($trackrecord->trainee === 2)
                                            <p><span class="fas fa-cog text-primary"></span></p>
                                        @elseif ($trackrecord->trainee === 3)
                                            <p><iconify-icon icon="codicon:check-all" class="text-success"></iconify-icon></p>
                                        @else
                                            <p>{{ __('Unknown status') }}</p>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($trackrecord->trainee_date)
                                            <span class="glyphicon glyphicon-star"></span><br>
                                            <small>{{ $trackrecord->trainee_date }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($trackrecord->instructor === 0)
                                            <p><span class="fas fa-times text-danger"></span></p>
                                        @elseif ($trackrecord->instructor === 1)
                                            <p><span class="fas fa-check text-success"></span></p>
                                        @endif

                                    </td>
                                    <td>
                                        @if($trackrecord->instructor_user)
                                            {{ $trackrecord->instructor_user->fname }} {{ $trackrecord->instructor_user->lname }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($trackrecord->supervisor === 0)
                                            <p><span class="fas fa-times text-danger"></span></p>
                                        @elseif($trackrecord->supervisor === 1)
                                            <p><span class="fas fa-check text-success"></span></p>
                                        @endif
                                    </td>
                                    <td>
                                        @if($trackrecord->supervisor_user)
                                            {{ $trackrecord->supervisor_user->fname }} {{ $trackrecord->supervisor_user->lname }}
                                        @endif
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-link" data-bs-toggle="collapse" data-bs-target="#comments-{{$trackrecord->id}}" aria-expanded="false">
                                            <iconify-icon icon="mdi:comment-text-outline"></iconify-icon>
                                        </a>
                                        <div class="collapse" id="comments-{{$trackrecord->id}}">
                                            <div class="card card-body">
                                                @if($trackrecord->comments)
                                                    <p><strong>{{ __('Trainee Comments') }}:</strong><br>
                                                        {{ $trackrecord->comments }}</p>
                                                @endif

                                                @if($trackrecord->comments2)
                                                    <p><strong>{{ __('Instructor Comments') }}:</strong><br>
                                                        {{ $trackrecord->comments2 }}</p>
                                                @endif

                                                @if($trackrecord->comments3)
                                                    <p><strong>{{ __('Supervisor Comments') }}:</strong><br>
                                                        {{ $trackrecord->comments3 }}</p>
                                                @endif
                                            </div>
                                        </div>

                                    </td>
                                    <td>
                                        <a href="{{ route('track-record.test', [$locale, 'track_record' => $trackrecord]) }}">
                                            <iconify-icon icon="codicon:play" class="text-primary"></iconify-icon>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="card">
                <div class="card-body">
                    <h5>Documents de formation</h5>
                </div>

            </div>

        </section>
    </div>
    @include('lib.training-confirm-dialog')

@endsection
