@extends('layouts.app-bo')

@section('title', __('etablissements.create_establishment'))

@section('content')
<div class="container-fluid main-content">
    <div class="page-title mb-4">
        <div class="row align-items-center">
            <div class="col-12 col-md-6">
                <h3>{{ __('etablissements.create_establishment') }}</h3>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ route('etablissements.store', ['locale' => app()->getLocale()]) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="doc_id" class="form-label required">{{ __('etablissements.document') }} <span class="text-danger">*</span></label>
                        <select class="form-select @error('doc_id') is-invalid @enderror" name="doc_id" aria-describedby="docHelp">
                            <option value="">{{ __('etablissements.select_document') }}</option>
                            @foreach($documents as $document)
                                <option value="{{ $document->id }}" {{ old('doc_id') == $document->id ? 'selected' : '' }}>
                                    {{ $document->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('doc_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('etablissements.establishment') }} <span class="text-danger">*</span></label>
                        <div class="alert alert-info">
                            {{ __('etablissements.establishment_help') }}
                        </div>
                        
                        <div class="mb-3">
                            <label for="existingEstablishment" class="form-label">{{ __('etablissements.select_existing') }}</label>
                            <select class="form-select @error('existingEstablishment') is-invalid @enderror" 
                                    name="existingEstablishment" id="existingEstablishment" formnovalidate>
                                <option value="">{{ __('etablissements.select_establishment') }}</option>
                                @foreach($existingEtablissements as $etablissement)
                                    <option value="{{ $etablissement->id }}" {{ old('existingEstablishment') == $etablissement->id ? 'selected' : '' }}>
                                        {{ $etablissement->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('existingEstablishment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="newEstablishment" class="form-label">{{ __('etablissements.new_establishment_name') }}</label>
                            <input type="text" class="form-control @error('newEstablishment') is-invalid @enderror" 
                                   name="newEstablishment" id="newEstablishment" 
                                   value="{{ old('newEstablishment') }}" 
                                   placeholder="{{ __('etablissements.new_establishment_name') }}" 
                                   formnovalidate>
                            @error('newEstablishment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group d-flex justify-content-between">
                        <a href="{{ route('etablissements.index', ['locale' => app()->getLocale()]) }}" class="btn btn-info">
                            <i class="bi bi-arrow-left-circle"></i> {{ __('app.back') }}
                        </a>
                        <button type="submit" class="btn btn-success">{{ __('etablissements.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const existingEstablishmentSelect = document.getElementById('existingEstablishment');
        const newEstablishmentInput = document.getElementById('newEstablishment');
        const form = document.querySelector('form');

        // Fonction pour désactiver/activer les champs
        function toggleFields() {
            if (existingEstablishmentSelect.value) {
                newEstablishmentInput.disabled = true;
                newEstablishmentInput.value = '';
            } else {
                newEstablishmentInput.disabled = false;
            }

            if (newEstablishmentInput.value) {
                existingEstablishmentSelect.disabled = true;
                existingEstablishmentSelect.value = '';
            } else {
                existingEstablishmentSelect.disabled = false;
            }
        }

        // Écouter les changements sur les deux champs
        existingEstablishmentSelect.addEventListener('change', toggleFields);
        newEstablishmentInput.addEventListener('input', toggleFields);

        // Validation du formulaire
        form.addEventListener('submit', function(e) {
            if (!existingEstablishmentSelect.value && !newEstablishmentInput.value) {
                e.preventDefault();
                alert('{{ __("etablissements.select_or_enter_establishment") }}');
            }
            if (existingEstablishmentSelect.value && newEstablishmentInput.value) {
                e.preventDefault();
                alert('{{ __("etablissements.cannot_use_both_options") }}');
            }
        });
    });
</script>
@endsection 