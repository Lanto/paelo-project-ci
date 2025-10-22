@extends('layouts.app-bo')

@section('title', __('users.temporary_users'))
@section('content')

<style>

    .legend {
        margin-top: 20px;
    }

    .legend-color {
        width: 35px;
        height: 19px;
        border-radius: 50px;
        display: inline-block;
    }

    .legend-text {
        display: inline-block;
        font-size: 16px;
        font-weight: bold;
        font-family: 'Montserrat', sans-serif;
        padding: 5px;
    }

    .deleted-row {
        background-color: pink !important;
    }
</style>

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <h1 class="mb-2">
                    {{ __('users.temporary_users') }}
                </h1>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <div class="row mt-4">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <a href="{{ route('users.index_temporary', [$locale]) }}" class="btn btn-info btn-lg">
                                <i class="fas fa-arrow-circle-left"></i> {{ __('app.back') }}
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4"> </div>
                    <div class="col-lg-4">
                        <fieldset class="border p-2">
                            <legend class="w-auto">{{ __('app.legend') }} : </legend>
                            <div class="div-legend">            
                                <div class="legend-color" style="background-color: rgb(255,192,203);"></div>
                                <div class="legend-text">{{ __('users.refuse_temporary_user') }}</div>
                            </div> 
                        </fieldset>           
                    </div>
                </div>

                <table class="table table-striped table-bordered mt-4">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('users.id_matricule_num') }}</th>
                            <th>{{ __('users.first_name') }}</th>
                            <th>{{ __('users.last_name') }}</th>
                            <th>{{ __('users.authorized') }} {{ __('users.by') }}</th>
                            <th>{{ __('users.authorized_date') }}</th>
                            <th>{{ __('users.approved_by') }}</th>
                            <th>{{ __('users.approval_date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $index => $user)
                            <tr>
                                <td class="{{ $user->is_deleted ? 'deleted-row' : '' }}">{{ $index + 1 }}</td>
                                <td class="{{ $user->is_deleted ? 'deleted-row' : '' }}">{{ $user->uid }}</td>
                                <td class="{{ $user->is_deleted ? 'deleted-row' : '' }}">{{ $user->fname }}</td>
                                <td class="{{ $user->is_deleted ? 'deleted-row' : '' }}">{{ $user->lname }}</td>
                                <td class="{{ $user->is_deleted ? 'deleted-row' : '' }}">{{ $user->authorizer ? $user->authorize_by->username : '' }}</td>
                                <td class="{{ $user->is_deleted ? 'deleted-row' : '' }}">{{ $user->authorize_date }}</td>
                                <td class="{{ $user->is_deleted ? 'deleted-row' : '' }}">{{ $user->validator_id ? $user->validate_by->username : '' }}</td>
                                <td class="{{ $user->is_deleted ? 'deleted-row' : '' }}">{{ $user->validate_date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

@endsection
