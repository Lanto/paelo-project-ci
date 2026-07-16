@extends('layouts.app-bo')
@section('title', $user_training->training->name)
@section('content')
@php $category_id = $user_training->training->category_id; @endphp
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ $user_training->user->fname }} {{ $user_training->user->lname }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b> {{ __('app.training') }} : </b> {{ $user_training->training->name }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('assign-users.view', [$locale, $user_training->user_id]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6 text-start">
                        <h4 class="card-title">
                            {{ __('app.status') }} : {{ $completed_training ? __('app.completed') : __('app.in_progress') }}
                        </h4>
                    </div>
                    <div class="col-md-6 text-end">
                        <h4 class="card-title">
                            @if ($category_id == 5)
                                {{ $tasks_status[1] ?? 0 }} / {{ $tasks_status[0] ?? 0 }} {{ __('app.completed') }}
                            @elseif (!empty($booklet_summary))
                                {{ $booklet_summary['mastered'] }} / {{ $booklet_summary['total'] }} {{ __('app.trainee_mastered') }}
                            @else
                                {{ $tasks_status[1] }} / {{ $tasks_status[0] }} {{ __('app.completed') }}
                            @endif
                        </h4>
                    </div>
                </div>
                <div id="chart-status"></div>
                @if (in_array($category_id, array(3, 4)))
                <hr>
                <div id="chart-modules"></div>
                <hr>
                <div class="row mt-3 mb-3">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6 text-start">
                                <h3>{{ __('app.supervisors') }}</h3>
                                <div class="mb-3 card-subtitle">
                                    {{ __('app.Total') }} <b>{{ count($user_training->supervisors) }}</b> {{ __('app.items') }}
                                </div>
                            </div>
                            <div class="col-md-6 text-end mt-3">
                                <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modal-dialog-select-supervisor" id="select-supervisor">
                                    <i class="ti ti-circle-plus fs-4"></i>
                                    {{ __("app.add_new") }}
                                </a>
                            </div>
                        </div>
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}">
                                <thead class="{{ $setting->table_thead_class }}">
                                    <tr>
                                        <th class="text-center">{{ __("app.primary") }}</th>
                                        <th>{{ __("app.first_name") }}</th>
                                        <th>{{ __("app.last_name") }}</th>
                                        <th class="table-actions">{{ __("app.actions") }}</th>
                                    </tr>
                                </thead>
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @foreach ($user_training->supervisors as $supervisor)
                                    @php
                                    $action = route('user-training.destroy-supervisor', [$locale, $supervisor->id]);
                                    $id = $supervisor->id;
                                    $name = $supervisor->fname . ' ' . $supervisor->lname;
                                    $message_question = __('message.confirmation_delete_item');
                                    $message_warning = "";
                                    @endphp
                                    <tr data-id="{{ $supervisor->id }}">
                                        <td class="text-center">
                                            @if ($supervisor->prime)
                                            <i class="ti ti-flag fs-5 text-success"></i>
                                            @endif
                                        </td>
                                        <td>{{ $supervisor->user->fname }}</td>
                                        <td>{{ $supervisor->user->lname }}</td>
                                        <td class="table-actions">
                                            <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                                <i class="ti ti-trash fs-5"></i>
                                            </a>
                                            @if (!$supervisor->prime)
                                                <form action="{{ route('users.set-prime', [$locale, 'role' => 'supervisor', 'user_id' => $supervisor->user_id, 'user_training_id' => $user_training->id]) }}"
                                                        method="POST"
                                                        style="display: inline;"
                                                        id="supervisor-form">
                                                    @csrf
                                                    @method('POST')
                                                    <i class="ti ti-flag fs-5 text-primary" onclick="document.getElementById('supervisor-form').submit();" style="cursor: pointer;"></i>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6 text-start">
                                <h3>{{ __('app.instructors') }}</h3>
                                <div class="mb-3 card-subtitle">
                                    {{ __('app.Total') }} <b>{{ count($user_training->instructors) }}</b> {{ __('app.items') }}
                                </div>
                            </div>
                            <div class="col-md-6 text-end mt-3">
                                <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modal-dialog-select-instructor" id="select-instructor">
                                    <i class="ti ti-circle-plus fs-4"></i>
                                    {{ __("app.add_new") }}
                                </a>
                            </div>
                        </div>
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}">
                                <thead class="{{ $setting->table_thead_class }}">
                                    <tr>
                                        <th class="text-center">{{ __("app.primary") }}</th>
                                        <th>{{ __("app.first_name") }}</th>
                                        <th>{{ __("app.last_name") }}</th>
                                        <th class="table-actions">{{ __("app.actions") }}</th>
                                    </tr>
                                </thead>
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @foreach ($user_training->instructors as $instructor)
                                    @php
                                    $action = route('user-training.destroy-instructor', [$locale, $instructor->id]);
                                    $id = $instructor->id;
                                    $name = $instructor->fname . ' ' . $instructor->lname;
                                    $message_question = __('message.confirmation_delete_item');
                                    $message_warning = "";
                                    @endphp
                                    <tr data-id="{{ $instructor->id }}">
                                        <td class="text-center">
                                            @if ($instructor->prime)
                                            <i class="ti ti-flag fs-5 text-success"></i>
                                            @endif
                                        </td>
                                        <td>{{ $instructor->user->fname }}</td>
                                        <td>{{ $instructor->user->lname }}</td>
                                        <td class="table-actions">
                                            <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                                <i class="ti ti-trash fs-5"></i>
                                            </a>
                                            @if (!$instructor->prime)
                                                <form action="{{ route('users.set-prime', [$locale, 'role' => 'instructor', 'user_id' => $instructor->user_id, 'user_training_id' => $user_training->id]) }}"
                                                        method="POST"
                                                        style="display: inline;"
                                                        id="instructor-form">
                                                    @csrf
                                                    @method('POST')
                                                    <i class="ti ti-flag fs-5 text-primary" onclick="document.getElementById('instructor-form').submit();" style="cursor: pointer;"></i>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h4 class="mb-4 card-title">{{ __('app.modules') }}</h4>
                    </div>
                    <div class="col-md-8 text-end">
                        <div class="mb-3 card-subtitle">
                            {{ __('app.Total') }} <b>{{ count($user_training->training->modules) }}</b> {{ __('app.items') }}
                        </div>
                    </div>
                </div>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                @if ($user_training->training->category_id == 1)
                                <th>{{ __("app.result") }}</th>    
                                @endif
                                <th class="table-reference">
                                    <button class="btn bg-info-subtle text-info collapsed" type="button" id="collapse-all">
                                        <i class="ti ti-layout-bottombar-collapse fs-4"></i>
                                    </button>
                                </th>
                                <th>{{ __("app.module") }}</th>
                                @if ($category_id == 1)
                                <th>{{ __("app.a") }}</th>
                                @endif
                                @if ($category_id == 2)
                                <th>{{ __("app.checked") }}</th>
                                @endif
                                @if (in_array($category_id, array(3, 4, 5, 6)))
                                <th>{{ __("app.a") }}</th>
                                <th>{{ __("app.i") }}</th>
                                <th>{{ __("app.s") }}</th>
                                @endif
                                <th>{{ __("app.tasks") }}</th>
                                @if ($category_id == 1)
                                <th class="table-actions">{{ __("app.actions") }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($user_training->user_training_modules as $user_training_module)
                            @php 
                            $module = $user_training_module->module;
                            $colspan = 6;
                            if ($category_id == 1) $colspan = 6;
                            if ($category_id == 2) $colspan = 4;
                            if (in_array($category_id, array(3, 4, 5, 6))) $colspan = 6;
                            $score = $user_training_module ? ($user_training_module->score < 0 ? 0 : $user_training_module->score) : 0;
                            $completion_date = $user_training_module ? $user_training_module->completion_date : '';
                            @endphp
                            <tr>
                                @if ($category_id == 1)
                                <td>
                                    @if ($user_training_module->completion_date)
                                        @if ($user_training_module->score >= 80)
                                            <i class="ti ti-star fs-5 text-primary"></i> 
                                            <span class="text-primary">
                                            @if ($module->type == 'Exam')
                                                ({{ $user_training_module->score }}) 
                                            @endif
                                            {{ $user_training_module->completion_date }}
                                            </span>
                                        @else
                                            <i class="ti ti-x fs-5 text-danger"></i>
                                            <span class="text-danger">
                                            @if ($module->type == 'Exam')
                                                ({{ $user_training_module->score }}) 
                                            @endif
                                            {{ $user_training_module->completion_date }}
                                            </span>
                                         @endif
                                     @endif
                                </td>
                                @endif
                                <td>
                                    <button class="btn bg-info-subtle text-info collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $module->id }}" aria-expanded="false" aria-controls="collapseExample">
                                        <i class="ti ti-layout-bottombar-collapse fs-4"></i>
                                    </button>
                                </td>
                                <td>{{ $module->name }}</td>
                                @if ($category_id == 1)
                                <td>{{ $completed_tasks_list[$module->id] ?? 0 }}</td>
                                @endif
                                @if ($category_id == 2)
                                <td>
                                    @if (isset($completed_tasks_list[$module->id]) && $completed_tasks_list[$module->id])
                                    <i class="ti ti-check fs-6 text-success"></i>
                                    @else
                                    <i class="ti ti-x fs-6 text-danger"></i>
                                    @endif
                                </td>
                                @endif
                                @if (in_array($category_id, array(3, 4, 5, 6)))
                                <td>{{ $completed_tasks_list_a_i_s[$module->id]["a"] ?? 0 }}</td>
                                <td>{{ $completed_tasks_list_a_i_s[$module->id]["i"] ?? 0 }}</td>
                                <td>{{ $completed_tasks_list_a_i_s[$module->id]["s"] ?? 0 }}</td>
                                @endif
                                <td>
                                    @if ($category_id == 2)
                                        {{ count($user_training->track_records) }}
                                    @else
                                        {{ count($module->tasks) }}
                                    @endif
                                </td>
                                @if ($category_id == 1)
                                    @if (!$user_training_module->completion_date)
                                    <td class="table-actions">
                                        @if (!$user_training_module->completion_date || $user_training_module->score < 80)
    +                                        <a href="{{ route('user-training.add-result-module', [$locale, $user_training_module->id]) }}" class="text-primary view" data-bs-toggle-tooltip="{{ __('title.attestation') }}">
    +                                            <i class="ti ti-star fs-5"></i>
    +                                        </a>
    +                                    @endif
                                    </td>
                                    @endif
                                @endif
                            </tr>
                            <tr class="accordion-collapse collapse" id="collapse-{{ $module->id }}">
                                <td class="table-reference"></td>
                                <td colspan="{{ $colspan }}">
                                    @if (isset($track_record_modules[$module->id]) && count($track_record_modules[$module->id]))
                                    <div>
                                        {{ __('app.showing') }} <b>1-{{ count($track_record_modules[$module->id]) }}</b> {{ __('app.of') }} <b>{{ count($track_record_modules[$module->id]) }}</b> {{ __('app.items') }}
                                    </div>
                                    <div class="{{ $setting->table_div_class }}">
                                        <table class="{{ $setting->table_class }}" style="width: 100%;">
                                            <thead class="{{ $setting->table_thead_class }}">
                                                <tr>
                                                    <th class="table-reference">#</th>
                                                    @if ($category_id == 1)
                                                    <th>{{ __("app.type") }}</th>
                                                    <th>{{ __("app.title") }}</th>
                                                    <th>{{ __("app.question") }}</th>
                                                    <th>{{ __("app.a") }}</th>
                                                    <th>{{ __("app.date") }}</th>
                                                    @endif
                                                    @if ($category_id == 2)
                                                    <th>{{ __("app.title") }}</th>
                                                    <th>{{ __("app.checked") }}</th>
                                                    <th>{{ __("app.date") }}</th>
                                                    @endif
                                                    @if (in_array($category_id, array(3, 4, 6)))
                                                    <th>{{ __("app.title") }}</th>
                                                    <th>{{ __("app.a") }}</th>
                                                    <th>{{ __("app.date") }}</th>
                                                    <th>{{ __("app.i") }}</th>
                                                    <th>{{ __("app.instructor") }}</th>
                                                    <th>{{ __("app.s") }}</th>
                                                    <th>{{ __("app.supervisor") }}</th>
                                                    @endif
                                                    @if ($category_id == 5)
                                                    <th>{{ __("app.title") }}</th>
                                                    <th>{{ __("app.question") }}</th>
                                                    <th>{{ __("app.a") }}</th>
                                                    <th>{{ __("app.date") }}</th>
                                                    <th>{{ __("app.response") ?? 'Réponse' }}</th>
                                                    <th>{{ __("app.rating") ?? 'Étoiles' }}</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody class="{{ $setting->table_tbody_class }}">
                                                @foreach ($track_record_modules[$module->id] as $i => $track_record)
                                                @php $task_completed_date = $completed_tasks_list_all[$track_record->module_id][$track_record->task_id]; @endphp
                                                <tr data-id="{{ $track_record->id }}">
                                                    <td class="table-reference">{{ $i + 1 }}</td>
                                                    @if ($category_id == 1)
                                                    <td>{{ __('app.' . $module->type) }}</td>
                                                    <td>{{ $track_record->task->title }}</td>
                                                    <td>{{ $track_record->task->question }}</td>
                                                    <td>
                                                        @if ($task_completed_date)
                                                        <i class="ti ti-check fs-6 text-success"></i>
                                                        @else
                                                        <i class="ti ti-x fs-6 text-danger"></i>
                                                        @endif
                                                    </td>
                                                    <td>{{ $task_completed_date }}</td>
                                                    @endif
                                                    @if ($category_id == 2)
                                                    <td>{{ $track_record->task->title }}</td>
                                                    <td>
                                                        @if ($task_completed_date)
                                                        <i class="ti ti-check fs-6 text-success"></i>
                                                        @else
                                                        <i class="ti ti-x fs-6 text-danger"></i>
                                                        @endif
                                                    </td>
                                                    <td>{{ $task_completed_date }}</td>
                                                    @endif
                                                    @if (in_array($category_id, array(3, 4, 6)))
                                                    <td>{{ $track_record->task->title }}</td>
                                                    <td>
                                                        @if ((int) $track_record->trainee === 0)
                                                        <i class="ti ti-x fs-6 text-danger"></i>
                                                        @elseif ((int) $track_record->trainee === 1)
                                                        <i class="ti ti-check fs-6 text-warning"></i>
                                                        @elseif ((int) $track_record->trainee === 2)
                                                        <i class="ti ti-settings fs-6 text-primary"></i>
                                                        @elseif ((int) $track_record->trainee >= 3)
                                                        <i class="ti ti-checks fs-6 text-success"></i>
                                                        @else
                                                        <i class="ti ti-x fs-6 text-danger"></i>
                                                        @endif
                                                    </td>
                                                    <td>{{ $track_record->trainee_date }}</td>
                                                    <td>
                                                        @if ((int) $track_record->instructor === 1)
                                                        <i class="ti ti-check fs-6 text-success"></i>
                                                        @else
                                                        <i class="ti ti-x fs-6 text-danger"></i>
                                                        @endif
                                                    </td>
                                                    <td>{{ $track_record->instructor_date }}</td>
                                                    <td>
                                                        @if ((int) $track_record->supervisor === 1)
                                                        <i class="ti ti-check fs-6 text-success"></i>
                                                        @else
                                                        <i class="ti ti-x fs-6 text-danger"></i>
                                                        @endif
                                                    </td>
                                                    <td>{{ $track_record->supervisor_date }}</td>
                                                    @endif
                                                    @if ($category_id == 5)
                                                    <td>{{ $track_record->task->title }}</td>
                                                    <td>{{ $track_record->task->question }}</td>
                                                    <td>
                                                        @if ($track_record->answer_points && $track_record->answer_points > 0)
                                                        <i class="ti ti-check fs-6 text-success"></i>
                                                        @else
                                                        @endif
                                                    </td>
                                                    <td>{{ $track_record->trainee_date ?: ($track_record->last_stop ? date('Y-m-d', $track_record->last_stop) : ($track_record->updated_at ? $track_record->updated_at->format('Y-m-d') : '')) }}</td>
                                                    <td>{{ $track_record->comments ?? '' }}</td>
                                                    <td>
                                                        @php
                                                            $star_value = 0;
                                                            $ap = abs($track_record->answer_points ?? 0);
                                                            $raw_answer = $track_record->answer ?? null;
                                                            $trainee_val = (int) ($track_record->trainee ?? 0);
                                                            
                                                            // Priorité 1 : la valeur brute "answer" (1-5 pour grade)
                                                            if (is_numeric($raw_answer) && $raw_answer >= 1 && $raw_answer <= 5) {
                                                                $star_value = (int) $raw_answer;
                                                            }
                                                            // Priorité 2 : trainee si entre 1-5 et answer_points vaut 1 (données migrées)
                                                            elseif ($trainee_val >= 1 && $trainee_val <= 5 && $ap <= 1) {
                                                                $star_value = $trainee_val;
                                                            }
                                                            // Priorité 3 : trainee > 5 (ex: notation sur 10), ramener sur 5
                                                            elseif ($trainee_val > 5 && $ap <= 1) {
                                                                $star_value = min(5, (int) round($trainee_val / 2));
                                                            }
                                                            // Priorité 4 : answer_points si entre 1-5
                                                            elseif ($ap >= 1 && $ap <= 5) {
                                                                $star_value = $ap;
                                                            }
                                                            // Priorité 5 : answer_points > 5 = chercher dans answers
                                                            elseif ($ap > 5 && $ap < 1000000) {
                                                                $ans = \App\Models\Answer::find($ap);
                                                                if ($ans && $ans->order) {
                                                                    $star_value = min(5, (int) $ans->order);
                                                                }
                                                            }
                                                        @endphp
                                                        @if ($star_value > 0)
                                                            <span style="white-space:nowrap;">
                                                            @for ($s = 1; $s <= 5; $s++)
                                                                @if ($s <= $star_value)
                                                                    <i class="ti ti-star-filled text-warning fs-5"></i>
                                                                @else
                                                                    <i class="ti ti-star text-muted fs-5"></i>
                                                                @endif
                                                            @endfor
                                                            </span>
                                                        @endif
                                                    </td>
                                                    @endif
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @endif
                                </td>
                                <td class="table-reference"></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-5">
                        <h4 class="mb-3 card-title">{{ __('app.training_documents') }} ({{ count($training_documents) }})</h4>
                        @if (!count($training_documents))
                        <div class="m-0">
                            <span>{{ __('app.no_attached_documents') }}</span>
                        </div>
                        @endif
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}">
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @foreach ($training_documents as $document_name => $document_path)
                                    @php
                                    $link_path = route('other.download', [$locale, $document_name]);
                                    $name = $document_name;
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ $link_path }}">
                                                <h5>{{ $document_name }}</h5>
                                            </a>
                                        </td>
                                        <td class="table-actions">
                                            <a href="{{ $link_path }}" class="text-primary edit" data-bs-toggle-tooltip="{{ __('app.download') }}">
                                                <i class="ti ti-download fs-5"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6 mb-5">
                        <h4 class="mb-3 card-title">{{ __('app.user_uploaded_documents') }} ({{ count($user_training_documents) }})</h4>
                        @if (!count($user_training_documents))
                        <div class="m-0">
                            <span>{{ __('app.no_attached_documents') }}</span>
                        </div>
                        @endif
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}">
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @foreach ($user_training_documents as $document_name => $document_path)
                                    @php
                                    $link_path = route('other.download', [$locale, $document_name]);
                                    $name = $document_name;
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ $link_path }}">
                                                <h5>{{ $document_name }}</h5>
                                            </a>
                                        </td>
                                        <td class="table-actions">
                                            <a href="{{ $link_path }}" class="text-primary edit" data-bs-toggle-tooltip="{{ __('app.download') }}">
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
                <div class="row">
                    <div class="col-md-6 mb-5">
                        <h4 class="mb-3 card-title">{{ __('app.documents_to_download') }} ({{ count($documents_to_download) + $user_training->training->signature_required }})</h4>
                        @if (!(count($documents_to_download) + $user_training->training->signature_required))
                        <div class="m-0">
                            <span>{{ __('app.no_attached_documents') }}</span>
                        </div>
                        @endif
                        @foreach ($documents_to_download as $document_name => $document_path)
                            <a href="{{ $document_path }}" target="_blank" class="btn btn-info">
                                {!! $document_name !!}
                            </a>
                        @endforeach
                        @if ($user_training->training->signature_required)
                        <a href="{{ $user_training->signature }}" download="{{ __('app.signature') }}-{{ auth()->user()->uid }}.png" class="btn btn-info">
                            <i class="ti ti-writing-sign fs-4"></i>
                            {{ __('app.signature') }}
                        </a>
                        @endif
                    </div>
                    <div class="col-md-6 mb-5">
                        <h4 class="mb-3 card-title">{{ __('app.documents_added_by_trainer') }} ({{ count($documents_added_by_trainer) }})</h4>
                        @if (!count($documents_added_by_trainer))
                        <div class="m-0">
                            <span>{{ __('app.no_attached_documents') }}</span>
                        </div>
                        @endif
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}">
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @foreach ($documents_added_by_trainer as $document_name => $document_path)
                                    @php
                                    $link_path = route('other.download', [$locale, $document_name]);
                                    $name = $document_name;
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
                <div class="row">
                    <div class="col-md-6 mb-5">
                        <h4 class="mb-3 card-title">{{ __('app.activity_documents_added_by_trainer') }} ({{ count($activity_documents_added_by_trainer) }})</h4>
                        @if (!count($activity_documents_added_by_trainer))
                        <div class="m-0">
                            <span>{{ __('app.no_attached_documents') }}</span>
                        </div>
                        @endif
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}">
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @foreach ($activity_documents_added_by_trainer as $document_name => $document_path)
                                    @php
                                    $link_path = route('other.download', [$locale, $document_name]);
                                    $name = $document_name;
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ $link_path }}">
                                                <h5>{{ $document_name }}</h5>
                                            </a>
                                        </td>
                                        <td class="table-actions">
                                            <a href="{{ $link_path }}" class="text-primary edit" data-bs-toggle-tooltip="{{ __('app.download') }}">
                                                <i class="ti ti-download fs-5"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6 mb-5">
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal dialog select supervisor -->
<form action="{{ route('user-training.store-supervisor', $locale) }}" method="POST" id="modal-dialog-select-supervisor-form">
    @csrf
    <input type="hidden" name="user_training_id" value="{{ $user_training->id }}" />
    <div id="modal-dialog-select-supervisor" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-select-supervisor-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-info text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-select-supervisor-label">
                        {{ __('app.select_supervisor') }} :
                        {{ $user_training->training->name }} ({{ $user_training->user->fname }} {{ $user_training->user->lname }})
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="table-reference">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="supervisor_select_all" title="{{ __('app.select_all') }}" data-bs-toggle="tooltip">
                                        </div>
                                    </th>
                                    <th>{{ __("users.first_name") }}</th>
                                    <th>{{ __("users.last_name") }}</th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($supervisors as $user)
                                <tr>
                                    <td class="table-reference">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input supervisor-select" id="supervisor_select_{{ $user->id }}" name="supervisor_id[{{ $user->id }}]" value="{{ $user->id }}" title="{{ $user->fname }} {{ $user->lname }}" data-bs-toggle="tooltip">
                                        </div>
                                    </td>
                                    <td>{{ $user->fname }}</td>
                                    <td>{{ $user->lname }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-device-floppy fs-4"></i>
                        {{ __('app.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal dialog select instructor -->
<form action="{{ route('user-training.store-instructor', $locale) }}" method="POST" id="modal-dialog-select-instructor-form">
    @csrf
    <input type="hidden" name="user_training_id" value="{{ $user_training->id }}" />
    <div id="modal-dialog-select-instructor" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-select-instructor-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-info text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-select-instructor-label">
                        {{ __('app.select_instructor') }} :
                        {{ $user_training->training->name }} ({{ $user_training->user->fname }} {{ $user_training->user->lname }})
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="table-reference">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="instructor_select_all" title="{{ __('app.select_all') }}" data-bs-toggle="tooltip">
                                        </div>
                                    </th>
                                    <th>{{ __("users.first_name") }}</th>
                                    <th>{{ __("users.last_name") }}</th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($instructors as $user)
                                <tr>
                                    <td class="table-reference">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input instructor-select" id="instructor_select_{{ $user->id }}" name="instructor_id[{{ $user->id }}]" value="{{ $user->id }}" title="{{ $user->fname }} {{ $user->lname }}" data-bs-toggle="tooltip">
                                        </div>
                                    </td>
                                    <td>{{ $user->fname }}</td>
                                    <td>{{ $user->lname }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-device-floppy fs-4"></i>
                        {{ __('app.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal attestation module -->
<form action="{{ route('user-training.attestation-module', [$locale]) }}" method="POST" id="modal-dialog-attestation-module-form">
    @csrf
    <input type="hidden" name="user_training_id" value="{{ $user_training->id }}" />
    <input type="hidden" name="user_training_module_id" id="user_training_module_id" value="" />
    <div id="modal-dialog-attestation-module" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-attestation-module-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-warning text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-module-label">
                        {{ __('message.confirmation') }} : {{ $user_training->training->name }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5>{{ __('message.assign_attestation_for_module') }} <b id="user_training_module_name"></b> ?</h5>
                        </div>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-check fs-4"></i>
                        {{ __('app.ok') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        $("#modal-dialog-select-supervisor #supervisor_select_all").click(function() {
            if (this.checked) {
                $("#modal-dialog-select-supervisor .supervisor-select").prop("checked", true);
            } else {
                $("#modal-dialog-select-supervisor .supervisor-select").prop("checked", false);
            }
        });

        $("#modal-dialog-select-instructor #instructor_select_all").click(function() {
            if (this.checked) {
                $("#modal-dialog-select-instructor .instructor-select").prop("checked", true);
            } else {
                $("#modal-dialog-select-instructor .instructor-select").prop("checked", false);
            }
        });

        $('#collapse-all').click(function() {
            $('.accordion-collapse').each(function() {
                if ($(this).hasClass('show')) {
                    $(this).collapse('hide');
                } else {
                    $(this).collapse('show');
                }
            });
        });

        $("a.attestation-module").click(function() {
            $("#user_training_module_id").val("");
            $("#user_training_module_name").html("");
            var id = $(this).data("id");
            var name = $(this).data("name");
            $("#user_training_module_id").val(id);
            $("#user_training_module_name").html('"' + name + '"');
        });
    });
</script>

@if (in_array($category_id, array(3, 4)))
<script type="text/javascript">
    $(function() {
        var options_basic = {
            series: <?php echo $chart_modules_data ?>,
            chart: {
                fontFamily: "inherit",
                type: "bar",
                height: 350,
                toolbar: {
                    show: true,
                },
            },
            grid: {
                borderColor: "transparent",
            },
            colors: ["var(--bs-primary)", "var(--bs-dark)", "var(--bs-success)", "var(--bs-warning)", "var(--bs-secondary)"],
            plotOptions: {
                bar: {
                    horizontal: false,
                    distributed: true
                },
            },
            dataLabels: {
                enabled: false,
            },
            plotOptions: {
                series: {
                    borderRadius: '25%'
                }
            },
            title: {
                text: "{{ __('app.summary_per_module') }}"
            },
            xaxis: {
                categories: <?php echo json_encode(array_values($chart_modules_label)) ?>,
                labels: {
                    style: {
                        colors: "#a1aab2",
                    },
                },
            },
            yaxis: {
                max: 100,
                title: {
                    text: "{{ __('app.completition_percentage') }}",
                },
                labels: {
                    style: {
                        colors: "#a1aab2",
                    },
                    formatter: function(value) {
                        return Math.floor(value);
                    }
                },
            },
            tooltip: {
                theme: "dark",
                valueSuffix: ' %'
            }
        };

        var chart_modules_two = new ApexCharts(document.querySelector("#chart-modules"), options_basic);
        chart_modules_two.render();
    });
</script>

@php
    $statusChartCategories = [
        __('app.total'),
        __('app.trainee_read'),
        __('app.trainee_in_progress'),
        __('app.trainee_mastered'),
        __('app.instructor'),
        __('app.supervisor'),
    ];
@endphp
<script type="text/javascript">
    $(function() {
        var options_basic = {
            series: [{
                name: "{{ __('app.count') }}",
                data: <?php echo json_encode($booklet_chart_data ?? $tasks_status) ?>
            }],
            chart: {
                fontFamily: "inherit",
                type: "bar",
                height: 350,
                toolbar: {
                    show: true,
                },
            },
            grid: {
                borderColor: "transparent",
            },
            colors: ["var(--bs-info)", "var(--bs-primary)", "var(--bs-dark)", "var(--bs-success)", "var(--bs-warning)", "var(--bs-secondary)"],
            plotOptions: {
                bar: {
                    horizontal: false,
                    distributed: true
                },
            },
            dataLabels: {
                enabled: false,
            },
            xaxis: {
                categories: @json($statusChartCategories),
                labels: {
                    style: {
                        colors: "#a1aab2",
                    },
                },
            },
            yaxis: {
                title: {
                    text: "{{ __('app.count') }}",
                },
                labels: {
                    style: {
                        colors: "#a1aab2",
                    },
                    formatter: function(value) {
                        return Math.floor(value);
                    }
                },
            },
            tooltip: {
                theme: "dark",
            },
        };

        var chart_status_two = new ApexCharts(document.querySelector("#chart-status"), options_basic);
        chart_status_two.render();
    });
</script>
@else
<script type="text/javascript">
    $(function() {
        var options_basic = {
            series: [{
                name: "{{ __('app.count') }}",
                data: <?php echo json_encode($tasks_status) ?>
            }],
            chart: {
                fontFamily: "inherit",
                type: "bar",
                height: 350,
                toolbar: {
                    show: true,
                },
            },
            grid: {
                borderColor: "transparent",
            },
            colors: ["var(--bs-primary)", "var(--bs-success)", "var(--bs-warning)"],
            plotOptions: {
                bar: {
                    horizontal: false,
                    distributed: true
                },
            },
            dataLabels: {
                enabled: false,
            },
            xaxis: {
                categories: [
                    "{{ __('app.total') }}",
                    "{{ __('app.completed') }}",
                    "{{ __('app.not_completed') }}"
                ],
                labels: {
                    style: {
                        colors: "#a1aab2",
                    },
                },
            },
            yaxis: {
                title: {
                    text: "{{ __('app.count') }}",
                },
                labels: {
                    style: {
                        colors: "#a1aab2",
                    },
                    formatter: function(value) {
                        return Math.floor(value);
                    }
                },
            },
            tooltip: {
                theme: "dark",
            },
        };

        var chart_status_two = new ApexCharts(document.querySelector("#chart-status"), options_basic);
        chart_status_two.render();
    });
</script>
@endif

@endsection