@extends('layouts.app-bo')
@php
    use App\Models\UserTraining;
@endphp
@section('title', __('app.training'))
@section('content')

    <style>
        /* Base styles */
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 2rem 0;
        }

        /* Card styles */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 35px rgba(0,0,0,0.12);
        }
        .card-body {
            padding: 30px;
        }

        /* Header styles */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .page-header h3 {
            color: #1098edc8;
            font-weight: 700;
            margin: 0;
            font-size: 1.8rem;
        }
        .back-button {
            background: #1098edc8;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .back-button:hover {
            transform: translateX(-5px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
            background: #0b5ed7;
        }

        /* Progress bar styles */
        .progress {
            height: 15px;
            border-radius: 10px;
            background-color: #e9ecef;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
            margin: 15px 0;
        }
        .progress-bar {
            background: #1098edc8;
            font-size: 12px;
            line-height: 15px;
            transition: width 0.6s ease;
            border-radius: 10px;
        }

        /* Navigation tabs styles */
        .nav-tabs {
            border: none;
            margin-bottom: 30px;
            background: white;
            padding: 10px;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }
        .nav-tabs .nav-link {
            border: none;
            color: #6c757d;
            padding: 12px 25px;
            margin: 0 5px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .nav-tabs .nav-link:hover {
            color: #1098edc8;
            background-color: rgba(13, 110, 253, 0.1);
        }
        .nav-tabs .nav-link.active {
            color: white;
            background: #1098edc8;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
        }
        .nav-tabs .nav-link i {
            margin-right: 8px;
        }

        /* Table styles */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.08);
        }
        .table {
            margin-bottom: 0;
        }
        .table thead th {
            background: #1098edc8;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            padding: 15px;
            border: none;
        }
        .table tbody td {
            padding: 20px;
            vertical-align: middle;
            border: 1px solid #e9ecef;
        }
        .table tbody tr {
            transition: all 0.3s ease;
        }
        .table tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.05);
        }

        /* List styles */
        .list-group {
            border-radius: 10px;
            overflow: hidden;
        }
        .list-group-item {
            border: 1px solid #e9ecef;
            padding: 15px 20px;
            transition: all 0.3s ease;
        }
        .list-group-item:hover {
            background-color: rgba(13, 110, 253, 0.05);
            transform: translateX(5px);
            color: #1098edc8;
        }

        /* Competency card styles */
        .competency-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .competency-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        .competency-card h5 {
            color: #1098edc8;
            font-weight: 600;
            margin-bottom: 15px;
        }

        /* Alert styles */
        .alert {
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 20px;
            border: none;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }

        /* Time display styles */
        .time-display {
            font-family: 'Courier New', monospace;
            font-size: 1.2rem;
            color: #1098edc8;
            font-weight: 600;
            text-align: center;
            padding: 15px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            display: inline-block;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 20px;
            }
            .nav-tabs .nav-link {
                padding: 10px 15px;
                font-size: 0.9rem;
            }
            .page-header {
                flex-direction: column;
                text-align: center;
            }
            .back-button {
                margin-top: 15px;
            }
        }
    </style>

    <div class="main-content container-fluid">
        <section>
            <div class="card mb-4">
                @php
                    $trainee = App\Models\User::find($trainee_id);
                @endphp
                <div class="card-body">
                    <div class="page-header">
                        <h3>{{ __('app.trainee') }}: {{ $trainee->fname }} {{ $trainee->lname }}</h3>
                        <a href="{{ url()->previous() }}" class="back-button">
                            <i class="fas fa-arrow-left"></i> {{ __('app.back') }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs" id="categoryTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="overall-tab" data-bs-toggle="tab" data-bs-target="#overall" type="button" role="tab">
                                <i class="fas fa-user"></i> {{ __('users.overall') }}
                            </button>
                        </li>
                        @foreach($categories as $category)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" 
                                        id="tab-{{ $category->id }}"
                                        data-bs-toggle="tab"
                                        data-bs-target="#content-{{ $category->id }}"
                                        type="button"
                                        role="tab">
                                    <i class="fas fa-list-alt"></i> {{ __('menus.'.$category->code) }}
                                </button>
                            </li>
                        @endforeach
                     
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="training-group-tab" data-bs-toggle="tab" data-bs-target="#training-group" type="button" role="tab">
                                <i class="fas fa-users"></i> {{ __('menus.group_trainings') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="job-itinerary-tab" data-bs-toggle="tab" data-bs-target="#job-itinerary" type="button" role="tab">
                                <i class="fas fa-tasks"></i> {{ __('menus.job_itinerary') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="competency-tab" data-bs-toggle="tab" data-bs-target="#competency" type="button" role="tab">
                                <i class="fas fa-id-card"></i> {{ __('menus.competency_cards') }}
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content mt-4" id="categoryTabsContent">
                        <!-- Overall Tab -->
                        <div class="tab-pane fade show active" id="overall" role="tabpanel">
                            @if(isset($overall_progress))
                                <div class="mb-4">
                                    <h4 class="mb-3">{{ __('app.progress') }}</h4>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: {{ $overall_progress }}%"
                                             aria-valuenow="{{ $overall_progress }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100">
                                            {{ round($overall_progress, 2) }}%
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>{{ __('app.attestation') }}</th>
                                            <th>{{ __('app.certification') }}</th>
                                            <th>{{ __('app.time_taken') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <ul class="list-group">
                                                    @foreach($trainings as $training)
                                                        @if($training->attestation)
                                                            <li class="list-group-item">{{ $training->name }}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td>
                                                <ul class="list-group">
                                                    @foreach($trainings as $training)
                                                        @if($training->certification)
                                                            <li class="list-group-item">{{ $training->name }}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td class="text-center">
                                                <div class="time-display">
                                                    @php
                                                        $totalTime = 0;
                                                        if($trainings->isEmpty()) {
                                                            echo '00:00:00';
                                                        } else {
                                                            foreach($trainings as $training) {    
                                                                if($training->trackRecords == null) {
                                                                    echo '00:00:00';
                                                                } else {
                                                                    foreach($training->trackRecords as $track) {
                                                                        $totalTime += $track->duration;
                                                                    }
                                                                }
                                                            }
                                                        }
                                                        $hours = floor($totalTime / 3600);
                                                        $minutes = floor(($totalTime % 3600) / 60);
                                                        $seconds = $totalTime % 60;
                                                        echo sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
                                                    @endphp
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Category Tabs -->
                        @foreach($categories as $category)
                            <div class="tab-pane fade col-md-12 mx-auto" id="content-{{ $category->id }}" role="tabpanel">
                                @if($category->id == 3)
                                    @if(empty($trainings))
                                        <h4>{{ __('app.no_trainees_found') }}</h4>
                                    @else
                                        @foreach($trainings as $training)
                                            <h4>
                                                <a href="{{ route('user-training.manage-trainee', [$locale, $training->id]) }}">
                                                    {{ $training->name }}
                                                </a>
                                            </h4>

                                            <div class="mb-3">
                                                {{ __('Progress') }} (A): {{ round($training['progressA'], 2) }}%
                                                <div class="progress">
                                                    <div class="progress-bar bg-success" role="progressbar"
                                                         style="width: {{ $training['progressA'] }}%"
                                                         aria-valuenow="{{ $training['progressA'] }}"
                                                         aria-valuemin="0"
                                                         aria-valuemax="100">
                                                        {{ round($training['progressA'], 2) }}%
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                {{ __('Progress') }} (I): {{ round($training['progressI'], 2) }}%
                                                <div class="progress">
                                                    <div class="progress-bar bg-success" role="progressbar"
                                                         style="width: {{ $training['progressI'] }}%"
                                                         aria-valuenow="{{ $training['progressI'] }}"
                                                         aria-valuemin="0"
                                                         aria-valuemax="100">
                                                        {{ round($training['progressI'], 2) }}%
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                {{ __('Progress') }} (S): {{ round($training['progressS'], 2) }}%
                                                <div class="progress">
                                                    <div class="progress-bar bg-success" role="progressbar"
                                                         style="width: {{ $training['progressS'] }}%"
                                                         aria-valuenow="{{ $training['progressS'] }}"
                                                         aria-valuemin="0"
                                                         aria-valuemax="100">
                                                        {{ round($training['progressS'], 2) }}%
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-2">
                                                <b>{{ __('Supervisors') }}:</b>
                                                @foreach($supervisors as $supervisor)
                                                    @if($supervisor->is_primary)
                                                        <u>{{ $supervisor->fname }} {{ $supervisor->lname }}</u>{{ !$loop->last ? ',' : '' }}
                                                    @else
                                                        {{ $supervisor->fname }} {{ $supervisor->lname }}{{ !$loop->last ? ',' : '' }}
                                                    @endif
                                                @endforeach
                                            </div>

                                            <div class="mb-3">
                                                <b>{{ __('Instructors') }}:</b>
                                                @foreach($instructors as $instructor)
                                                    @if($instructor->is_primary)
                                                        <u>{{ $instructor->fname }} {{ $instructor->lname }}</u>{{ !$loop->last ? ',' : '' }}
                                                    @else
                                                        {{ $instructor->fname }} {{ $instructor->lname }}{{ !$loop->last ? ',' : '' }}
                                                    @endif
                                                @endforeach
                                            </div>

                                            <hr class="border-dark border-1">
                                        @endforeach
                                    @endif
                                @else
                                    @php
                                        $categoryTrainings = $Othertrainings->where('category_id', $category->id);
                                    @endphp
                                    @if($categoryTrainings->isEmpty())
                                        <h4>{{ __('app.nothing_assigned') }}</h4>
                                    @else
                                    
                                        @foreach($categoryTrainings as $training)
                                        <a href="{{ route('user-training.manage-trainee', [$locale, $training->id]) }}">
                                            {{ $training->name }}
                                        </a>
                                            <div class="mb-3">
                                                {{ __('Progress') }}: {{ round($training->progress, 2) }}%
                                                <div class="progress">
                                                    <div class="progress-bar bg-success" role="progressbar"
                                                         style="width: {{ $training->progress }}%"
                                                         aria-valuenow="{{ $training->progress }}"
                                                         aria-valuemin="0"
                                                         aria-valuemax="100">
                                                        {{ round($training->progress, 2) }}%
                                                    </div>
                                                </div>
                                            </div>
                                            <hr class="border-dark border-1">
                                        @endforeach
                                    @endif
                                @endif
                            </div>
                        @endforeach

                  

                        <!-- Training Group Tab -->
                        <div class="tab-pane fade" id="training-group" role="tabpanel">
                            <h3>{{ __('menus.group_trainings') }} : {{ $trainee->fname }} {{ $trainee->lname }}</h3>
                            <br>
                            @if(isset($training_groups))
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>{{ __('app.trainings_in_my_group') }}</th>
                                                <th>{{ __('app.description') }}</th>
                                                <th>{{ __('menus.categories') }}</th>
                                                <th>{{ __('users.training_name') }}</th>
                                                <th>{{ __('app.platform') }}</th>
                                                <th>{{ __('app.status') }}</th>
                                                <th>{{ __('app.progress') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($training_groups as $group)
                                            
                                                @php
                                                    $progress = 0;
                                                    if($group->platform->id == 1) {
                                                        // Calculate progress for platform type 1 using Trackrecord percentage
                                                        $progress = intval(100 * UserTraining::percentageTasksCheckedBy($group->id, 'trainee')) > 0 
                                                            ? intval(100 * UserTraining::percentageTasksCheckedBy($group->id, 'trainee')) 
                                                            : 0;
                                                    } else {
                                                        // Calculate progress for other platforms using activities
                                                        $totalActivities = $group->activities->count();
                                                        $completedActivities = $group->activities->where('status', 'Completed')->count();
                                                        $progress = $totalActivities > 0 ? intval((100 * $completedActivities) / $totalActivities) : 0;
                                                    }
                                                    
                                                    $status = $progress > 0 ? $group->status : 'Not started yet';
                                                    $bgColor = $status === 'Completed' ? 'rgb(66, 245, 102)' : 
                                                             (($status === 'In Progress' && $progress > 0) ? 'rgb(230, 245, 66)' : 'rgb(245, 87, 66)');
                                                @endphp
                                                <tr style="background-color: {{ $bgColor }}">
                                                    <td>{{ $group->training_group->name }}</td>
                                                    <td>{{ $group->training_group->description }}</td>
                                                    <td>{{ $group->category->cat_name }}</td>
                                                    <td>{{ $group->training->name }}</td>
                                                    <td>{{ $group->platform->type }}</td>
                                                    <td>{{ __($status) }}</td>
                                                    <td>
                                                        <label for="progress-{{ $group->id }}">{{ $progress }}%</label><br>
                                                        <progress id="progress-{{ $group->id }}" value="{{ $progress }}" max="100">{{ $progress }}</progress>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    {{ __('No training groups available') }}
                                </div>
                            @endif
                        </div>

                        <!-- Job Itinerary Tab -->
                        <div class="tab-pane fade" id="job-itinerary" role="tabpanel">
                            <div class="{{ $setting->table_div_class }}" id="table-wrapper" style="overflow: auto;">
                                <table class="table mb-0 display text-nowrap table-bordered table-wrapper">
                                    <thead class="{{ $setting->table_thead_class }}">
                                        <tr>
                                            @php $i = 0; @endphp
                                            @foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
                                            @php $job_training_group_name = $job_training_group_data['name']; $job_training_group_vals = $job_training_group_data['vals']; $j = count($job_training_group_vals); @endphp
                                                @foreach ($job_training_group_vals as $type_id => $categories)
                                                    @php $category_name = $categories['name']; $category_vals = $categories['vals']; $j++; @endphp
                                                @endforeach
                                                <td colspan="{{ $j }}" class="text-center fs-5 {{ match($i%3) {0 => 'table-success', 1 => 'table-warning', 2 => 'table-danger'} }}">
                                                    {{ $job_training_group_name }}
                                                </td>
                                            @php $i++; @endphp
                                            @endforeach
                                        </tr>
                                        <tr>
                                            @php $i = 0; @endphp
                                            @foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
                                                @php $job_training_group_vals = $job_training_group_data['vals'] ?? []; @endphp
                                                @foreach ($job_training_group_vals as $type_id => $categories)
                                                    @php $category_name = $categories['name']; $category_vals = $categories['vals']; @endphp
                                                    <td colspan="{{ count($category_vals) }}" class="text-center fs-5 {{ match($i%3) {0 => 'table-success', 1 => 'table-warning', 2 => 'table-danger'} }}">
                                                        {{ $category_name }}
                                                    </td>
                                                    @php $i++; @endphp
                                                @endforeach
                                            @endforeach
                                        </tr>
                                        <tr class="table-info">
                                            @php $i = 0; @endphp
                                            @foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
                                                @php $job_training_group_vals = $job_training_group_data['vals'] ?? []; @endphp
                                                @foreach ($job_training_group_vals as $type_id => $categories)
                                                    @php $category_name = $categories['name']; $category_vals = $categories['vals']; @endphp
                                                    @foreach ($category_vals as $training)
                                                        <td class="text-center {{ match($i%3) {0 => 'table-success', 1 => 'table-warning', 2 => 'table-danger'} }}" data-bs-toggle-tooltip="{{ $category_name }}">
                                                            {{ $training->name }}
                                                        </td>
                                                        @php $i++; @endphp
                                                    @endforeach
                                                @endforeach
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody class="{{ $setting->table_tbody_class }}">
                                        @foreach ($result_users as $user_id => $line_user)
                                        <tr>
                                            @foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
                                                @php $i = 0; @endphp
                                                @php $job_training_group_vals = $job_training_group_data['vals'] ?? []; @endphp
                                                @foreach ($job_training_group_vals as $type_id => $categories)
                                                    @php $category_name = $categories['name']; $category_vals = $categories['vals']; @endphp
                                                    @foreach ($category_vals as $training_id => $training)
                                                        @php $state = $result_itinerary_job[$user_id][$job_training_group_id][$type_id][$training_id] ?? false; @endphp
                                                        @if ($state)
                                                        <td class="text-center {{ $state['color'] }}" 
                                                            data-bs-toggle-tooltip="{{ $line_user->lname }} {{ $line_user->fname }} => {{ $training->name }}">
                                                            {{ $state['value'] }}%
                                                        </td>
                                                        @else
                                                        <td class="text-center bg-light"></td>
                                                        @endif
                                                    @endforeach
                                                    @php $i++; @endphp
                                                @endforeach
                                            @endforeach
                                        </tr>
                                        @endforeach
                                        @if (!count($result_users))
                                        <tr>
                                            <td colspan="3">
                                                {{ __('app.no_results_found') }}
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Competency Cards Tab -->
                        <div class="tab-pane fade" id="competency" role="tabpanel">
                            @if(isset($competencyUsers))
                                <section class="section">
                                    <div class="card">
                                        <div class="card-header">
                                            <a class="btn btn-outline-success" href="{{ route('competencyuser.create', ['locale' => app()->getLocale()]) }}">
                                                {{ __('users.create_competency_one_user') }}                                             </a>
                                        </div>
                                        <div class="card-body table-responsive">
                                            <table id="default_order" class="table table-striped table-bordered display text-nowrap">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>{{ __('users.users') }}</th>
                                                        <th>{{ __('other.name') }} {{ __('users.service') }}</th>
                                                        <th>{{ __('users.competency') }}</th>
                                                        <th>{{ __('users.Date_of_issue') }}</th>
                                                        <th>{{ __('users.Validity_in_years') }}</th>
                                                        <th>{{ __('other.action') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($competencyUsers as $location)
                                                    <tr>
                                                        <td>{{ $location->id }}</td>
                                                        <td>{{ optional($location->user)->fname }}</td>
                                                        <td>{{ optional($location->competency)->name }}</td>
                                                        <td>{{ optional($location->service)->name }}</td>
                                                        <td>{{$location->date }}</td>
                                                        <td>{{$location->validity }}</td>
                                                        <td>
                                                            <div class="btn-location" role="group" aria-label="Service Actions">
                                                                <a href="#" class="btn icon btn-primary" data-bs-toggle-tooltip="{{ __('title.view') }}" data-bs-toggle="modal" data-bs-target="#view-location-modal-{{ $location->id }}">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                                                    </svg>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </section>
                            @else
                                <div class="alert alert-info">
                                    {{ __('No competency cards available') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('lib.training-confirm-dialog')
@endsection
