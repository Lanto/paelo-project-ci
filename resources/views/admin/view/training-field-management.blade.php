<div class="tab-pane {{ $training_field_management_tab }}" id="pills-training-field-management" role="tabpanel" aria-labelledby="pills-training-field-management-tab" tabindex="0">
    <div class="row">
        <div class="main-content container-fluid">
            <section class="section">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="card-title">
                            {{ __("admin.visible_fields") }}
                        </h4>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="card-subtitle">{{ __('app.Total') }} <b>{{ $admin_view_trainings->count() }}</b> {{ __('app.items') }}</div>
                    </div>
                </div>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th>#</th>
                                <th>{{ __("admin.field") }}</th>
                                <th class="text-center">{{ __("admin.visible_in_view_edit_trainings") }}</th>
                                <th class="text-center">{{ __("admin.visible_in_results_page") }}</th>
                                <th class="text-center">{{ __("admin.visible_in_supervisor_dashboard") }}</th>
                                <th class="text-center">{{ __("admin.visible_in_training_folder") }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($admin_view_trainings as $i => $admin_view_training)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ __("admin." . str_replace('training_', '', $admin_view_training->column_name)) }}</td>
                                <td class="text-center">
                                    <div class="form-switch">
                                        <input class="form-check-input success switch-checkbox-visible-training"
                                            data-bs-toggle="tooltip" title="{{ __('admin.visible_in_view_edit_trainings') }} ({{ __('admin.' . str_replace('training_', '', $admin_view_training->column_name)) }})"
                                            type="checkbox" name="visible_trainings" data-id="{{ $admin_view_training->id }}" {{ $admin_view_training->visible_trainings ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="form-switch">
                                        <input class="form-check-input success switch-checkbox-visible-training"
                                            data-bs-toggle="tooltip" title="{{ __('admin.visible_in_results_page') }} ({{ __('admin.' . str_replace('training_', '', $admin_view_training->column_name)) }})"
                                            type="checkbox" name="visible_results" data-id="{{ $admin_view_training->id }}" {{ $admin_view_training->visible_results ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="form-switch">
                                        <input class="form-check-input success switch-checkbox-visible-training"
                                            data-bs-toggle="tooltip" title="{{ __('admin.visible_in_supervisor_dashboard') }} ({{ __('admin.' . str_replace('training_', '', $admin_view_training->column_name)) }})"
                                            type="checkbox" name="visible_dashboard" data-id="{{ $admin_view_training->id }}" {{ $admin_view_training->visible_dashboard ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="form-switch">
                                        <input class="form-check-input success switch-checkbox-visible-training"
                                            data-bs-toggle="tooltip" title="{{ __('admin.visible_in_training_folder') }} ({{ __('admin.' . str_replace('training_', '', $admin_view_training->column_name)) }})"
                                            type="checkbox" name="visible_folder" data-id="{{ $admin_view_training->id }}" {{ $admin_view_training->visible_folder ? 'checked' : '' }}>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $("input.switch-checkbox-visible-training").change(function() {
            var checkbox = $(this);
            var id = $(this).data('id');
            var name = $(this).attr("name");
            var is_checked = $(this).is(':checked');
            $.ajax({
                url: '{{ route("admin-view.store-training", [$locale]) }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    name: name,
                    is_checked: is_checked ? 1 : 0
                },
                dataType: 'json',
                success: function(data) {
                    if (!data) {
                        if (is_checked) {
                            checkbox.prop('checked', false);
                        } else {
                            checkbox.prop('checked', true);
                        }
                    }
                }
            });
        });
    });
</script>