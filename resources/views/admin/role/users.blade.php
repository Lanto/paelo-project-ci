<div class="tab-pane {{ $users_tab }}" id="pills-users" role="tabpanel" aria-labelledby="pills-users-tab" tabindex="0">
    <div class="row">
        <div class="main-content container-fluid">
            <section class="section">
                <form action="{{ route('admin-roles.store-users', [$locale]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $role->id }}" />
                    <div class="row">
                        <div class="col-md-5 border p-3">
                            <table id="available_users" class="text-nowrap select-user" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('admin.available_users') }} : {{ count($available_users) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($available_users as $user)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="available_users_{{ $user->id }}" name="available_users[{{ $user->id }}]" value="{{ $user->id }}" class="form-check-input available_users">
                                            <label class="form-check-label" for="available_users_{{ $user->id }}">{{ $user->fname }} {{ $user->lname }} [{{ $user->uid }}]</label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-2 text-center">
                            <br /><br /><br /><br />
                            <button type="submit" name="action" class="btn btn-success" id="btn-add-users" value="add" style="width: 100px;">
                                {{ __('app.add') }}
                                <i class="ti ti-square-arrow-right fs-4"></i>
                            </button>
                            <br /><br /><br />
                            <button type="submit" name="action" class="btn btn-danger" id="btn-remove-users" value="remove" style="width: 100px;">
                                <i class="ti ti-square-arrow-left fs-4"></i>
                                {{ __('app.remove') }}
                            </button>
                        </div>
                        <div class="col-md-5 border p-3">
                            <table id="selected_users" class="text-nowrap select-user" width="100%">
                                <thead>
                                    <tr>
                                        <th>
                                            <h5 class="mb-3">{{ __('admin.selected_users') }} : {{ count($selected_users) }}</h5>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($selected_users as $user)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="selected_users_{{ $user->id }}" name="selected_users[{{ $user->id }}]" value="{{ $user->id }}" class="form-check-input selected_users">
                                            <label class="form-check-label" for="selected_users_{{ $user->id }}">{{ $user->fname }} {{ $user->lname }} [{{ $user->uid }}]</label>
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
        $('#available_users').DataTable(config);
        $('#selected_users').DataTable(config);
        $('.dataTables_filter label').addClass('w-100');
        $('.dataTables_filter input[type="search"]').addClass('form-control w-100');

        $('.available_users').on('change', function() {
            if ($('.available_users:checked').length > 0) {
                $('#btn-add-users').prop('disabled', false);
            } else {
                $('#btn-add-users').prop('disabled', true);
            }
        }).change();

        $('.selected_users').on('change', function() {
            if ($('.selected_users:checked').length > 0) {
                $('#btn-remove-users').prop('disabled', false);
            } else {
                $('#btn-remove-users').prop('disabled', true);
            }
        }).change();
    });
</script>