@once
<style>
/* Compactage du tableau du dossier de formation (assign-users/view) */
.compact-training-table { font-size: 0.8125rem; width: 100%; }
.compact-training-table thead th {
    padding: 4px 6px;
    white-space: normal;      /* en-têtes longs sur plusieurs lignes au lieu d'élargir la colonne */
    vertical-align: middle;
    line-height: 1.1;
    font-size: 0.75rem;
}
.compact-training-table tbody td { padding: 3px 6px; vertical-align: middle; }
.compact-training-table td.ct-nowrap,
.compact-training-table th.ct-nowrap { white-space: nowrap; }
.compact-training-table td.table-actions { white-space: nowrap; padding: 2px 4px; }
.compact-training-table td.table-actions a { margin: 0 1px; }
.compact-training-table td.table-actions .fs-5 { font-size: 0.95rem !important; }
.compact-training-table td.ct-name {
    /* nom de formation : retour à la ligne au lieu de couper avec « … » */
    min-width: 200px;
    max-width: 350px;
    white-space: normal;
    word-break: break-word;
}
.compact-training-table .thead-search-row th { padding: 2px 4px; }
.compact-training-table .thead-search-row .form-control-sm {
    min-width: 70px;
    padding: 1px 6px;
    font-size: 0.75rem;
}
</style>
@endonce
@php
$is_visible_training_list = App\Helper\TableView::is_visible_training('visible_folder');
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
$is_visible_training_department_id = $is_visible_training_department_id ?? 0;
$is_visible_training_subdepartment_id = $is_visible_training_subdepartment_id ?? 0;
$is_visible_training_section_id = $is_visible_training_section_id ?? 0;
$is_visible_training_work_id = $is_visible_training_work_id ?? 0;
$is_visible_training_location_id = $is_visible_training_location_id ?? 0;
$is_visible_equipement_id = $is_visible_equipement_id ?? 0;
@endphp
<div class="card" id="{{ $training_name }}">
    <div class="card-body">
        <form action="{{ route('user-training.bulk-action', [$locale]) }}" method="POST" id="form-user-training-{{ $category_id }}">
            @csrf
            <input type="hidden" name="bulk_action_type" id="bulk_action_type_{{ $category_id }}" value=""/>
            <div class="d-md-flex align-items-center justify-content-between">
                <div class="mb-4 mb-md-0">
                    <h4 class="card-title">
                        <iconify-icon icon="{{ $training_iconify_icon }}"></iconify-icon>
                        {{ __("menus.$training_name") }}
                    </h4>
                    <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($user_trainings) }}</b> {{ __('app.items') }}</div>
                </div>
                <div class="d-flex align-items-center justify-content-between gap-6">
                    @if ($is_assign)
                    @if(optional(auth()->user()->role_user)->role_id != 6)                
                        <button type="button" id="bulk-action-delete-{{ $category_id }}" data-type="delete" data-category-id="{{ $category_id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-bulk-action-delete" class="bulk-action-delete btn btn-danger d-flex align-items-center gap-1 fs-3 py-2 px-9 d-none">
                            <i class="ti ti-trash fs-4"></i>
                            {{ __("app.delete") }}
                        </button>
                        <button type="button" id="bulk-action-reassign-{{ $category_id }}" data-type="reassign" data-category-id="{{ $category_id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-bulk-action-reassign" class="bulk-action-reassign btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9 d-none">
                            <i class="ti ti-refresh fs-4"></i>
                            {{ __("app.reassign") }}
                        </button>
                    @endif
                    <a href="{{ route('user-training.create', [$locale, $user->id, $category_id]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                        <i class="ti ti-plus fs-4"></i>
                        {{ __("app.add_new") }}
                    </a>
                    @endif
                </div>
            </div>
            <div class="{{ $setting->table_div_class }}">
                <table class="{{ $setting->table_class }} compact-training-table">
                    <thead class="{{ $setting->table_thead_class }}">
                        <tr>
                            @if ($is_assign)
                            <th style="width:1%;padding:4px;">
                                <input type="checkbox" id="select-all-{{ $category_id }}" class="form-check-input" data-bs-toggle-tooltip="{{ __('app.select_all') }}">
                            </th>
                            @endif
                            <th class="table-actions text-center ct-nowrap" style="width:1%;padding:4px 8px;">{{ __("app.actions") }}</th>
                            <th class="ct-nowrap">{{ __("app.attestation") }}</th>
                            <th class="ct-nowrap">{{ __("app.certification") }}</th>
                            <th class="text-center ct-nowrap">{{ __("app.score") }}</th>
                            <th class="ct-nowrap sort-prefix-th" style="cursor:pointer;" title="{{ __('app.prefix') }}">{{ __("app.prefix") }} <span class="sort-prefix-icon text-muted">&#8645;</span></th>
                            <th class="ct-nowrap">{{ __("app.revision") }}</th>
                            <th class="sortable-col ct-name">{{ __("app.name") }}</th>
                            <th class="text-center ct-nowrap">{{ __("app.time_taken") }}</th>
                            <th class="sortable-col ct-nowrap">{{ __("app.expiry_date") }}</th>
                            {{-- Colonnes conditionnelles (préférences + filtres) placées APRÈS la date d'expiration --}}
                            @if ($is_visible_training_department_id)
                            <th>{{ __("app.department") }}</th>
                            @endif
                            @if ($is_visible_training_subdepartment_id)
                            <th>{{ __("app.sub_department") }}</th>
                            @endif
                            @if ($is_visible_training_section_id)
                            <th>{{ __("app.section") }}</th>
                            @endif
                            @if ($is_visible_training_work_id)
                            <th>{{ __("menus.jobs") }}</th>
                            @endif
                            @if ($is_visible_training_location_id)
                            <th>{{ __("app.location_division") }}</th>
                            @endif
                            @if ($is_visible_equipement_id)
                            <th>{{ __("app.equipement") }}</th>
                            @endif
                            @if ($category_id == 1)
                            <th class="text-center">{{ __("app.completed") }}</th>
                            <th class="text-center">{{ __("app.modules") }}</th>
                            @endif
                            @if ($category_id == 2)
                            <th class="text-center">{{ __("app.checked") }}</th>
                            <th class="text-center">{{ __("app.tasks") }}</th>
                            @endif
                            @if (in_array($category_id, array(3, 4)))
                            <th class="text-center">{{ __("app.a") }}</th>
                            <th class="text-center">{{ __("app.i") }}</th>
                            <th class="text-center">{{ __("app.s") }}</th>
                            <th class="text-center">{{ __("app.tasks") }}</th>
                            @endif
                        </tr>
                        <tr class="thead-search-row">
                            @if ($is_assign)
                            <th></th>
                            @endif
                            <th></th>{{-- Actions --}}
                            <th></th>{{-- Attestation --}}
                            <th></th>{{-- Certification --}}
                            <th></th>{{-- Score --}}
                            <th><input type="text" class="form-control form-control-sm table-column-search" placeholder="&#128269;"></th>{{-- Préfixe --}}
                            <th><input type="text" class="form-control form-control-sm table-column-search" placeholder="&#128269;"></th>{{-- Révision --}}
                            <th><input type="text" class="form-control form-control-sm table-column-search" placeholder="&#128269;"></th>{{-- Nom --}}
                            <th></th>{{-- Temps pris --}}
                            <th><input type="text" class="form-control form-control-sm table-column-search" placeholder="&#128269;"></th>{{-- Date d'expiration --}}
                            {{-- Colonnes conditionnelles (préférences + filtres) --}}
                            @if ($is_visible_training_department_id)
                            <th><input type="text" class="form-control form-control-sm table-column-search" placeholder="&#128269;"></th>
                            @endif
                            @if ($is_visible_training_subdepartment_id)
                            <th><input type="text" class="form-control form-control-sm table-column-search" placeholder="&#128269;"></th>
                            @endif
                            @if ($is_visible_training_section_id)
                            <th><input type="text" class="form-control form-control-sm table-column-search" placeholder="&#128269;"></th>
                            @endif
                            @if ($is_visible_training_work_id)
                            <th><input type="text" class="form-control form-control-sm table-column-search" placeholder="&#128269;"></th>
                            @endif
                            @if ($is_visible_training_location_id)
                            <th><input type="text" class="form-control form-control-sm table-column-search" placeholder="&#128269;"></th>
                            @endif
                            @if ($is_visible_equipement_id)
                            <th><input type="text" class="form-control form-control-sm table-column-search" placeholder="&#128269;"></th>
                            @endif
                            @if ($category_id == 1)
                            <th></th>
                            <th></th>
                            @endif
                            @if ($category_id == 2)
                            <th></th>
                            <th></th>
                            @endif
                            @if (in_array($category_id, array(3, 4)))
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="{{ $setting->table_tbody_class }}">
                        @foreach ($user_trainings as $user_training)
                        @php
                        $action = route('user-training.destroy', [$locale]);
                        $id = $user_training->id;
                        $name = $user_training->training->name;
                        $message_question = __('message.confirmation_delete_item');
                        $message_warning = '';

                        // Définir la couleur de fond en fonction du statut
                        $tr_color = '';
                        $class_training = '';
                        if ($user_training->attestation >= 1 || $user_training->certification >= 1) 
                        {
                            $tr_color = '--bs-table-bg:rgb(14, 199, 29); color: var(--bs-table-color, #f8f9fa); '; // Vert très doux pour complété
                            if ($user_training->refresh_date && strtotime($user_training->refresh_date) < strtotime('today')) 
                            {
                                $tr_color='--bs-table-bg:rgb(255, 198, 12);  color: var(--bs-table-color, #f8f9fa); ' ; // Jaune très doux pour expiré
                            }
                        }
                        else
                        {
                            $tr_color='--bs-table-bg:rgb(241, 70, 96);  color: var(--bs-table-color, #f8f9fa); ' ; // Rouge très doux pour non complété
                            }
                            $style_color='style="' .$tr_color.'"';

                            $count_modules=count($user_training->training->modules);
                            $count_tasks = 0;
                            foreach ($user_training->training->modules as $module) $count_tasks += count($module->tasks);
                            $count_completed_module = 0;
                            foreach ($user_training->user_training_modules as $user_training_module) if ($user_training_module->score >= 80) $count_completed_module += 1;
                            $count_completed_task = 0;
                            foreach ($user_training->track_records as $track_record)
                            {
                                if ($user_training->training->category_id == 2)
                                {
                                    if ($track_record->trainee)
                                    {
                                        $count_completed_task++;
                                    }
                                }
                                else
                                {
                                    if ($track_record->answer_points != -1)
                                    {
                                        $count_completed_task++;
                                    }
                                }
                            }
                            @endphp
                            <tr {!! $style_color !!}>
                                @if ($is_assign)
                                <td style="width:1%;padding:4px;">
                                    <input type="checkbox" name="user_training_id[]" value="{{ $user_training->id }}" class="row-checkbox-{{ $category_id }} form-check-input" data-bs-toggle-tooltip="{{ __('app.select') }}">
                                </td>
                                @endif
                                <td class="table-actions">
                                    <a href="{{ route('user-training.view', [$locale, $user_training->id]) }}" class="text-primary view" data-bs-toggle="tooltip" title="{{ __('app.view') }}">
                                        <i class="ti ti-eye fs-5"></i>
                                    </a>

                                    @if(optional(auth()->user()->role_user)->role_id != 6)
                                    @if (isset($platform_id) && $platform_id == 2 && $user_training->category_id == 1)
                                    @php
                                        // Ne jamais fallback sur training_id : c'est l'id catalogue, pas la session
                                        // (collision possible avec presentiel.id d'une autre compagnie).
                                        $assigned_with_session = $user_training->assigned_trainings->whereNotNull('presentiel_id')->first();
                                        $presentiel_id = $assigned_with_session
                                            ? $assigned_with_session->presentiel_id
                                            : ($user_training->presentiel_id ?? null);
                                    @endphp
                                    @if ($presentiel_id)
                                    <a href="{{ route('presentiel.view', [$locale, $presentiel_id]) }}" class="text-success presentiel-view" data-bs-toggle="tooltip" title="{{ __('app.presentiel_view') }}">
                                        <i class="ti ti-device-desktop fs-5"></i>
                                    </a>
                                    @endif
                                    @endif
                                    @if ($is_assign)
                                    @if(auth()->user()->role_user->role_id != 5)
                                    <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" title="{{ __('app.delete') }}">
                                        <i class="ti ti-trash fs-5"></i>
                                    </a>
                                    @endif
                                    @if ($user_training->active)
                                    <a href="{{ route('user-training.disable', [$locale, $user_training->id]) }}" class="text-warning edit" title="{{ __('app.disable') }}">
                                        <i class="ti ti-player-pause fs-5"></i>
                                    </a>
                                    @else
                                    <a href="{{ route('user-training.enable', [$locale, $user_training->id]) }}" class="text-warning edit" title="{{ __('app.enable') }}">
                                        <i class="ti ti-player-play fs-5"></i>
                                    </a>
                                    @endif
                                    @if ($user_training->training->result == 1)
                                    @if ($user_training->attestation)
                                    <a href="javascript:void(0)" class="text-success remove-result" data-id="{{ $user_training->id }}" data-name="{{ $user_training->training->name ?? '' }}" data-type="attestation" data-bs-toggle="modal" data-bs-target="#modal-dialog-remove-result" title="{{ __('app.attestation') }}">
                                        <i class="ti ti-star fs-5"></i>
                                    </a>
                                    @else
                                    <a href="javascript:void(0)" class="text-success add-result" data-id="{{ $user_training->id }}" data-name="{{ $user_training->training->name ?? '' }}" data-type="attestation" data-bs-toggle="modal" data-bs-target="#modal-dialog-add-result" title="{{ __('app.attestation') }}">
                                        <i class="ti ti-star fs-5"></i>
                                    </a>
                                    @endif
                                    @endif
                                    @if ($user_training->training->result == 2)
                                    @if ($user_training->certification)
                                    <a href="javascript:void(0)" class="text-success remove-result" data-id="{{ $user_training->id }}" data-name="{{ $user_training->training->name ?? '' }}" data-type="certification" data-bs-toggle="modal" data-bs-target="#modal-dialog-remove-result" title="{{ __('app.certification') }}">
                                        <i class="ti ti-circle-check fs-5"></i>
                                    </a>
                                    @else
                                    <a href="javascript:void(0)" class="text-success add-result" data-id="{{ $user_training->id }}" data-name="{{ $user_training->training->name ?? '' }}" data-type="certification" data-bs-toggle="modal" data-bs-target="#modal-dialog-add-result" title="{{ __('app.certification') }}">
                                        <i class="ti ti-circle-check fs-5"></i>
                                    </a>
                                    @endif
                                    @endif
                                    <a href="javascript:void(0)" class="text-primary assign-training" data-id="{{ $user_training->id }}" data-name="{{ $user_training->training->name ?? '' }}" data-result="{{ $user_training->training->result ?? 0 }}" data-type="assign" data-assigneddate="{{ $user_training->assigned_date ?? '' }}" data-duedate="{{ $user_training->due_date ?? '' }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-assignenment-date" title="{{ __('app.assigned_date') }}">
                                        <i class="ti ti-calendar fs-5"></i>
                                    </a>
                                    @if (($user_training->training->result == 1 && $user_training->attestation) || ($user_training->training->result == 2 && $user_training->certification))
                                    <a href="javascript:void(0)" class="text-primary reassign-training" data-id="{{ $user_training->id }}" data-name="{{ $user_training->training->name ?? '' }}" data-result="{{ $user_training->training->result ?? 0 }}" data-type="reassign" data-assigneddate="{{ $user_training->assigned_date ?? '' }}" data-duedate="{{ $user_training->due_date ?? '' }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-assignenment-date" title="{{ __('app.reassign') }}">
                                        <i class="ti ti-reload fs-5"></i>
                                    </a>
                                    @endif
                                    @if(in_array(Auth::user()->role_user->role_id, [1, 2, 3, 5]))
                                    @if ($user_training->score() < 100/* && $user_training->progress == 100*/ && $user_training->attestation == 0 && $user_training->certification == 0)
                                        <a href="{{ route('user-training.retake-exam', [$locale, $user_training->id]) }}" class="text-primary retake-exam" title="{{ __('app.retake_exam') }}">
                                            <i class="ti ti-refresh-alert fs-5"></i>
                                        </a>
                                        @endif
                                        @endif
                                        @endif
                                        @if ($is_assign && in_array($category_id, array(1, 3)))
                                        <a href="{{ route('user-training.upload', [$locale, $user_training->id]) }}" class="text-info" data-bs-toggle="tooltip" title="{{ __('app.upload_documents') }}">
                                            <i class="ti ti-upload fs-5"></i>
                                        </a>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <div class="text-center" data-bs-toggle-tooltip="{{ $user_training->attestation ? implode(', ', (@unserialize($user_training->prev_attestations ?: '')) ?: []) : '' }}">
                                        @for ($i = 0; $i < $user_training->attestation; $i++)
                                            <i class="ti ti-star fs-5"></i>
                                        @endfor
                                    </div>
                                    {{ $user_training->attestation ? $user_training->attest_date : '' }}
                                </td>
                                <td>
                                    <div class="text-center" data-bs-toggle-tooltip="{{ $user_training->certification ? implode(', ', (@unserialize($user_training->prev_attestations ?: '')) ?: []) : '' }}">
                                        @for ($i = 0; $i < $user_training->certification; $i++)
                                            <i class="ti ti-circle-check fs-5"></i>
                                        @endfor
                                    </div>
                                    {{ $user_training->certification ? $user_training->cert_date : '' }}
                                </td>
                                <td class="text-center">
                                    @if (!($user_training->attestation >= 1 || $user_training->certification >= 1) && $user_training->score() == 100)
                                    {{ 0 }}
                                    @else
                                    {{ $user_training->score() }}
                                    @endif
                                </td>
                                <td class="ct-nowrap">{{ $user_training->training->prefix }}</td>
                                <td class="ct-nowrap">{{ $user_training->training->rev }}</td>
                                <td class="ct-name" title="{{ $user_training->training->name }}">{{ $user_training->training->name }}</td>
                                <td class="text-center ct-nowrap">{{ App\Helper\Times::sec_to_time_full($user_training->duration()) }}</td>
                                <td class="text-center ct-nowrap">{{ $user_training->refresh_date ? $user_training->refresh_date : '' }}</td>
                                {{-- Colonnes conditionnelles (préférences + filtres) placées APRÈS la date d'expiration --}}
                                @if ($is_visible_training_department_id)
                                <td>{{ $user_training->training->department->name }}</td>
                                @endif
                                @if ($is_visible_training_subdepartment_id)
                                <td>{{ $user_training->training->subdepartment->name }}</td>
                                @endif
                                @if ($is_visible_training_section_id)
                                <td>{{ $user_training->training->section->name }}</td>
                                @endif
                                @if ($is_visible_training_work_id)
                                <td>{{ $user_training->training->work->name }}</td>
                                @endif
                                @if ($is_visible_training_location_id)
                                <td>{{ $user_training->training->location->name }}</td>
                                @endif
                                @if ($is_visible_equipement_id)
                                <td class="text-center">{{ $user_training->training->equipement->name }}</td>
                                @endif
                                @if ($category_id == 1)
                                <td class="text-center">{{ $count_completed_module }}</td>
                                <td class="text-center">{{ $count_modules }}</td>
                                @endif
                                @if ($category_id == 2)
                                <td class="text-center">{{ $count_completed_task }}</td>
                                <td class="text-center">{{ $count_tasks }}</td>
                                @endif
                                @if (in_array($category_id, array(3, 4)))
                                <td class="text-center">{{ $count_completed_task }}</td>
                                <td class="text-center">{{ Auth()->user()->role_user->role_id == 3 ? $count_completed_task : 0 }}</td>
                                <td class="text-center">{{ Auth()->user()->role_user->role_id == 2 ? $count_completed_task : 0 }}</td>
                                <td class="text-center">{{ $count_tasks }}</td>
                                @endif
                            </tr>
                            @endforeach
                            @if (!count($user_trainings))
                            <tr>
                                <td colspan="5">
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

<!-- Modal bulk confirmation -->
<div class="modal fade" id="bulk-confirm-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('app.confirmation') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="bulkConfirmMessage">
                <!-- Message dynamique -->
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    {{ __('app.cancel') }}
                </button>
                <button type="button" class="btn btn-danger" id="confirmBulkAction">
                    {{ __('app.confirm') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Javascript -->
@once
<script type="text/javascript">
    // Tri par préfixe (clic sur l'en-tête : croissant / décroissant)
    document.addEventListener('click', function (e) {
        const th = e.target.closest('th.sort-prefix-th');
        if (!th) return;
        const table = th.closest('table');
        const tbody = table.querySelector('tbody');
        const idx = th.cellIndex;
        const asc = th.dataset.sortDir !== 'asc';
        const rows = [...tbody.querySelectorAll('tr')].filter(r => r.cells.length > idx);
        if (rows.length < 2) return;
        const collator = new Intl.Collator(undefined, { numeric: true, sensitivity: 'base' });
        rows.sort((a, b) => {
            const va = a.cells[idx].textContent.trim();
            const vb = b.cells[idx].textContent.trim();
            return asc ? collator.compare(va, vb) : collator.compare(vb, va);
        });
        rows.forEach(r => tbody.appendChild(r));
        table.querySelectorAll('th.sort-prefix-th').forEach(h => {
            delete h.dataset.sortDir;
            h.querySelector('.sort-prefix-icon').innerHTML = '&#8645;';
        });
        th.dataset.sortDir = asc ? 'asc' : 'desc';
        th.querySelector('.sort-prefix-icon').innerHTML = asc ? '&#9650;' : '&#9660;';
    });
</script>
@endonce
<script type="text/javascript">
    const select_all_<?=$category_id?> = document.getElementById('select-all-<?=$category_id?>');
    const checkboxes_<?=$category_id?> = document.querySelectorAll('.row-checkbox-<?=$category_id?>');
    const action_btn_reassign_<?=$category_id?> = document.getElementById('bulk-action-reassign-<?=$category_id?>');
    const action_btn_delete_<?=$category_id?> = document.getElementById('bulk-action-delete-<?=$category_id?>');

    if (select_all_<?=$category_id?>) {
        select_all_<?=$category_id?>.addEventListener('change', function() {
            checkboxes_<?=$category_id?>.forEach(cb => cb.checked = this.checked);
            toggle_action_button_<?=$category_id?>();
        });
    }

    checkboxes_<?=$category_id?>.forEach(cb => {
        cb.addEventListener('change', function() {
            if (select_all_<?=$category_id?>) {
                select_all_<?=$category_id?>.checked = [...checkboxes_<?=$category_id?>].every(c => c.checked);
            }
            toggle_action_button_<?=$category_id?>();
        });
    });

    // toggle_action_button
    function toggle_action_button_<?=$category_id?> () {
        const any_checked = [...checkboxes_<?=$category_id?>].some(cb => cb.checked);
        if (action_btn_reassign_<?=$category_id?>) {
            action_btn_reassign_<?=$category_id?>.classList.toggle('d-none', !any_checked);
        }
        if (action_btn_delete_<?=$category_id?>) {
            action_btn_delete_<?=$category_id?>.classList.toggle('d-none', !any_checked);
        }
    }
</script>