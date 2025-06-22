<div class="tab-pane {{ $routes_tab }}" id="pills-routes" role="tabpanel" aria-labelledby="pills-routes-tab" tabindex="0">
    <div class="row">
        <div class="main-content container-fluid">
            <section class="section">
                <form action="{{ route('admin-roles.store-routes', [$locale]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $role->id }}" />
                    <div class="row">
                        <div class="col-md-5 border p-3">
                            <table id="available_routes" class="text-nowrap select-route" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('admin.available_routes') }} : {{ count($available_routes) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($available_routes as $route)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="available_routes_{{ $route->id }}" name="available_routes[{{ $route->id }}]" value="{{ $route->id }}" class="form-check-input available_routes">
                                            <label class="form-check-label" for="available_routes_{{ $route->id }}">[{{ $route->method }}] {{ $route->name }} ({{ $route->uri }})</label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-2 text-center">
                            <br /><br /><br /><br />
                            <button type="submit" name="action" class="btn btn-success" id="btn-add-routes" value="add" style="width: 100px;">
                                {{ __('app.add') }}
                                <i class="ti ti-square-arrow-right fs-4"></i>
                            </button>
                            <br /><br /><br />
                            <button type="submit" name="action" class="btn btn-danger" id="btn-remove-routes" value="remove" style="width: 100px;">
                                <i class="ti ti-square-arrow-left fs-4"></i>
                                {{ __('app.remove') }}
                            </button>
                        </div>
                        <div class="col-md-5 border p-3">
                            <table id="selected_routes" class="text-nowrap select-route" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('admin.selected_routes') }} : {{ count($selected_routes) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($selected_routes as $route)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="selected_routes_{{ $route->id }}" name="selected_routes[{{ $route->id }}]" value="{{ $route->id }}" class="form-check-input selected_routes">
                                            <label class="form-check-label" for="selected_routes_{{ $route->id }}">[{{ $route->method }}] {{ $route->name }} ({{ $route->uri }})</label>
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
        $('#available_routes').DataTable(config);
        $('#selected_routes').DataTable(config);
        $('.dataTables_filter label').addClass('w-100');
        $('.dataTables_filter input[type="search"]').addClass('form-control w-100');

        $('.available_routes').on('change', function() {
            if ($('.available_routes:checked').length > 0) {
                $('#btn-add-routes').prop('disabled', false);
            } else {
                $('#btn-add-routes').prop('disabled', true);
            }
        }).change();

        $('.selected_routes').on('change', function() {
            if ($('.selected_routes:checked').length > 0) {
                $('#btn-remove-routes').prop('disabled', false);
            } else {
                $('#btn-remove-routes').prop('disabled', true);
            }
        }).change();
    });
</script>