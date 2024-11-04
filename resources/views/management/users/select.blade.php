@extends('layouts.app-bo')
@section('title', __('users.user'))
@section('content')

    <div class="main-content container-fluid">
        <div class="card">
            <div class="card-body">

                <h3>Select users for {{ $role }}</h3>

                <form method="POST" action="{{ route('users.saveSelect', [$locale, 'role' => $role, 'userID' => $userID, 'userTrainingID' => $userTrainingID]) }}">
                    @csrf
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="checkAll" />
                                </th>
                                <th>{{ __('First Name') }}</th>
                                <th>{{ __('Last Name') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($model as $item)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="selection[]" value="{{ $item->id }}" />
                                    </td>
                                    <td>{{ $item->fname }}</td>
                                    <td>{{ $item->lname }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="form-group">
                        <button type="button" class="btn btn-danger" onclick="goBack()">
                            {{ __('Go Back') }}
                        </button>
                        <button type="submit" class="btn btn-success">{{ __('Add') }}</button>
                    </div>
                </form>
            </div>

        </div>

    </div>
    <script>
        document.getElementById('checkAll').onclick = function() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        };
    </script>

@endsection
