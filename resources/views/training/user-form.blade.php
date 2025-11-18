@extends('layouts.app-bo')
@section('title', $form->name)
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header text-bg-primary">
                <div class="row">
                    <div class="col-md-9">
                        <h4 class="mb-0 text-white">{{ $form->name }}</h4>
                    </div>
                    <div class="col-md-3 text-end gap-6">
                        @if ($assigned_training)
                        <a href="{{ route('presentiel.view', [$locale, $assigned_training->presentiel_id]) }}" class="btn btn-secondary align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                        @elseif (isset($user_form) && $user_form)
                        <a href="{{ route('train-user.index', [$locale, $user_form->category_id]) }}" class="btn btn-secondary align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                        @else
                        <a href="{{ url()->previous() }}" class="btn btn-secondary align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                        @endif
                        @if ($is_view && $user_form->completed)
                        <a href="{{ route('user-form.print', [$locale, $user_form->id]) }}" target="_blank" class="btn btn-success align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-printer fs-4"></i>
                            {{ __("app.print") }}
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if (!$is_view)
                @php
                if (isset($fill)) $route = route('user-form.store-fill', $locale);
                else if (isset($assigned_training) && $assigned_training) $route = route('user-form.store-presentiel', $locale);
                else $route = route('user-form.store-fill', $locale);
                @endphp
                <form action="{{ $route }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    @csrf
                    @if (isset($assigned_training))
                    <input type="hidden" name="assigned_training_id" value="{{ $assigned_training->id ?? '' }}" />
                    @endif
                    <input type="hidden" name="user_form_id" value="{{ isset($user_form) ? $user_form->id : '' }}" />
                    @if (isset($fill))
                    <input type="hidden" name="form_id" value="{{ $form->id ?? '' }}" />
                    @endif
                    @if ($assigned_training)
                    <div class="col-md-12">
                        <div class="form-floating mb-3 select2-auto-height">
                            <select class="form-select" name="user_id" disabled>
                                <option value=""></option>
                                @foreach ($trainees as $trainee)
                                @php $selected = $assigned_training->user->id == $trainee->id ? 'selected' : ''; @endphp;
                                <option value="{{ $trainee->id }}" {{ $selected }}>[{{ $trainee->ref }}] {{ $trainee->fname }} {{ $trainee->lname }}</option>
                                @endforeach
                            </select>
                            <label for="trainer_id">{{ __('app.trainee') }}</label>
                        </div>
                    </div>
                    <hr />
                    @endif
                    @endif
                    @foreach ($form_fields as $i => $form_field)
                    @if (!(isset($user_form) && $user_form && $is_view && $form_field->type == 19))
                    @include('lib.form-field')
                    @endif
                    @endforeach
                    @if (!$is_view)
                    <div class="form-actions">
                        <div class="card-body border-top text-center">
                            @if (isset($fill) || $form->is_supervisor)
                            <button type="submit" class="btn btn-primary m-3" onclick="save_signature();save_signature_i();save_signature_s();">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.save_the_form_as_it_is') }}
                            </button>
                            <button type="submit" class="btn btn-success m-3" name="is_submitted" value="1" onclick="save_signature();save_signature_i();save_signature_s();">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.submit_form') }}
                            </button>
                            @else
                            <button type="submit" class="btn btn-primary m-3" name="is_submitted" value="1" onclick="save_signature();save_signature_i();save_signature_s();">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.save_form') }}
                            </button>
                            @endif
                        </div>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </section>
</div>

@endsection