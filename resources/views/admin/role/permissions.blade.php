<div class="tab-pane {{ $permissions_tab }}" id="pills-permissions" role="tabpanel" aria-labelledby="pills-permissions-tab" tabindex="0">
    <div class="row">
        <div class="main-content container-fluid">
            <section class="section">
                <form action="{{ route('admin-roles.store-permissions', [$locale]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $role->id }}" />
                    <div class="row">
                        <div class="col-md-5 border p-3">
                            <table id="available_permissions" class="text-nowrap select-permission" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('admin.available_permissions') }} : {{ count($available_permissions) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($available_permissions as $permission)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="available_permissions_{{ $permission->id }}" name="available_permissions[{{ $permission->id }}]" value="{{ $permission->id }}" class="form-check-input available_permissions">
                                            <label class="form-check-label" for="available_permissions_{{ $permission->id }}">[{{ $permission->name }}] {{ $permission->description }}</label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-2 text-center">
                            <br /><br /><br /><br />
                            <button type="submit" name="action" class="btn btn-success" id="btn-add-permissions" value="add" style="width: 100px;">
                                {{ __('app.add') }}
                                <i class="ti ti-square-arrow-right fs-4"></i>
                            </button>
                            <br /><br /><br />
                            <button type="submit" name="action" class="btn btn-danger" id="btn-remove-permissions" value="remove" style="width: 100px;">
                                <i class="ti ti-square-arrow-left fs-4"></i>
                                {{ __('app.remove') }}
                            </button>
                        </div>
                        <div class="col-md-5 border p-3">
                            <table id="selected_permissions" class="text-nowrap select-permission" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('admin.selected_permissions') }} : {{ count($selected_permissions) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($selected_permissions as $permission)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="selected_permissions_{{ $permission->id }}" name="selected_permissions[{{ $permission->id }}]" value="{{ $permission->id }}" class="form-check-input selected_permissions">
                                            <label class="form-check-label" for="selected_permissions_{{ $permission->id }}">[{{ $permission->name }}] {{ $permission->description }}</label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('#available_permissions').DataTable(config);
        $('#selected_permissions').DataTable(config);
        $('.dataTables_filter label').addClass('w-100');
        $('.dataTables_filter input[type="search"]').addClass('form-control w-100');

        $('.available_permissions').on('change', function() {
            if ($('.available_permissions:checked').length > 0) {
                $('#btn-add-permissions').prop('disabled', false);
            } else {
                $('#btn-add-permissions').prop('disabled', true);
            }
        }).change();

        $('.selected_permissions').on('change', function() {
            if ($('.selected_permissions:checked').length > 0) {
                $('#btn-remove-permissions').prop('disabled', false);
            } else {
                $('#btn-remove-permissions').prop('disabled', true);
            }
        }).change();
    });
</script>