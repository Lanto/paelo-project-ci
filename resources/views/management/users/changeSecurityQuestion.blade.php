@extends('layouts.app-bo')
@section('title', __('app.training'))
@section('content')

    <div class="main-content container-fluid">
        <section>
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('users.updateSecurityQuestion', [$locale, 'id' => $user->id]) }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="security_question">{{ __('app.security_question') }}</label>
                            <select class="form-control" id="security_question" name="security_question">
                                <option value="">{{ __('app.select') }}...</option>
                                @foreach(\App\Models\User::SECURITY_QUESTIONS as $key => $question)
                                    <option value="{{ $key }}" {{ $user->security_question_id == $key ? 'selected' : '' }}>{{ $question }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mt-4">
                            <label for="security_answer">{{ __('app.security_answer') }}</label>
                            <input type="text" class="form-control" id="security_answer" name="security_answer" value="{{ $user->security_answer }}">
                        </div>
                        <div class="flex items-center gap-4 ">
                            <a href="{{ route('admin.dashboard', $locale) }}" class="btn btn-secondary mt-4">{{ __('Back') }}</a>
                            <button type="submit" class="btn btn-primary mt-4">{{ __('app.save') }}</button>
                        </div>

                    </form>
                </div>
            </div>
        </section>
    </div>

    @include('lib.training-confirm-dialog')
@endsection
