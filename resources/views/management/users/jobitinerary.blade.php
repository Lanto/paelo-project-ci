<style>
    /* Même palette que l’onglet itinéraire de la fiche apprenti */
    [data-bs-theme="dark"] .job-itinerary-sheet.main-content {
        background-color: transparent;
    }
    [data-bs-theme="dark"] .job-itinerary-sheet thead.table-info {
        --bs-table-bg: transparent !important;
        --bs-table-color: #000 !important;
        --bs-table-accent-bg: transparent !important;
    }
    [data-bs-theme="dark"] .job-itinerary-sheet .table th,
    [data-bs-theme="dark"] .job-itinerary-sheet .table td,
    [data-bs-theme="dark"] .job-itinerary-sheet .card-title,
    [data-bs-theme="dark"] .job-itinerary-sheet p,
    [data-bs-theme="dark"] .job-itinerary-sheet .text-muted {
        color: #e7edf3 !important;
    }
    [data-bs-theme="dark"] .job-itinerary-sheet .table th,
    [data-bs-theme="dark"] .job-itinerary-sheet .table td {
        border-color: rgba(255, 255, 255, 0.1);
        box-shadow: none !important;
    }
    [data-bs-theme="dark"] .job-itinerary-sheet thead.table-info > tr > th {
        background: #1098edc8 !important;
        background-color: #1098edc8 !important;
        color: #000 !important;
        box-shadow: none !important;
    }
    [data-bs-theme="dark"] .job-itinerary-sheet thead.table-info > tr > th.bg-success {
        background: #04B440 !important;
        background-color: #04B440 !important;
        color: #000 !important;
    }
    [data-bs-theme="dark"] .job-itinerary-sheet thead.table-info > tr > th.bg-warning {
        background: #FAAB34 !important;
        background-color: #FAAB34 !important;
        color: #000 !important;
    }
    [data-bs-theme="dark"] .job-itinerary-sheet thead.table-info > tr > th.bg-danger {
        background: #F55151 !important;
        background-color: #F55151 !important;
        color: #000 !important;
    }
    [data-bs-theme="dark"] .job-itinerary-sheet thead.table-info > tr > th.bg-light,
    [data-bs-theme="dark"] .job-itinerary-sheet thead.table-info > tr > th.bg-secondary {
        background: #e9ecef !important;
        background-color: #e9ecef !important;
        color: #000 !important;
    }
    [data-bs-theme="dark"] .job-itinerary-sheet .text-danger,
    [data-bs-theme="dark"] .job-itinerary-sheet .text-danger i {
        color: #ff8a8a !important;
    }
</style>
@if(empty($standalone))
<div class="tab-pane fade" id="pills-itinerary" role="tabpanel" aria-labelledby="pills-itinerary-tab" tabindex="0">
@endif
    <div class="row">
        <div class="main-content container-fluid job-itinerary-sheet">
            <section class="section">
                <div class="card">
                    <div class="card-body">
                        <div class="d-md-flex align-items-center justify-content-between">
                            <div class="mb-4 mb-md-0">
                                <h4 class="card-title {{ !empty($black_text) ? 'text-black' : '' }}">
                                    <iconify-icon icon="solar:book-bookmark-minimalistic-outline"></iconify-icon>
                                    {{ __("app.job_itineraries") }}
                                </h4>
                            </div>
                        </div>
                        @if (!empty($result_job_training_groups) && count($result_job_training_groups))
                        <div class="{{ $setting->table_div_class }}" id="table-wrapper">
                            <table class="table mb-0 display text-nowrap table-bordered table-wrapper">
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @php $i = 0; @endphp
                                    @foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
                                    @php $job_training_group_name = $job_training_group_data['name']; $job_training_group_vals = $job_training_group_data['vals']; @endphp
                                    <tr>
                                        <th class="align-middle text-center fs-5 {{ !empty($black_text) ? 'text-black' : '' }} {{ match($i%3) {0 => 'table-success-x', 1 => 'table-warning-x', 2 => 'table-danger-x'} }}" width="25">
                                            {{ $job_training_group_name }}
                                        </th>
                                        <th class="align-middle text-center fs-5 {{ match($i%3) {0 => 'table-success-x', 1 => 'table-warning-x', 2 => 'table-danger-x'} }}">
                                            <table class="table mb-0 display text-nowrap table-bordered table-wrapper">
                                                <tbody class="{{ $setting->table_tbody_class }}">
                                                    @php $k = 0; @endphp
                                                    @foreach ($job_training_group_vals as $type_id => $categories)
                                                    @php $category_name = $categories['name']; $category_vals = $categories['vals']; $k++; @endphp
                                                    <tr>
                                                        <th class="align-middle text-center fs-5 {{ !empty($black_text) ? 'text-black' : '' }} {{ match($k%3) {0 => 'table-success-x', 1 => 'table-warning-x', 2 => 'table-danger-x'} }}" width="25">
                                                            {{ $category_name }}
                                                        </th>
                                                        <th class="align-middle text-center fs-5 {{ match($k%3) {0 => 'table-success-x', 1 => 'table-warning-x', 2 => 'table-danger-x'} }}">
                                                            <table class="table mb-0 display text-nowrap table-bordered table-wrapper">
                                                                <thead class="{{ $setting->table_thead_class }}">
                                                                   @php $l = 0; $line_user = $result_users[$user->id] ?? $user; @endphp
                                                                    @foreach ($category_vals as $item)
                                                                    @php
                                                                        $state = $result_itinerary_job[$user->id][$job_training_group_id][$type_id][$item->id]
                                                                            ?? ($type_id === \App\Models\JobTrainingGroup::COMPETENCY_TYPE_ID
                                                                                ? false
                                                                                : ($result_trainings_vals[$user->id][$type_id][$item->id] ?? false));
                                                                    @endphp
                                                                    <tr>
                                                                        <th class="align-middle text-center {{ !empty($black_text) ? 'text-black' : '' }} {{ $state ? $state['color'] : 'bg-light' }} {{ match($l%3) {0 => 'table-success-x', 1 => 'table-warning-x', 2 => 'table-danger-x'} }}" data-bs-toggle-tooltip="{{ $category_name }}">
                                                                            @if ($type_id === \App\Models\JobTrainingGroup::COMPETENCY_TYPE_ID && !empty($item->prefix))
                                                                                <span class="small {{ !empty($black_text) ? 'text-black' : 'text-muted' }}">{{ $item->prefix }} — </span>
                                                                            @endif
                                                                            {{ $item->name }}
                                                                        </th>
                                                                        <th width="80" class="align-middle text-center {{ !empty($black_text) ? 'text-black' : '' }} {{ $state ? $state['color'] : 'bg-light' }}"
                                                                            data-bs-toggle-tooltip="{{ $line_user->lname }} {{ $line_user->fname }} => {{ $item->name }}">
                                                                            @if ($type_id !== \App\Models\JobTrainingGroup::COMPETENCY_TYPE_ID && $state)
                                                                                {{ $state['value'] }}%
                                                                            @endif
                                                                        </th>
                                                                    </tr>
                                                                    @php $l++; @endphp
                                                                    @endforeach
                                                                </thead>
                                                            </table>
                                                        </th>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </th>
                                        <th class="align-middle text-center fs-5 {{ match($i%3) {0 => 'table-success-x', 1 => 'table-warning-x', 2 => 'table-danger-x'} }}" width="25">
                                            @php
                                            $action = route('user-training-job.destroy', [$locale, $user->id]);
                                            $id = $job_training_group_id;
                                            $name = $job_training_group_name;
                                            $message_question = __('message.confirmation_delete_item');
                                            $message_warning = __('message.confirmation_delete_itinerary_display');
                                            @endphp
                                            <a href="javascript:void(0)" class="text-danger delete m-3" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ addslashes($message_warning) }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" data-bs-toggle-tooltip="{{ __('app.delete_itinerary') }}">
                                                <i class="ti ti-trash fs-5"></i>
                                            </a>
                                        </th>
                                    </tr>
                                    @php $i++; @endphp
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <p class="mb-0 {{ !empty($black_text) ? 'text-black' : 'text-muted' }}">{{ __('app.no_results_found') }}</p>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>
@if(empty($standalone))
</div>

<script>
    $(document).ready(function() {
        let table = new DataTable('#default_order');

        table.columns().every(function() {
            var column = this;

            $('input, select', this.header()).on('keyup change clear', function() {
                if (column.search() !== this.value) {
                    column.search(this.value).draw();
                }
            });
        });
    });
</script>
@endif
