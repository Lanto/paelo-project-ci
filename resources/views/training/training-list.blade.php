@php
$is_visible_training_list = App\Helper\TableView::is_visible_training('visible_trainings');
$col_training_visible = 0;
foreach ($is_visible_training_list as $var => $val)
{
    $str = '$' . $var . ' = ' . $val . ';';
    eval($str);
    if ($val)
    {
        $col_training_visible++;
    }
}
$is_visible_training_section_id = $is_visible_training_section_id ?? 0;
$is_visible_training_work_id = $is_visible_training_work_id ?? 0;
@endphp
<div class="card" id="{{ $training_name }}">
    <div class="card-body">
        <div class="d-md-flex align-items-center justify-content-between">
            <div class="mb-4 mb-md-0">
                <h4 class="card-title">
                    <iconify-icon icon="{{ $training_iconify_icon }}"></iconify-icon>
                    {{ __("menus.$training_name") }}
                </h4>
                @php $count_category_id = '$count_category_id_' . $category_id; eval('$count_category_id = ' . $count_category_id . ';')@endphp
                <div class="mb-3 card-subtitle inline-block">
                    <select class="" id="page_number-{{ $category_id }}" onchange="change_page_number_{{ $category_id }}(this.value)">
                        @foreach ($page_numbers as $key => $val)
                        <option value="{{ $key }}" {{ $key == $page_number ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>
                    {{ __('app.Total') }} <b>{{ $count_category_id }}</b> {{ __('app.items') }}
                    @if ($trainings instanceof \Illuminate\Pagination\LengthAwarePaginator && $trainings->lastPage() > 1)
                    <span class="ms-3">
                        {{ __('app.page') }} <b>{{ $trainings->currentPage() }}</b> {{ __('app.of') }} <b>{{ $trainings->lastPage() }}</b>
                    </span>
                    @endif
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                @if (!$is_training_administrator)
                    @if ($category_id == 2)
                    <a href="#" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-dialog-choose-procedure-type" id="choose-procedure-type">
                        <i class="ti ti-plus fs-4"></i>
                        {{ __("app.$training_button_create") }}
                    </a>
                    @else
                    <a href="{{ route('training.create', [$locale, $category_id]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                        <i class="ti ti-plus fs-4"></i>
                        {{ __("app.$training_button_create") }}
                    </a>
                    @endif
                @else
                <div class="mb-4 mb-md-0 text-end">
                    <h5 class="card-title">
                        @if ($parameters['company_id'])
                        {{ __('users.company') }} : {{ $company_list[$parameters['company_id']]->name ?? '' }}
                        @else
                        {{ __('users.company') }} : {{ __('users.global') }}
                        @endif
                    </h5>
                    <div class="mb-3 card-subtitle">
                        &nbsp;
                    </div>
                </div>
                @endif
            </div>
        </div>
        <form action="{{ route($group_company_id ? 'training.index.group.company' : ($is_archived ? 'training.index.full' : 'training.index'), array_merge([$locale], $is_archived ? [$is_archived] : [])) }}" name="form-search" method="GET" id="form-search-{{ $category_id }}">
            <input type="hidden" name="page_number" value="{{ $page_number }}"/>
            <div class="{{ $setting->table_div_class }}">
                <table class="{{ $setting->table_class }}">
                    <thead class="{{ $setting->table_thead_class }}">
                        <tr>
                            @if (!$is_training_administrator)
                            <th class="table-actions sticky-search-button">{{ __("app.actions") }}</th>
                            @endif
                            <th class="sortable-col">{{ __("app.platform") }}</th>
                            @if ($group_company_id || $is_training_administrator)
                            <th class="sortable-col">{{ __("app.company") }}</th>
                            @endif
                            @if ($is_visible_training_department_id)<th class="sortable-col">{{ __('app.department') }}</th>@endif
                            @if ($is_visible_training_subdepartment_id)<th class="sortable-col">{{ __('app.sub_department') }}</th>@endif
                            @if ($is_visible_training_section_id)<th class="sortable-col">{{ __('app.section') }}</th>@endif
                            @if ($is_visible_training_work_id)<th class="sortable-col">{{ __('menus.jobs') }}</th>@endif
                            @if ($is_visible_training_location_id)<th class="sortable-col">{{ __('app.location_division') }}</th>@endif
                            <th class="sortable-col">{{ __("app.prefix") }}</th>
                            <th class="sortable-col">{{ __("app.revision") }}</th>
                            <th class="sortable-col">{{ __("app.training_name") }}</th>
                            @if ($is_visible_equipement_id)
                            <th class="sortable-col">{{ __("app.equipment") }}</th>
                            @endif
                            <th class="sortable-col">{{ __("app.duration_theory_practice") }}</th>
                            <th class="sortable-col">{{ __("app.credits") }}</th>
                            <th class="sortable-col">{{ __("app.paid_training") }}</th>
                            <th class="sortable-col">{{ __("app.refresh") }}</th>
                        </tr>
                    </thead>
                    <thead class="thead-light">
                        <tr>
                            @if (!$is_training_administrator)
                            <th class="table-reference">
                                <a class="btn bg-danger-subtle text-danger" href="{{ route($group_company_id ? 'training.index.group.company' : 'training.index', $locale) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                    <i class="ti ti-filter-off fs-4"></i>
                                </a>
                                <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                    <i class="ti ti-search fs-4"></i>
                                </button>
                            </th>
                            @endif
                            <th>
                                <select class="form-select" id="platform_id-{{ $category_id }}" name="platform_id">
                                    <option value="">&nbsp;</option>
                                    @foreach ($platforms as $platform)
                                    <option value="{{ $platform->id }}">{{ $platform->type }}</option>
                                    @endforeach
                                </select>
                            </th>
                            @if ($group_company_id || $is_training_administrator)
                            <th>
                                <select class="form-select" id="company_id-{{ $category_id }}" name="company_id" aria-label="{{ __('app.company') }}">
                                    <option value="">[{{ __('users.global') }}]</option>
                                    @foreach ($company_list as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                    @endforeach
                                </select>
                            </th>
                            @endif
                            @if ($is_visible_training_department_id)
                            <th>
                                <select class="form-select" id="department_id-{{ $category_id }}" name="department_id" aria-label="{{ __('app.department') }}">
                                    <option value="">&nbsp;</option>
                                    @foreach ($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                    @endforeach
                                </select>
                            </th>
                            @endif
                            @if ($is_visible_training_subdepartment_id)
                            <th>
                                <select class="form-select" id="subdepartment_id-{{ $category_id }}" name="subdepartment_id" aria-label="{{ __('app.sub_department') }}">
                                    <option value="">&nbsp;</option>
                                    @foreach ($subdepartments as $subdepartment)
                                    <option value="{{ $subdepartment->id }}">{{ $subdepartment->name }}</option>
                                    @endforeach
                                </select>
                            </th>
                            @endif
                            @if ($is_visible_training_section_id)
                            <th>
                                <select class="form-select" id="section_id-{{ $category_id }}" name="section_id" aria-label="{{ __('app.section') }}">
                                    <option value="">&nbsp;</option>
                                    @foreach ($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                                    @endforeach
                                </select>
                            </th>
                            @endif
                            @if ($is_visible_training_work_id)
                            <th>
                                <select class="form-select" id="work_id-{{ $category_id }}" name="work_id" aria-label="{{ __('menus.jobs') }}">
                                    <option value="">&nbsp;</option>
                                    @foreach ($works as $work)
                                    <option value="{{ $work->id }}">{{ $work->name }}</option>
                                    @endforeach
                                </select>
                            </th>
                            @endif
                            @if ($is_visible_training_location_id)
                            <th>
                                <select class="form-select" id="location_id-{{ $category_id }}" name="location_id" aria-label="{{ __('app.location_division') }}">
                                    <option value="">&nbsp;</option>
                                    @foreach ($locations as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                                    @endforeach
                                </select>
                            </th>
                            @endif
                            <th>
                                <input type="text" class="form-control" id="prefix-{{ $category_id }}" name="prefix" />
                            </th>
                            <th>
                                <input type="text" class="form-control" id="rev-{{ $category_id }}" name="rev" />
                            </th>
                            <th>
                                <input type="text" class="form-control" id="name-{{ $category_id }}" name="name" />
                            </th>
                            @if ($is_visible_equipement_id)
                            <th>
                                
                            </th>
                            @endif
                            <th>
                                
                            </th>
                            <th>
                                <select class="form-select" id="cost-{{ $category_id }}" name="cost" aria-label="{{ __('app.cretit') }}" style="min-width: max-content;">
                                    <option value="">&nbsp;</option>
                                    @foreach ($costs as $key => $val)
                                    <option value="{{ $key }}">{{ $val }}</option>
                                    @endforeach
                                </select>
                            </th>
                            <th>
                                <select class="form-select" id="paid-{{ $category_id }}" name="paid" aria-label="{{ __('app.paid') }}">
                                    <option value="">&nbsp;</option>
                                    @foreach ($yes_or_no_lists as $yes_or_no)
                                    <option value="{{ $yes_or_no->id }}">{{ __("app.$yes_or_no->name") }}</option>
                                    @endforeach
                                </select>
                            </th>
                            <th>
                                <select class="form-select" id="refresh-{{ $category_id }}" name="refresh" aria-label="{{ __('app.refresh') }}">
                                    <option value="">&nbsp;</option>
                                    @foreach ($refreshs as $key => $val)
                                    <option value="{{ $key }}">{{ $val }}</option>
                                    @endforeach
                                </select>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="{{ $setting->table_tbody_class }}">
                        @foreach ($trainings as $training)
                        @php
                        $action = route('training.destroy', [$locale]);
                        $id = $training->id;
                        $name = $training->name;
                        $message_question = __('message.confirmation_delete_item');
                        $message_warning = __('message.confirmation_delete_item_training');
                        $class_training = $training->active == 0 ? $class_disable_training : ($training->is_immutable ? $class_immutable_training : ($training->paid ? $class_paid_training : ''));
                        $count_task = 0;
                        foreach ($training->modules as $module) $count_task += count($module->tasks);
                        @endphp
                        <tr class="{{ $class_training }}" id="training-row-{{ $training->id }}" @if (isset($training->log_inactive)) data-bs-toggle-tooltip="{{ __('app.disabled_by') }} {{ $training->log_inactive }}" @endif>
                            @if (!$is_training_administrator)
                            <td class="table-actions sticky-search-button">
                                @if (!$group_company_id)
                                    @if (!$training->company->is_admin_paid_training || ($training->company->is_admin_paid_training && $training->company->id == $company->id))
                                        @if (!$training->is_archived)
                                            @if (count($training->training_logs))
                                                @if (!$training->is_immutable || $user->username == 'strainer1')
                                                <a href="javascript:void(0)" class="text-info edit training-log" data-id="{{ $training->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-log" data-bs-toggle-tooltip="{{ __('title.history') }}">
                                                    <i class="ti ti-info-circle fs-5"></i>
                                                </a>
                                                @endif
                                            @endif
                                            @if ($count_task)
                                            <a href="{{ route('training.preview', [$locale, $training]) }}" class="text-success edit" data-bs-toggle-tooltip="{{ __('title.preview') }}">
                                                <i class="ti ti-player-track-next fs-5"></i>
                                            </a>
                                            @endif
                                            @if ($training->active == 0)
                                                @if (!$training->is_immutable || $user->username == 'strainer1')
                                                <a href="{{ route('training.enable.get', [$locale, $training]) }}" class="text-warning edit" data-bs-toggle-tooltip="{{ __('title.enable') }}">
                                                    <i class="ti ti-player-play fs-5"></i>
                                                </a>
                                                @endif
                                            @endif
                                            @if (!$training->is_immutable || $user->username == 'strainer1')
                                            <a href="#" class="text-primary view" data-id="{{ $training->id }}" data-name="{{ $training->name }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-confirmation-disable" onclick="open_dialig_disable(this)" data-bs-toggle-tooltip="{{ __('title.view') }}">
                                                <i class="ti ti-eye fs-5"></i>
                                            </a>
                                            <a href="{{ route('training.edit', [$locale, $training]) }}" class="text-primary edit" data-bs-toggle-tooltip="{{ __('title.edit') }}">
                                                <i class="ti ti-edit fs-5"></i>
                                            </a>
                                            @if(Auth::user()->role_user->role_id != 5)                                 
                                                <a href="javascript:void(0)" class="text-danger delete btn-delete-training"
                                                    data-training-id="{{ $id }}"
                                                    data-training-name="{{ $training->prefix }} - {{ $training->name }}"
                                                    data-action="{{ $action }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modal-delete-training"
                                                    data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                                    <i class="ti ti-trash fs-5"></i>
                                                </a>
                                            @endif
                                            @php $url_archive = route('training.archive', [$locale]); @endphp
                                            <a href="#" class="text-dark view" data-id="{{ $training->id }}" data-name="{{ $training->name }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-confirmation-archive" onclick="open_dialig_archive(this, '{{ $url_archive }}')" data-bs-toggle-tooltip="{{ __('title.archive') }}">
                                                <i class="ti ti-file-zip fs-5"></i>
                                            </a>
                                            @endif
                                        @else
                                            @if ($user->username == 'strainer1')
                                            @php $url_unarchive = route('training.unarchive', [$locale]); @endphp
                                            <a href="#" class="text-primary view" data-id="{{ $training->id }}" data-name="{{ $training->name }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-confirmation-unarchive" onclick="open_dialig_unarchive(this, '{{ $url_unarchive }}')" data-bs-toggle-tooltip="{{ __('title.unarchive') }}">
                                                <i class="ti ti-file-zip fs-5"></i>
                                            </a>
                                            @endif
                                        @endif
                                    @else
                                    
                                    @endif
                                @else
                                    <a href="#" class="text-warning view" title="{{ __('app.duplicate') }}" data-source-company="{{ $training->company->name }}" data-id="{{ $training->id }}" data-name="{{ $training->name }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-training-duplicate" onclick="open_dialig_duplicate(this)" data-bs-toggle-tooltip="{{ __('title.duplicate') }}">
                                        <i class="ti ti-copy fs-5"></i>
                                    </a>
                                @endif
                            </td>
                            @endif
                            <td>{{ $training->platform->type }}</td>
                            @if ($group_company_id || $is_training_administrator)
                            <td>{{ $training->company->name }}</td>
                            @endif
                            @if ($is_visible_training_department_id)
                            <td>{{ $training->department->name }}</td>
                            @endif
                            @if ($is_visible_training_subdepartment_id)
                            <td>{{ $training->subdepartment->name }}</td>
                            @endif
                            @if ($is_visible_training_section_id)
                            <td>{{ $training->section->name }}</td>
                            @endif
                            @if ($is_visible_training_work_id)
                            <td>{{ $training->work->name }}</td>
                            @endif
                            @if ($is_visible_training_location_id)
                            <td>{{ $training->location->name }}</td>
                            @endif
                            <td>{{ $training->prefix }}</td>
                            <td>{{ $training->rev }}</td>
                            <td class="text-wrap" style="min-width: 200px; max-width: 350px; word-break: break-word;">{{ $training->name }}</td>
                            @if ($is_visible_equipement_id)
                            <td>{{ $training->equipement->name }}</td>
                            @endif
                            <td>{{ $training->duration_th }} / {{ $training->duration_pr }}</td>
                            <td class="text-center">{{ $training->cost }}</td>
                            <td class="text-center">
                                @if ($training->paid)
                                <i class="ti ti-square-check fs-5 text-success"></i>
                                @else
                                <i class="ti ti-square-x fs-5 text-danger"></i>
                                @endif
                            </td>
                            <td class="text-center">{{ $training->refresh }}</td>
                        </tr>
                        @endforeach
                        @if (!count($trainings))
                        <tr>
                            <td colspan="12">
                                {{ __('app.no_results_found') }}
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            @if ($trainings instanceof \Illuminate\Pagination\LengthAwarePaginator && $trainings->lastPage() > 1)
            <div class="d-flex justify-content-center mt-3">
                {{ $trainings->appends(request()->except('page_cat_' . $category_id))->links() }}
            </div>
            @endif
        </form>
    </div>
</div>

<!-- Modal dialog training log  -->
<div id="modal-dialog-training-log" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-training-log-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary text-white">
                <h4 class="modal-title text-white">
                    {{ __('message.update_history') }} : <span id="training-log-name"></span>
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-body-content-training-log">
                {{ __('message.loading_please_wait') }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x fs-4"></i>
                    {{ __('app.close') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        $("a.training-log").click(function() {
            var id = $(this).data("id");
            $.ajax({
                url: '{{ route("training.log-list", [$locale]) }}',
                type: 'GET',
                data: {
                    training_id: id
                },
                dataType: 'html',
                success: function(response) {
                    $("#modal-body-content-training-log").html(response);
                }
            });
        });

        <?php foreach ($parameters as $key => $val) { ?>
            $("#<?= $key ?>-{{ $category_id }}").val("<?= $val ?>").trigger("change");
            $("select#<?= $key ?>-{{ $category_id }}").change(function() {
                $("form#form-search-{{ $category_id }}").submit();
            });
        <?php } ?>
    });

    function change_page_number_{{ $category_id }}(page_number)
    {
        let form = $("#form-search-{{ $category_id }}");
        $("input[name='page_number']").val(page_number);
        form.submit();
    }
</script>