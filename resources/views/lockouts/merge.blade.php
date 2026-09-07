@extends('layouts.app-bo')
@section('title', __('app.lockout_management'))
<style>
    .bg-draft {
        background-color: #ff9f89;
    }
    .bg-writed {
        background-color: #ff9f89;
    }
</style>
@section('content')
<div class="main-content container-fluid">
    <div class="page-title text-center">
        <h3>{{ __('app.lockout_management_merge') }}</h3>
    </div>

    <div class="col-md-12 col-lg-12 d-flex align-items-stretch">
        <!-- start Input Text Bold -->
        <div class="card w-100">
                <div class="card-body">
                    <form method="POST" action="{{ route('lockouts.store_merge', [app()->getLocale(), $lockout]) }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="current_lockout" class="form-label">{{ __('lockouts.form.label.current_lockout') }}</label>
                                    <input type="text" class="form-control" id="current_lockout" value="{{ $lockout->code }} - {{ $lockout->title }}" disabled>
                                    <input type="hidden" name="current_lockout_id" value="{{ $lockout->id }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="merge_lockout_id">{{ trans('lockouts.merge.select_lockout') }}</label>
                                    <select name="merge_lockout_id" id="merge_lockout_id" class="form-control @error('merge_lockout_id') is-invalid @enderror" required>
                                        <option value="">{{ trans('lockouts.merge.select_placeholder') }}</option>
                                        @foreach($availableLockouts as $availableLockout)
                                            <option value="{{ $availableLockout->id }}">
                                                {{ $availableLockout->equipment_id }} - {{ $availableLockout->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('merge_lockout_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="created_by" class="form-label">{{ __('lockouts.form.label.created_by') }}</label>
                                    <input type="text" class="form-control" id="created_by" value="{{ auth()->user()->full_name }}" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md6">
                                <input class="btn btn-primary" type="submit" name="valider" value="Valider" >
                                <a href="{{ route('lockouts.index', $locale)  }}" class="btn btn-secondary">Annuler</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
