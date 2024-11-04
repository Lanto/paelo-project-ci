@extends('layouts.app-bo')
@section('title', __('app.training'))
@section('content')

    <div class="main-content container-fluid">
        <section>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>{{ __('Last Name') }}</th>
                                <th>{{ __('First Name') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($trainees as $trainee)
                                <tr>
                                    <td>{{ $trainee->lname }}</td>
                                    <td>{{ $trainee->fname }}</td>
                                    <td>
                                        <a href="{{ route('users.traineedetails', [$locale, 'trainee_id' => $trainee->id]) }}" class="btn btn-sm btn-primary">
                                            <iconify-icon icon="ph:select"></iconify-icon>
                                            {{ __('Select') }}
                                        </a>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">{{ __('No trainees found') }}</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
        </section>
    </div>

    @include('lib.training-confirm-dialog')
@endsection
