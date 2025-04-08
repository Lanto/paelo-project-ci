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
                            {{ $user->fname }} {{ $user->lname }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b> {{ __('app.training') }} : </b> {{ $user_training->training->name }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('assign-users.view', [$locale, $user_training->user_id]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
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
                            {{ $tasks_status[2] }} / {{ $tasks_status[0] }} {{ __('app.completed') }}
                        </h4>
                    </div>
                </div>
                <div id="chart-status"></div>
                @if (in_array($category_id, array(3, 4)))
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
                                            <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-primary delete">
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
                                            <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-primary delete">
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
                                <th class="table-reference"></th>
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
                                <<th class="table-actions">{{ __("app.actions") }}</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($user_training->training->modules as $module)
                            <tr>
                                @if ($category_id == 1)
                                <td></td>
                                @endif
                                <td></td>
                                <td>{{ $module->name }}</td>
                                @if ($category_id == 1)
                                <td>{{ 0 }}</td>
                                @endif
                                @if ($category_id == 2)
                                <td>{{ 0 }}</td>
                                @endif
                                @if (in_array($category_id, array(3, 4, 5, 6)))
                                <td>{{ 0 }}</td>
                                <td>{{ 0 }}</td>
                                <td>{{ 0 }}</td>
                                @endif
                                <td>{{ count($module->tasks) }}</td>
                                @if ($category_id == 1)
                                <td class="table-actions">
                                    <a href="#" class="text-primary view">
                                        <i class="ti ti-star fs-5"></i>
                                    </a>
                                </td>
                                @endif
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
                        <h4 class="mb-3 card-title">{{ __('app.documents_to_download') }} ({{ count($documents_to_download) }})</h4>
                        @if (!count($documents_to_download))
                        <div class="m-0">
                            <span>{{ __('app.no_attached_documents') }}</span>
                        </div>
                        @endif
                        <div class="{{ $setting->table_div_class }}">
                            <table class="{{ $setting->table_class }}">
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @foreach ($documents_to_download as $document_name => $document_path)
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
    });
</script>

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
@endsection