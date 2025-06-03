@extends('layouts.app-bo')

@section('title', __('etablissements.edit_establishment'))

@section('content')
<div class="main-content container-fluid">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <a href="{{ route('etablissements.index', ['locale' => app()->getLocale()]) }}" class="btn btn-info">
                        <i class="fas fa-arrow-left"></i> {{ __('app.back') }}
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('etablissements.update', ['locale' => app()->getLocale(), 'id' => $etablissement->id]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="name" class="form-label">{{ __('etablissements.name') }} <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $etablissement->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mt-3">
                    <label for="doc_id" class="form-label">{{ __('etablissements.document') }} <span class="text-danger">*</span></label>
                    <select class="form-control @error('doc_id') is-invalid @enderror" 
                            id="doc_id" name="doc_id" required>
                        <option value="">{{ __('etablissements.select_document') }}</option>
                        @foreach($documents as $document)
                            <option value="{{ $document->id }}" 
                                {{ (old('doc_id', $etablissement->doc_id) == $document->id) ? 'selected' : '' }}>
                                {{ $document->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('doc_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-success">{{ __('etablissements.save') }}</button>
                    <a href="{{ route('etablissements.index', ['locale' => app()->getLocale()]) }}" 
                       class="btn btn-secondary">{{ __('etablissements.cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 