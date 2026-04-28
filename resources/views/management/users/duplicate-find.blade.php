@extends('layouts.app-bo')
@section('title', __('users.duplicate') . ' : ' . $selected_user->uid)
@section('content')

<div class="main-content container-fluid">
    <div class="row">
        <div class="col-md-6">
            <div class="card" style="height: 200px;">
                <div class="card-body">
                    <form method="GET" action="{{ route('users.duplicate-find', [$locale, $selected_user->id]) }}">
                        <h4 class="mb-4 card-title">
                            <div class="row">
                                <div class="col-md-6 text-start">
                                    {{ __('users.find_by') }}
                                </div>
                                <div class="col-md-6 text-end">
                                    <button class="btn btn-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                        <i class="ti ti-search fs-4"></i>
                                        {{ __('app.search') }}
                                    </button>
                                </div>
                            </div>
                        </h4>
                        <div class="row">
                            <div class="col-md-3">

                            </div>
                            <div class="col-md-9">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="fname" id="fname" value="1" checked disabled>
                                    <label class="form-check-label" for="fname">{{ __('users.fname') }}</label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="lname" id="lname" value="1" checked disabled>
                                    <label class="form-check-label" for="lname">{{ __('users.lname') }}</label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="dateofbirth" id="dateofbirth" value="1" {{ $dateofbirth ? 'checked' : '' }}>
                                    <label class="form-check-label" for="dateofbirth">{{ __('users.dateofbirth') }}</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card" style="height: 200px;">
                <div class="card-body">
                    <h4 class="mb-4 card-title">
                        <div class="row">
                            <div class="col-md-6 text-start">
                                {{ __('users.selected_user') }}
                            </div>
                            <div class="col-md-6 text-end">
                                <a href="{{ route('users.index', [$locale, 0]) }}" class="btn btn-info">
                                    <i class="ti ti-arrow-back-up fs-4"></i>
                                    {{ __("app.back") }}
                                </a>
                            </div>
                        </div>
                    </h4>
                    <div class="row mb-3">
                        <div class="col-md-5 text-end"><b>{{ __('users.fname') }}</b></div>
                        <div class="col-md-1 text-center"><b> : </b></div>
                        <div class="col-md-6 text-start">{{ $selected_user->fname }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-5 text-end"><b>{{ __('users.lname') }}</b></div>
                        <div class="col-md-1 text-center"><b> : </b></div>
                        <div class="col-md-6 text-start">{{ $selected_user->lname }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-5 text-end"><b>{{ __('users.uid') }}</b></div>
                        <div class="col-md-1 text-center"><b> : </b></div>
                        <div class="col-md-6 text-start">{{ $selected_user->uid }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card" id="training-demand">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-md-0">
                        <h4>{{ __("menus.users") }}</h4>
                        @if ($duplicate_users->total() <= $duplicate_users->perPage())
                        <p>{{ __('pagination.Showing') }} {{ $duplicate_users->total() }} {{ __('pagination.results') }}</p>
                        @else
                        {{ $duplicate_users->appends(request()->query())->links() }}
                        @endif
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('users.duplicate-find.export', [$locale, $selected_user->id, 'dateofbirth' => $dateofbirth]) }}" 
                            class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-file-export fs-4"></i>
                            {{ __('app.export') }}
                        </a>
                    </div>
                </div>
                <br/>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}" id="table-users">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="sticky-search-button text-center">{{ __('users.actions') }}</th>
                                <th class="sticky-search-button">{{ __('users.id_matricule_num') }}</th>
                                <th class="sticky-search-button">{{ __('users.first_name') }}</th>
                                <th class="sticky-search-button">{{ __('users.last_name') }}</th>
                                <th>{{ __('users.username') }}</th>
                                <th>{{ __('users.date_of_birth') }}</th>
                                <th>{{ __('users.place_of_birth') }}</th>
                                <th>{{ __('users.person_id') }}</th>
                                <th>{{ __('users.role') }}</th>
                                <th>{{ __('users.corporate_e_mail') }}</th>
                                <th>{{ __('users.personal_e_mail') }}</th>
                                <th>{{ __('users.lang') }}</th>
                                <th>{{ __('users.sex') }}</th>
                                <th>{{ __('users.start_date') }}</th>
                                <th>{{ __('users.stop_date') }}</th>
                                <th>{{ __('users.visible_minority') }}</th>
                                <th>{{ __('users.status') }}</th>
                                <th>{{ __('users.last_login') }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($duplicate_users as $duplicate_user)
                            <tr>
                                <td class="sticky-search-button text-center">
                                    <a href="{{ route('users.duplicate-handle', [$locale, $selected_user->id, $duplicate_user->id]) }}" class="icon text-info" title="{{ __('users.duplicate') }}">
                                        <i class="ti ti-copy fs-4"></i>
                                    </a>
                                </td>
                                <td class="sticky-search-button">{{ $duplicate_user->uid }}</td>
                                <td class="sticky-search-button">{{ $duplicate_user->fname }}</td>
                                <td class="sticky-search-button">{{ $duplicate_user->lname }}</td>
                                <td>{{ $duplicate_user->username }}</td>
                                <td>{{ $duplicate_user->dateofbirth }}</td>
                                <td>{{ optional($duplicate_user->place_of_birth)->name }}</td>
                                <td>{{ $duplicate_user->person_id }}</td>
                                <td>{{ __('users.'.optional(optional($duplicate_user->role_user)->role)->name )}}</td>
                                <td>{{ $duplicate_user->email }}</td>
                                <td>{{ $duplicate_user->email2 }}</td>
                                <td>
                                    @foreach ($langs as $ln)
                                        @if ($ln->code == $duplicate_user->lang || $ln->id == $duplicate_user->lang)
                                        {{ $ln->name }}
                                        @endif
                                    @endforeach
                                </td>
                                <td>{{ $sexes[$duplicate_user->sex] ?? '' }}</td>
                                <td>{{ $duplicate_user->datestart }}</td>
                                <td>{{ $duplicate_user->datestop }}</td>
                                <td class="text-center"><span class="badge {{ $duplicate_user->minority == 1 ? 'bg-success' : 'bg-danger' }}">{{ $duplicate_user->minority == 1 ? __('app.Yes') : __('app.No') }}</span></td>
                                <td class="text-center"><span class="badge {{ $user->status == 1 || $user->status == 3 ? 'bg-success' : ($user->status == -10 ? 'bg-danger' : 'bg-warning') }}">{{ $user->status == 1 || $user->status == 3 ? 'Actif' : ($user->status == -10 ? 'Bloqué' : 'Inactif') }}</span></td>
                                <td>{{ $duplicate_user->last_login_at }}</td>
                            @endforeach
                            @if (!count($duplicate_users))
                            <tr>
                                <th>{{ __('pagination.No results found') }}</th>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        set_sticky_cols(document.querySelector("table#table-users"), [1, 2, 3, 4]);
    });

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