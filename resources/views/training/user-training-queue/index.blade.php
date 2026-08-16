@extends('layouts.app-bo')
@section('title', __("app.pending_queued_trainings"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __("app.pending_queued_trainings") }}
                        </h4>
                        <div class="mb-3 card-subtitle">
                            {{ __("app.pending_queued_trainings_note") }}
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <button type="button" id="btn-cancel-selected" data-bs-toggle="modal" data-bs-target="#modal-dialog-cancel-selected" class="btn btn-warning d-flex align-items-center gap-1 fs-3 py-2 px-9 d-none">
                            <i class="ti ti-trash fs-4"></i>
                            {{ __("app.cancel_selected") }}
                        </button>
                        <button type="button" id="btn-cancel-all" data-bs-toggle="modal" data-bs-target="#modal-dialog-cancel-all" class="btn btn-danger d-flex align-items-center gap-1 fs-3 py-2 px-9" @if(!$queue_items->count()) disabled @endif>
                            <i class="ti ti-trash fs-4"></i>
                            {{ __("app.cancel_all") }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('user-training-queue.index', [$locale]) }}" method="GET" id="form-search">
                    <input type="hidden" name="sort_by" id="sort_by" value="{{ $sort_by }}">
                    <input type="hidden" name="sort_dir" id="sort_dir" value="{{ $sort_dir }}">
                    <input type="hidden" name="per_page" id="per_page" value="{{ request('per_page') }}">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="{{ __('app.search') }}" />
                                <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}">
                                    <i class="ti ti-search fs-4"></i>
                                </button>
                                <a class="btn bg-danger-subtle text-danger" href="{{ route('user-training-queue.index', [$locale]) }}" title="{{ __('app.reset_filter') }}">
                                    <i class="ti ti-filter-off fs-4"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="ms-2 me-2">
                        @if ($queue_items->total() <= $queue_items->perPage())
                            <p>{{ __('pagination.Showing') }} {{ $queue_items->total() }} {{ __('pagination.results') }}</p>
                        @else
                            {{ $queue_items->appends(request()->query())->links() }}
                        @endif
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}" id="queue-list">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th style="width:1%;padding:4px;">
                                        <input type="checkbox" id="select-all" class="form-check-input" title="{{ __('app.select_all') }}">
                                    </th>
                                    <th class="sortable" data-sort="uid" style="cursor:pointer;">
                                        {{ __('users.id_matricule_num') }}
                                        @if($sort_by == 'uid')
                                            <i class="ti ti-arrow-{{ $sort_dir == 'asc' ? 'up' : 'down' }} fs-5"></i>
                                        @endif
                                    </th>
                                    <th class="sortable" data-sort="lname" style="cursor:pointer;">
                                        {{ __('users.last_name') }}
                                        @if($sort_by == 'lname')
                                            <i class="ti ti-arrow-{{ $sort_dir == 'asc' ? 'up' : 'down' }} fs-5"></i>
                                        @endif
                                    </th>
                                    <th class="sortable" data-sort="fname" style="cursor:pointer;">
                                        {{ __('users.first_name') }}
                                        @if($sort_by == 'fname')
                                            <i class="ti ti-arrow-{{ $sort_dir == 'asc' ? 'up' : 'down' }} fs-5"></i>
                                        @endif
                                    </th>
                                    <th class="sortable" data-sort="prefix" style="cursor:pointer;">
                                        {{ __('app.prefix') }}
                                        @if($sort_by == 'prefix')
                                            <i class="ti ti-arrow-{{ $sort_dir == 'asc' ? 'up' : 'down' }} fs-5"></i>
                                        @endif
                                    </th>
                                    <th class="sortable" data-sort="training_name" style="cursor:pointer;">
                                        {{ __('app.training') }}
                                        @if($sort_by == 'training_name')
                                            <i class="ti ti-arrow-{{ $sort_dir == 'asc' ? 'up' : 'down' }} fs-5"></i>
                                        @endif
                                    </th>
                                    <th class="sortable" data-sort="date_start" style="cursor:pointer;">
                                        {{ __('app.assigned_date') }}
                                        @if($sort_by == 'date_start')
                                            <i class="ti ti-arrow-{{ $sort_dir == 'asc' ? 'up' : 'down' }} fs-5"></i>
                                        @endif
                                    </th>
                                    <th class="sortable" data-sort="date_due" style="cursor:pointer;">
                                        {{ __('app.due_date') }}
                                        @if($sort_by == 'date_due')
                                            <i class="ti ti-arrow-{{ $sort_dir == 'asc' ? 'up' : 'down' }} fs-5"></i>
                                        @endif
                                    </th>
                                    <th class="table-actions text-center">{{ __("app.actions") }}</th>
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                <tr>
                                    <th></th>
                                    <th>
                                        <input type="text" class="form-control form-control-sm" id="uid" name="uid" />
                                    </th>
                                    <th>
                                        <input type="text" class="form-control form-control-sm" id="lname" name="lname"  }}" />
                                    </th>
                                    <th>
                                        <input type="text" class="form-control form-control-sm" id="fname" name="fname"  }}" />
                                    </th>
                                    <th>
                                        <input type="text" class="form-control form-control-sm" id="prefix" name="prefix" />
                                    </th>
                                    <th>
                                        <input type="text" class="form-control form-control-sm" id="training_name" name="training_name" />
                                    </th>
                                    <th></th>
                                    <th></th>
                                    <th class="table-actions text-center">
                                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}">
                                            <i class="ti ti-search fs-4"></i>
                                        </button>
                                        <button class="btn bg-primary-subtle text-primary" type="submit" name="per_page" value="all" title="{{ __('groups.show_all') }}">
                                            {{ __('groups.show_all') }}
                                        </button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @forelse ($queue_items as $item)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="form-check-input row-checkbox" value="{{ $item->id }}">
                                    </td>
                                    <td>{{ $item->matricule }}</td>
                                    <td>{{ $item->lname }}</td>
                                    <td>{{ $item->fname }}</td>
                                    <td>{{ $item->training_prefix }}</td>
                                    <td>{{ $item->training_name }}</td>
                                    <td>{{ $item->date_start ? \Carbon\Carbon::parse($item->date_start)->format('Y-m-d') : '' }}</td>
                                    <td>{{ $item->date_due ? \Carbon\Carbon::parse($item->date_due)->format('Y-m-d') : '' }}</td>
                                    <td class="text-center text-nowrap">
                                        <button type="button"
                                            class="btn btn-sm btn-danger cancel-one"
                                            data-id="{{ $item->id }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modal-dialog-cancel-selected">
                                            {{ __('app.cancel') }}
                                        </button>
                                        <button type="button"
                                            class="btn btn-sm btn-primary modify-dates"
                                            data-id="{{ $item->id }}"
                                            data-date-start="{{ $item->date_start ? \Carbon\Carbon::parse($item->date_start)->format('Y-m-d') : '' }}"
                                            data-date-due="{{ $item->date_due ? \Carbon\Carbon::parse($item->date_due)->format('Y-m-d') : '' }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modal-dialog-modify-dates">
                                            {{ __('app.modify_dates') }}
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9">
                                        {{ __('app.no_pending_queued_trainings') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

{{-- Modal annuler sélection / un élément --}}
<form action="{{ route('user-training-queue.cancel', [$locale]) }}" method="POST" id="form-cancel-selected">
    @csrf
    <input type="hidden" name="queue_ids" id="cancel_queue_ids" value="" />
    <div id="modal-dialog-cancel-selected" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-danger text-white">
                    <h4 class="modal-title text-white">{{ __('app.cancel') }}</h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5>{{ __('message.confirmation_cancel_queued_training') }}</h5>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.close') }}
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-check fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Modal tout annuler --}}
<form action="{{ route('user-training-queue.cancel-all', [$locale]) }}" method="POST">
    @csrf
    <div id="modal-dialog-cancel-all" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-danger text-white">
                    <h4 class="modal-title text-white">{{ __('app.cancel_all') }}</h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5>{{ __('message.confirmation_cancel_all_queued_trainings') }}</h5>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.close') }}
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-check fs-4"></i>
                        {{ __('app.cancel_all') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Modal modifier les dates --}}
<form action="{{ route('user-training-queue.update-dates', [$locale]) }}" method="POST" id="form-modify-dates">
    @csrf
    <input type="hidden" name="queue_id" id="modify_queue_id" value="" />
    <div id="modal-dialog-modify-dates" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-primary text-white">
                    <h4 class="modal-title text-white">{{ __('app.modify_dates') }}</h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="date_start" name="date_start" required />
                                <label for="date_start">{{ __('app.assigned_date') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="date_due" name="date_due" />
                                <label for="date_due">{{ __('app.due_date') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-device-floppy fs-4"></i>
                        {{ __('app.submit') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
    $(function() {
        <?php foreach ($parameters as $key => $val) { ?>
            <?php if (!in_array($key, ['locale', 'sort_by', 'sort_dir', 'page', 'per_page'])) { ?>
                $("#<?= $key ?>").val(<?= json_encode($val) ?>);
            <?php } ?>
        <?php } ?>

        function toggleBulkCancel() {
            var checked = $('input.row-checkbox:checked').length;
            if (checked > 0) {
                $('#btn-cancel-selected').removeClass('d-none');
            } else {
                $('#btn-cancel-selected').addClass('d-none');
            }
        }

        $('#select-all').on('change', function() {
            $('input.row-checkbox').prop('checked', $(this).is(':checked'));
            toggleBulkCancel();
        });

        $(document).on('change', 'input.row-checkbox', function() {
            toggleBulkCancel();
        });

        $('#btn-cancel-selected').on('click', function() {
            var values = $('input.row-checkbox:checked').map(function() {
                return this.value;
            }).get().join(',');
            $('#cancel_queue_ids').val(values);
        });

        $('.cancel-one').on('click', function() {
            $('#cancel_queue_ids').val($(this).data('id'));
        });

        $('.modify-dates').on('click', function() {
            $('#modify_queue_id').val($(this).data('id'));
            $('#date_start').val($(this).data('date-start') || '');
            $('#date_due').val($(this).data('date-due') || '');
        });

        $('th.sortable').on('click', function() {
            var column = $(this).data('sort');
            var currentSort = $('#sort_by').val();
            var currentDir = $('#sort_dir').val();
            if (column === currentSort) {
                $('#sort_dir').val(currentDir === 'asc' ? 'desc' : 'asc');
            } else {
                $('#sort_by').val(column);
                $('#sort_dir').val('asc');
            }
            $('form#form-search').submit();
        });
    });
</script>
@endsection
