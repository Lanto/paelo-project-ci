@extends('layouts.app-bo')
@section('title', __("inspection.assign_inspections_by_users"))
@section('content')

<div class="main-content container-fluid">
    <div class="mb-3 mb-md-0 d-flex align-items-center justify-content-between">
        <div class="text-center flex-grow-1">
            <h4 class="fs-6 mb-4">{{ __('inspection.assign_inspections_by_users') }}</h4>
        </div>
        <div>
            <a href="{{ route('inspections.index', [$locale]) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                {{ __("app.back") }}
            </a>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <form action="{{ route('inspection-assign-users.list', $locale) }}" method="GET" id="form-search">
                <div class="mt-3 ms-2 me-2">
                    {{ $users->appends(request()->query())->links() }}
                </div>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}" id="assign-user-list">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="sticky-search-button">#</th>
                                <th>{{ __('users.id_matricule_num') }}</th>
                                <th>{{ __('app.nap') }}</th>
                                <th>{{ __('users.first_name') }}</th>
                                <th>{{ __('users.last_name') }}</th>
                                <th>{{ __('users.username') }}</th>
                                <th>{{ __('users.department') }}</th>
                                <th>{{ __('users.status') }}</th>
                                <th class="table-actions">{{ __("app.actions") }}</th>
                            </tr>
                        </thead>
                        <thead class="thead-light">
                            <tr>
                                <th class="table-reference"></th>
                                <th>
                                    <input type="text" class="form-control" id="uid" name="uid" />
                                </th>
                                <th>
                                    <input type="text" class="form-control" id="nas" name="nas" />
                                </th>
                                <th>
                                    <input type="text" class="form-control" id="fname" name="fname" />
                                </th>
                                <th>
                                    <input type="text" class="form-control" id="lname" name="lname" />
                                </th>
                                <th>
                                    <input type="text" class="form-control" id="username" name="username" />
                                </th>
                                <th>
                                    <select class="form-select" id="department_id" name="department_id" aria-label="{{ __('app.department') }}">
                                        <option value="">&nbsp;</option>
                                        @foreach ($departments ?? [] as $department)
                                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th>
                                    <select class="form-select" id="user_status" name="user_status" aria-label="{{ __('app.user_status') }}">
                                        <option value="">&nbsp;</option>
                                        @foreach ($user_status as $key => $val)
                                        <option value="{{ $key }}">{{ $val }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th class="table-actions">
                                    <a class="btn bg-danger-subtle text-danger" href="{{ route('inspection-assign-users.list', $locale) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                        <i class="ti ti-filter-off fs-4"></i>
                                    </a>
                                    <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                        <i class="ti ti-search fs-4"></i>
                                    </button>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $i => $user)
                            <tr>
                                <td><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $i + 1 }}</a></td>
                                <td><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->uid }}</a></td>
                                <td>{{ $user->nas }}</td>
                                <td>{{ $user->fname }}</td>
                                <td>{{ $user->lname }}</td>
                                <td><a href="{{ route('users.view', [$locale, $user->id]) }}">{{ $user->username }}</a></td>
                                <td>{{ optional($user->department)->name }}</td>
                                <td class="text-center">
                                    @if (in_array($user->status, \App\Models\User::STATUSES_ACTIVE))
                                    <i class="ti ti-circle-check fs-5 text-success"></i>
                                    @else
                                    <i class="ti ti-circle-x fs-5 text-danger"></i>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('inspection-assign-users.view', [$locale, 'id' => $user->id]) }}" class="text-primary">
                                        <i class="ti ti-chevrons-right fs-5"></i>
                                        {{ __('app.select') }}
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            @if (!count($users))
                            <tr>
                                <td colspan="9">
                                    {{ __('app.no_results_found') }}
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </section>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        <?php foreach ($parameters as $key => $val) { ?>
            $("#<?= $key ?>").val("<?= $val ?>").trigger("change");
            $("select#<?= $key ?>").change(function() {
                $("form#form-search").submit();
            });
        <?php } ?>
    });
</script>
@endsection

