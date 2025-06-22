<div class="tab-pane {{ $updates_tab }}" id="pills-updates" role="tabpanel" aria-labelledby="pills-updates-tab" tabindex="0">
    <div class="row">
        <div class="main-content container-fluid">
            <section class="section">
                <form action="{{ route('admin-roles.store-updates', [$locale]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $role->id }}" />
                    <div class="row">
                        <div class="col-md-5 border p-3">
                            <table id="available_updates" class="text-nowrap select-update" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('admin.available_updates') }} : {{ count($available_updates) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($available_updates as $update)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="available_updates_{{ $update->id }}" name="available_updates[{{ $update->id }}]" value="{{ $update->id }}" class="form-check-input available_updates">
                                            <label class="form-check-label" for="available_updates_{{ $update->id }}">[{{ $update->number }}] {{ $update->description }} ({{ $update->date }})</label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-2 text-center">
                            <br /><br /><br /><br />
                            <button type="submit" name="action" class="btn btn-success" id="btn-add-updates" value="add" style="width: 100px;">
                                {{ __('app.add') }}
                                <i class="ti ti-square-arrow-right fs-4"></i>
                            </button>
                            <br /><br /><br />
                            <button type="submit" name="action" class="btn btn-danger" id="btn-remove-updates" value="remove" style="width: 100px;">
                                <i class="ti ti-square-arrow-left fs-4"></i>
                                {{ __('app.remove') }}
                            </button>
                        </div>
                        <div class="col-md-5 border p-3">
                            <table id="selected_updates" class="text-nowrap select-update" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('admin.selected_updates') }} : {{ count($selected_updates) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($selected_updates as $update)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="selected_updates_{{ $update->id }}" name="selected_updates[{{ $update->id }}]" value="{{ $update->id }}" class="form-check-input selected_updates">
                                            <label class="form-check-label" for="selected_updates_{{ $update->id }}">[{{ $update->number }}] {{ $update->description }} ({{ $update->date }})</label>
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
        $('#available_updates').DataTable(config);
        $('#selected_updates').DataTable(config);
        $('.dataTables_filter label').addClass('w-100');
        $('.dataTables_filter input[type="search"]').addClass('form-control w-100');

        $('.available_updates').on('change', function() {
            if ($('.available_updates:checked').length > 0) {
                $('#btn-add-updates').prop('disabled', false);
            } else {
                $('#btn-add-updates').prop('disabled', true);
            }
        }).change();

        $('.selected_updates').on('change', function() {
            if ($('.selected_updates:checked').length > 0) {
                $('#btn-remove-updates').prop('disabled', false);
            } else {
                $('#btn-remove-updates').prop('disabled', true);
            }
        }).change();
    });
</script>