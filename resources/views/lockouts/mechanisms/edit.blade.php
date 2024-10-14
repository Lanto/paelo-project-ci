@extends('layouts.app-bo')
@section('title', __('users.create_users'))
@section('content')

    <div class="main-content container-fluid">
        <div class="page-title text-center">
            <h3>{{ __('users.create_users') }}</h3>
        </div>

        <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
            <!-- start Input Text Bold -->
            <div class="card w-100">
                <div class="card-body">
                    <section class="section">
                        {{--mechanism form --}}
                        <form action="{{ route('mechanisms.store', $locale) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="type">{{ __('mechanisms.form.label.type') }}</label>
                                        <input type="text" class="form-control" id="type" name="type" value="{{ $mechanisms->type }}" required>
                                        @error("type")
                                        <div>{{ $message }}</div>
                                        @enderror
{{--                                        <div class="form-group mb-3">--}}
{{--                                            {{Form::label('type', __('mechanisms.form.label.type'))}}--}}
{{--                                            {{Form::text('type', old('type'), ['class' => 'form-control', 'id' => 'type', 'required' => 'required'])}}--}}
{{--                                        </div>--}}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
{{--                                        {{ Form::label('icon', __('mechanisms.form.label.icon'))}}--}}
{{--                                        {{ Form::file('icon', ['class' => 'form-control', 'id' => 'icon', 'required' => 'required'])}}--}}
{{--                                    </div>--}}

                                        <label for="icon">{{ __('mechanisms.form.label.icon') }}</label>
                                        <input type="file" class="form-control" id="icon" name="icon" value="{{ $mechanisms->icon }}" required>
                                        @error("icon")
                                        <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md6">
                                    <input class="btn btn-primary" type="submit" name="valider" value="Valider" >
                                    <a href="{{ route('mechanisms.index', $locale)  }}" class="btn btn-secondary">Annuler</a>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
