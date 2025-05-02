@extends('layouts.app-bo')
@section('title', __('users.bulk_edit_users'))
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('users.bulk_edit_users') }}</h3>
                </div>
                <div class="card-body">
                    <form id="bulkEditForm" action="{{ route('users.bulkEdit', ['locale' => $locale]) }}" method="POST">
                        @csrf
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">
                                            <input type="checkbox" id="select-all" class="form-check-input">
                                        </th>
                                        <th>{{ __('users.id_matricule_num') }}</th>
                                        <th>{{ __('users.first_name') }}</th>
                                        <th>{{ __('users.last_name') }}</th>
                                        <th>{{ __('users.department') }}</th>
                                        <th>{{ __('users.sub_department') }}</th>
                                        <th>{{ __('users.location') }}</th>
                                        <th>{{ __('users.status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" class="form-check-input user-checkbox">
                                        </td>
                                        <td>{{ $user->uid }}</td>
                                        <td>{{ $user->fname }}</td>
                                        <td>{{ $user->lname }}</td>
                                        <td>{{ optional($user->department)->name }}</td>
                                        <td>{{ optional($user->subdepartment)->name }}</td>
                                        <td>{{ optional($user->location)->location_name }}</td>
                                        <td>
                                            <span class="badge {{ $user->status ? 'bg-success' : 'bg-danger' }}">
                                                {{ $user->status ? __('users.active') : __('users.inactive') }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary" id="continueBtn">{{ __('app.continue') }}</button>
                                <a href="{{ route('users.index', ['locale' => $locale, 'is_temporary' => 0]) }}" class="btn btn-secondary">{{ __('app.cancel') }}</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Master checkbox functionality
        $('#select-all').on('change', function() {
            var isChecked = $(this).prop('checked');
            $('.user-checkbox').prop('checked', isChecked);
        });

        // Individual checkboxes functionality
        $('.user-checkbox').on('change', function() {
            var totalCheckboxes = $('.user-checkbox').length;
            var checkedCheckboxes = $('.user-checkbox:checked').length;
            $('#select-all').prop('checked', totalCheckboxes === checkedCheckboxes);
        });

        // Continue button
        $('#continueBtn').on('click', function(e) {
            var selectedUsers = $('.user-checkbox:checked').length;
            if (selectedUsers === 0) {
                e.preventDefault();
                alert('{{ __("app.please_select_users") }}');
            }
        });
    });
</script>
@endsection