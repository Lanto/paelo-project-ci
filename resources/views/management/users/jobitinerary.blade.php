<div class="tab-pane fade" id="pills-itinerary" role="tabpanel" aria-labelledby="pills-itinerary-tab" tabindex="0">
    <div class="row">
        <div class="main-content container-fluid">
            <section class="section">
                <div class="card">
                    <div class="card-body">
                        <div class="d-md-flex align-items-center justify-content-between">
                            <div class="mb-4 mb-md-0">
                                <h4 class="card-title">
                                    <iconify-icon icon="solar:book-bookmark-minimalistic-outline"></iconify-icon>
                                    {{ __("app.job_itineraries") }}
                                </h4>
                            </div>
                        </div>
                        <div class="{{ $setting->table_div_class }}" id="table-wrapper">
                            <table class="table mb-0 display text-nowrap table-bordered table-wrapper">
                                <tbody class="{{ $setting->table_tbody_class }}">
                                    @php $i = 0; @endphp
                                    @foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
                                    @php $job_training_group_name = $job_training_group_data['name']; $job_training_group_vals = $job_training_group_data['vals']; $j = count($job_training_group_vals); @endphp
                                    <tr>
                                        <th class="align-middle text-center fs-5 {{ match($i%3) {0 => 'table-success-x', 1 => 'table-warning-x', 2 => 'table-danger-x'} }}" width="25">
                                            {{ $job_training_group_name }}
                                        </th>
                                        <th class="align-middle text-center fs-5 {{ match($i%3) {0 => 'table-success-x', 1 => 'table-warning-x', 2 => 'table-danger-x'} }}">
                                            <table class="table mb-0 display text-nowrap table-bordered table-wrapper">
                                                <tbody class="{{ $setting->table_tbody_class }}">
                                                    @php $k = 0; @endphp
                                                    @foreach ($job_training_group_vals as $type_id => $categories)
                                                    @php $category_name = $categories['name']; $category_vals = $categories['vals']; $k++; @endphp
                                                    <tr>
                                                        <th class="align-middle text-center fs-5 {{ match($k%3) {0 => 'table-success-x', 1 => 'table-warning-x', 2 => 'table-danger-x'} }}" width="25">
                                                            {{ $category_name }}
                                                        </th>
                                                        <th class="align-middle text-center fs-5 {{ match($k%3) {0 => 'table-success-x', 1 => 'table-warning-x', 2 => 'table-danger-x'} }}">
                                                            <table class="table mb-0 display text-nowrap table-bordered table-wrapper">
                                                                <thead class="{{ $setting->table_thead_class }}">
                                                                    @php $l = 0; $line_user = $result_users[$user->id]; @endphp
                                                                    @foreach ($category_vals as $training)
                                                                    @php $state = $result_itinerary_job[$user->id][$job_training_group_id][$type_id][$training->id] ?? ($result_trainings_vals[$user->id][$type_id][$training->id] ?? false); @endphp
                                                                    <tr>
                                                                        <th class="align-middle text-center {{ $state ? $state['color'] : 'bg-light' }} {{ match($l%3) {0 => 'table-success-x', 1 => 'table-warning-x', 2 => 'table-danger-x'} }}" data-bs-toggle-tooltip="{{ $category_name }}">
                                                                            {{ $training->name }}
                                                                        </th>
                                                                        @if ($state)
                                                                        <th width="80" class="align-middle text-center {{ $state['color'] }}"
                                                                            data-bs-toggle-tooltip="{{ $line_user->lname }} {{ $line_user->fname }} => {{ $training->name }}">
                                                                            {{ $state['value'] }}%
                                                                        </th>
                                                                        @else
                                                                        <th width="80" class="align-middle text-center bg-light"></th>
                                                                        @endif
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
                                    </tr>
                                    @php $i++; @endphp
                                    @endforeach
                                </tbody>
                            </table>
                            <br>
                            <table class="table mb-0 display text-nowrap table-bordered table-wrapper d-none">
                                <thead class="{{ $setting->table_thead_class }}">
                                    <tr>
                                        @php $i = 0; @endphp
                                        @foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
                                        @php $job_training_group_name = $job_training_group_data['name']; $job_training_group_vals = $job_training_group_data['vals']; $j = count($job_training_group_vals); @endphp
                                        @foreach ($job_training_group_vals as $type_id => $categories)
                                        @php $category_name = $categories['name']; $category_vals = $categories['vals']; $j++; @endphp
                                        @endforeach
                                        <th colspan="{{ $j }}" class="text-center fs-5 {{ match($i%3) {0 => 'table-success', 1 => 'table-warning', 2 => 'table-danger'} }}">
                                            {{ $job_training_group_name }}
                                        </th>
                                        @php $i++; @endphp
                                        @endforeach
                                    </tr>
                                    <tr>
                                        @php $i = 0; @endphp
                                        @foreach ($result_job_training_groups as $job_training_group_id => $job_training_group_data)
                                        @php $job_training_group_vals = $job_training_group_data['vals'] ?? []; @endphp
                                        @foreach ($job_training_group_vals as $type_id => $categories)
                                        @php $category_name = $categories['name']; $category_vals = $categories['vals']; @endphp
                                        <th colspan="{{ count($category_vals) }}" class="text-center fs-5 {{ match($i%3) {0 => 'table-success', 1 => 'table-warning', 2 => 'table-danger'} }}">
                                            {{ $category_name }}
                                        </th>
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
                                        <th class="text-center {{ match($i%3) {0 => 'table-success', 1 => 'table-warning', 2 => 'table-danger'} }}" data-bs-toggle-tooltip="{{ $category_name }}">
                                            {{ $training->name }}
                                        </th>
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
                </div>
            </section>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        let table = new DataTable('#default_order');

        table.columns().every(function() {
            var column = this;

            // Gestion de la recherche dans les colonnes
            $('input, select', this.header()).on('keyup change clear', function() {
                if (column.search() !== this.value) {
                    column.search(this.value).draw();
                }
            });
        });
    });
</script>