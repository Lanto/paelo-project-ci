@extends('layouts.app-bo')
@section('title', __("menus.temporary_user_profiles"))
@section('content')
<style>
    .bg-authorized {
        background-color: Green;
        color : white;
    }
    .bg-pending {
        background-color: Red;
        color : white;
    }
    .badge{
        font-size: 13px;
        font-weight: bold;
        border-radius: 8px;
        padding: 10px;
    }
    #table-users thead th a.sortable-col {
        color: inherit;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }
    #table-users thead th a.sortable-col:hover {
        text-decoration: underline;
    }
</style>
@php
    $isContractorResponsible = (int) optional(auth()->user()->role_user)->role_id === \App\Models\Role::CONTRACTOR_RESPONSIBLE_ROLE_ID;
    $canAddCompetencyCard = !in_array((int) optional(auth()->user()->role_user)->role_id, [2, 3, 4, 5], true);
    $sortUrl = function (string $column): string {
        return request()->fullUrlWithQuery([
            'sort_by' => $column,
            'sort_dir' => (request('sort_by') === $column && request('sort_dir') === 'asc') ? 'desc' : 'asc',
        ]);
    };
    $sortIcon = function (string $column): string {
        if (request('sort_by') !== $column) {
            return '';
        }
        return request('sort_dir') === 'asc'
            ? '<i class="ti ti-chevron-up"></i>'
            : '<i class="ti ti-chevron-down"></i>';
    };
@endphp
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="majesticons:users-line"></iconify-icon>
                            {{ __('menus.temporary_user_profiles') }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ $isContractorResponsible ? route('users.employee-list', $locale) : route('users.index', ['locale' => $locale, 'is_temporary' => 0]) }}" class="btn btn-secondary" title="{{ __('app.back') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" class="me-1">
                                <path fill="currentColor" d="M20 11H7.83l5.59-5.59L12 4l-8 8l8 8l1.41-1.41L7.83 13H20v-2z"/>
                            </svg>
                            {{ __('app.back') }}
                        </a>
                        @if(!$isContractorResponsible)
                        <a href="{{ route('users.temporary-log', $locale) }}" class="btn btn-info" title="{{ __('app.view_temporary_logs') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" class="me-1">
                                <path fill="currentColor" d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1s-1-.45-1-1s.45-1 1-1zm-2 14l-4-4l1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/>
                            </svg>
                            {{ __('users.view_temporary_logs') }}
                        </a>
                        @endif
                    </div>
                </div>
                <form action="{{ route('users.index_temporary', [$locale]) }}" method="GET" id="form-search">
                    <div class="mt-3 ms-2 me-2">
                        {{ $users->appends(request()->query())->links() }}
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}" id="table-users">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="sticky-search-button table-actions">{{ __('users.actions') }}</th>
                                    <th class="sticky-search-button">
                                        <a href="{{ $sortUrl('status') }}" class="sortable-col">
                                            {{ __('app.status') }}
                                            {!! $sortIcon('status') !!}
                                        </a>
                                    </th>
                                    <th class="sticky-search-button">
                                        <a href="{{ $sortUrl('uid') }}" class="sortable-col">
                                            {{ __('users.id_matricule_num') }}
                                            {!! $sortIcon('uid') !!}
                                        </a>
                                    </th>
                                    <th class="sticky-search-button">
                                        <a href="{{ $sortUrl('fname') }}" class="sortable-col">
                                            {{ __('users.first_name') }}
                                            {!! $sortIcon('fname') !!}
                                        </a>
                                    </th>
                                    <th class="sticky-search-button">
                                        <a href="{{ $sortUrl('lname') }}" class="sortable-col">
                                            {{ __('users.last_name') }}
                                            {!! $sortIcon('lname') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('username') }}" class="sortable-col">
                                            {{ __('users.username') }}
                                            {!! $sortIcon('username') !!}
                                        </a>
                                    </th>
                                    @if(auth()->user()->role_user->role_id != 5)
                                    <th>
                                        <a href="{{ $sortUrl('dateofbirth') }}" class="sortable-col">
                                            {{ __('users.date_of_birth') }}
                                            {!! $sortIcon('dateofbirth') !!}
                                        </a>
                                    </th>
                                    @endif
                                    @if(auth()->user()->role_user->role_id != 5)
                                    <th>
                                        <a href="{{ $sortUrl('email') }}" class="sortable-col">
                                            {{ __('users.corporate_e_mail') }}
                                            {!! $sortIcon('email') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('email2') }}" class="sortable-col">
                                            {{ __('users.personal_e_mail') }}
                                            {!! $sortIcon('email2') !!}
                                        </a>
                                    </th>
                                    @endif
                                    <th>
                                        <a href="{{ $sortUrl('lang') }}" class="sortable-col">
                                            {{ __('users.language') }}
                                            {!! $sortIcon('lang') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('datestart') }}" class="sortable-col">
                                            {{ __('users.start_date') }}
                                            {!! $sortIcon('datestart') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('datestop') }}" class="sortable-col">
                                            {{ __('users.stop_date') }}
                                            {!! $sortIcon('datestop') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('section_id') }}" class="sortable-col">
                                            {{ __('users.section') }}
                                            {!! $sortIcon('section_id') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('work_id') }}" class="sortable-col">
                                            {{ __('users.job') }}
                                            {!! $sortIcon('work_id') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('department_id') }}" class="sortable-col">
                                            {{ __('users.department') }}
                                            {!! $sortIcon('department_id') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('subdepartment_id') }}" class="sortable-col">
                                            {{ __('users.sub_department') }}
                                            {!! $sortIcon('subdepartment_id') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('location_id') }}" class="sortable-col">
                                            {{ __('users.location_division') }}
                                            {!! $sortIcon('location_id') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('employer_id') }}" class="sortable-col">
                                            {{ __('users.employer') }}
                                            {!! $sortIcon('employer_id') !!}
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ $sortUrl('job_status') }}" class="sortable-col">
                                            {{ __('users.job_status') }}
                                            {!! $sortIcon('job_status') !!}
                                        </a>
                                    </th>
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">
                                        <a class="btn bg-danger-subtle text-danger" href="{{ route('users.index_temporary', [$locale]) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-filter-off fs-4"></i>
                                        </a>
                                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-search fs-4"></i>
                                        </button>
                                        <button class="btn bg-primary-subtle text-primary" type="submit" name="per_page" value="all" title="Tous" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            Tous
                                        </button>
                                    </th>
                                    <th>
                                        <select class="form-select" id="status" name="status" aria-label="{{ __('app.status') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($status as $key => $val)
                                            <option value="{{ $key }}">{{ $val }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th><input type="text" class="form-control" id="matricule_id" name="matricule_id" /></th>
                                    <th><input type="text" class="form-control" id="fname" name="fname" /></th>
                                    <th><input type="text" class="form-control" id="lname" name="lname" /></th>
                                    <th><input type="text" class="form-control" id="username" name="username" /></th>
                                    @if(auth()->user()->role_user->role_id != 5)
                                    <th></th>
                                    @endif
                                    @if(auth()->user()->role_user->role_id != 5)
                                    <th><input type="text" class="form-control" id="email" name="email" /></th>
                                    <th><input type="text" class="form-control" id="email2" name="email2" /></th>
                                    @endif
                                    <th>
                                        <select class="form-select" id="lang" name="lang" aria-label="{{ __('users.language') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($langs as $lang)
                                            <option value="{{ $lang->code }}">{{ $lang->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <input type="text" class="form-control daterange" id="datestart" name="datestart" />
                                    </th>
                                    <th>
                                        <input type="text" class="form-control daterange" id="datestop" name="datestop" />
                                    </th>
                                    <th>
                                        <select class="form-select select2" id="section_id" name="section_id" aria-label="{{ __('users.section') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($sections as $section)
                                            <option value="{{ $section->id }}">{{ $section->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <select class="form-select select2" id="work_id" name="work_id" aria-label="{{ __('users.job') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($works as $work)
                                            <option value="{{ $work->id }}">{{ $work->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <select class="form-select select2" id="department_id" name="department_id" aria-label="{{ __('app.department') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <select class="form-select select2" id="subdepartment_id" name="subdepartment_id" aria-label="{{ __('app.sub_department') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($subdepartments as $subdepartment)
                                            <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <select class="form-select select2" id="location_id" name="location_id" aria-label="{{ __('users.location_division') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($locations as $location)
                                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <select class="form-select select2" id="employer_id" name="employer_id" aria-label="{{ __('app.employer') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($employers as $employer)
                                            <option value="{{ $employer->id }}">{{ $employer->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th>
                                        <select class="form-select" id="job_status" name="job_status" aria-label="{{ __('app.job_status') }}">
                                            <option value="">&nbsp;</option>
                                            @foreach ($job_status as $job_st)
                                            <option value="{{ $job_st->id }}">{{ $job_st->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($users as $user)
                                <tr>
                                    <td class="sticky-search-button">
                                        @if(!$isContractorResponsible)
                                        <a href="{{ route('users.approve', [$locale, $user->id]) }}" class="btn icon btn-success" title="{{ __('app.approved') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M9 16.17L4.83 12l-1.42 1.41L9 19L21 7l-1.41-1.41L9 16.17z"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('users.view', [$locale, $user->id]) }}" class="btn icon btn-info" title="{{ __('app.view') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                <path d="M12 4c-4.9 0-8.8 5.1-8.8 6s3.9 6 8.8 6 8.8-5.1 8.8-6-3.9-6-8.8-6zm0 10c-2.2 0-4-1.8-4-4s1.8-4 4-4 4 1.8 4 4-1.8 4-4 4z" />
                                            </svg>
                                        </a>
                                        @endif
                                        @if($canAddCompetencyCard)
                                        <a href="{{ route('competencyuser.create', ['locale' => $locale, 'userID' => $user->id, 'return_to' => 'temporary']) }}" class="btn icon btn-warning" title="{{ __('users.add_competency_card') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6z"/>
                                            </svg>
                                        </a>
                                        @endif                                
                                        <a href="{{ route('users.destroy', [$locale, $user->id]) }}" 
                                            class="btn icon btn-danger" 
                                            title="{{ __('app.delete') }}"
                                            onclick="return confirm('{{ __('app.are_you_sure_delete_user') }}');">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41z"/>
                                            </svg>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        @if($user->status == -2)
                                        <span class="badge bg-pending w-100">{{ __('app.pending') }}</span>
                                        @elseif($user->status == -1)
                                        <span class="badge bg-authorized w-100">{{ __('app.authorized') }}</span>
                                        @endif
                                    </td>
                                    <td class="sticky-search-button">
                                        @if($isContractorResponsible)
                                            {{ $user->uid }}
                                        @else
                                            <a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->uid }}</a>
                                        @endif
                                    </td>
                                    <td class="sticky-search-button">{{ $user->fname }}</td>
                                    <td class="sticky-search-button">{{ $user->lname }}</td>
                                    <td>
                                        @if($isContractorResponsible)
                                            {{ $user->username }}
                                        @else
                                            <a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->username }}</a>
                                        @endif
                                    </td>
                                     @if(auth()->user()->role_user->role_id != 5)
                                    <td>{{ $user->dateofbirth }}</td>
                                    @endif
                                     @if(auth()->user()->role_user->role_id != 5)
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->email2 }}</td>
                                    @endif
                                    <td>
                                    @foreach ($langs as $ln)
                                        @if ($ln->code == $user->lang)
                                            {{ $ln->name }}
                                        @endif
                                    @endforeach
                                    </td>
                                    <td>{{ $user->datestart }}</td>
                                    <td>{{ $user->datestop }}</td>
                                    <td>{{ optional($user->section)->name }}</td>
                                    <td>{{ optional($user->work)->name }}</td>
                                    <td>{{ optional(($user->department))->name }}</td>
                                    <td>{{ optional(($user->subdepartment))->name }}</td>
                                    <td>{{ optional(($user->location))->name }}</td>
                                    <td>{{ optional(($user->employer))->name }}</td>
                                    <td>
                                    @foreach ($job_status as $job_st)
                                        @if ($job_st->id == $user->job_status)
                                            {{ __('users.' . $job_st->name) }}
                                        @endif
                                    @endforeach
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<!-- Modal de confirmation -->
<div class="modal fade" id="modal-dialog-confirm" tabindex="-1" aria-labelledby="modal-title" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="modal-title">{{ __('app.confirm') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body">
                {{ __('app.are_you_sure') }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                <button type="button" class="btn btn-primary" id="modal-confirm-button" onclick="performAction(document.getElementById('action').value)">{{ __('app.confirm') }}</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $(".daterange").val('');

        $('.daterange').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });

        <?php foreach ($parameters as $key => $val) { ?>
            $("#<?= $key ?>").val("<?= $val ?>").trigger("change");
            $("select#<?= $key ?>").change(function() {
                $("form#form-search").submit();
            });
        <?php } ?>

        set_sticky_cols(document.querySelector("table#table-users"), [1, 2, 3, 4, 5]);
    });

    function performAction(val) {
        let action = document.getElementById('action');
        if (routes[val]) {
            window.location.replace(routes[val]);
        }

        if (action.value == 'enable' || action.value == 'disable' || action.value == 'exportqr') {
            $('#modal-dialog-confirm').modal('hide');
            if (routes[action.value]) {
                window.location.replace(routes[action.value]);
            }
            action.value = "";
        }
    }

    // set_sticky_cols
    function set_sticky_cols(table, cols) {
        cols.forEach(colIndex => {
            let offset = 0;
            for (let j = 1; j < colIndex; j++) {
                const cell = table.querySelector(`tr:first-child td:nth-child(${j}), tr:first-child th:nth-child(${j})`);
                if (cell) {
                    offset += cell.offsetWidth;
                }
            }

            table.querySelectorAll(`td:nth-child(${colIndex}), th:nth-child(${colIndex})`).forEach(cell => {
                cell.style.position = "sticky";
                cell.style.left = offset + "px";
                cell.style.zIndex = 8;
            });
        });
    }
</script>
@endsection