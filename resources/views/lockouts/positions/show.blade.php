@extends('layouts.app-bo')
@section('title', __('positions.position_management'))
@section('')
@section('content')
<div class="container">
    <h1 class="mb-4">{{ __('Détails de la position') }}</h1>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                </div>
                <div class="col-md-8">
                    <h2>{{ $position->label_fr }}</h2>
                    <p><strong>{{ __('MCH') }}:</strong> {{ $position->id }}</p>
                    <p><strong>{{ __('positions.form.label.label') }}:</strong> {{ $position->labelFull }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('positions.index', app()->getLocale()) }}" class="btn btn-secondary">{{ __('app.button.back_to_list') }}</a>
        @if(auth()->user()->company->id === $position->company && Auth::user()->is_lockout_resp)
            <a href="{{ route('positions.edit', [app()->getLocale(), $position]) }}" class="btn btn-primary">{{ __('app.button.edit') }}</a>
            <form action="{{ route('positions.destroy', [app()->getLocale(), $position]) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('{{ __('positions.message.confirm.delete') }}')">{{ __('app.button.delete') }}</button>
            </form>
        @endif
    </div>
</div>
@endsection
