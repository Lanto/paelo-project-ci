<div class="tab-pane {{ $user_field_management_tab }}" id="pills-user-field-management" role="tabpanel" aria-labelledby="pills-user-field-management-tab" tabindex="0">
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
                        <div class="card-subtitle">{{ __('app.Total') }} <b>{{ $admin_views->count() }}</b> {{ __('app.items') }}</div>
                    </div>
                </div>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th>#</th>
                                <th>{{ __("admin.field") }}</th>
                                <th class="text-center">{{ __("admin.visible_in_supervisor_dashboard") }}</th>
                                <!-- 
                                <th class="text-center">{{ __("admin.visible_in_total_information_grid") }}</th> 
                                -->
                                <th class="text-center">{{ __("admin.visible_in_users_grid") }}</th>
                                <th class="text-center">{{ __("admin.visible_in_results_page") }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($admin_views as $i => $admin_view)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ __("admin." . $admin_view->column_name) }}</td>
                                <td class="text-center">
                                    <div class="form-switch">
                                        <input class="form-check-input success switch-checkbox-visible"
                                            data-bs-toggle="tooltip" title="{{ __('admin.visible_in_supervisor_dashboard') }} ({{ __('admin.' . $admin_view->column_name) }})"
                                            type="checkbox" name="visible" data-id="{{ $admin_view->id }}" {{ $admin_view->visible ? 'checked' : '' }}
                                            {{ in_array($admin_view->column_name, $disabled_columns_full) ? 'disabled readonly' : '' }}>
                                    </div>
                                </td>
                                <!--
                                <td class="text-center">
                                    <div class="form-switch">
                                        <input class="form-check-input success switch-checkbox-visible"
                                            data-bs-toggle="tooltip" title="{{ __('admin.visible_in_total_information_grid') }} ({{ __('admin.' . $admin_view->column_name) }})"
                                            type="checkbox" name="visible_total" data-id="{{ $admin_view->id }}" {{ $admin_view->visible_total ? 'checked' : '' }}
                                            {{ in_array($admin_view->column_name, $disabled_columns) ? 'disabled readonly' : '' }}>
                                    </div>
                                -->
                                </td>
                                <td class="text-center">
                                    <div class="form-switch">
                                        <input class="form-check-input success switch-checkbox-visible"
                                            data-bs-toggle="tooltip" title="{{ __('admin.visible_in_users_grid') }} ({{ __('admin.' . $admin_view->column_name) }})"
                                            type="checkbox" name="visible_users" data-id="{{ $admin_view->id }}" {{ $admin_view->visible_users ? 'checked' : '' }}
                                            {{ in_array($admin_view->column_name, $disabled_columns) ? 'disabled readonly' : '' }}>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="form-switch">
                                        <input class="form-check-input success switch-checkbox-visible"
                                            data-bs-toggle="tooltip" title="{{ __('admin.visible_in_results_page') }} ({{ __('admin.' . $admin_view->column_name) }})"
                                            type="checkbox" name="visible_results" data-id="{{ $admin_view->id }}" {{ $admin_view->visible_results ? 'checked' : '' }}
                                            {{ in_array($admin_view->column_name, $disabled_columns) ? 'disabled readonly' : '' }}>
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
        $("input.switch-checkbox-visible").change(function() {
            var checkbox = $(this);
            var id = $(this).data('id');
            var name = $(this).attr("name");
            var is_checked = $(this).is(':checked');
            $.ajax({
                url: '{{ route("admin-view.store", [$locale]) }}',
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