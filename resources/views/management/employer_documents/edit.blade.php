@extends('layouts.app-bo')

@section('title', __('employer_documents.edit_document'))

@section('content')
<div class="container-fluid main-content">
    <div class="page-title mb-4">
        <div class="row align-items-center">
            <div class="col-12 col-md-6">
                <h3>{{ __('employer_documents.edit_document') }}</h3>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('employer-documents.update', ['locale' => app()->getLocale(), 'id' => $document->id]) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="doc_id" class="form-label required">{{ __('employer_documents.document') }} <span class="text-danger">*</span></label>
                                <select class="form-select @error('doc_id') is-invalid @enderror" name="doc_id" id="doc_id" required>
                                    <option value="">{{ __('employer_documents.select_document') }}</option>
                                    @foreach($documents as $doc)
                                        <option value="{{ $doc->id }}" {{ (old('doc_id', $document->doc_id) == $doc->id) ? 'selected' : '' }}>
                                            {{ $doc->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('doc_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="employer_id" class="form-label required">{{ __('employer_documents.employer') }} <span class="text-danger">*</span></label>
                                <select class="form-select @error('employer_id') is-invalid @enderror" name="employer_id" id="employer_id" required>
                                    <option value="">{{ __('employer_documents.select_employer') }}</option>
                                    @foreach($employers as $employer)
                                        <option value="{{ $employer->id }}" {{ (old('employer_id', $document->employer_id) == $employer->id) ? 'selected' : '' }}>
                                            {{ $employer->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('employer_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="etablissement_id" class="form-label required">{{ __('employer_documents.establishment') }} <span class="text-danger">*</span></label>
                                <select class="form-select @error('etablissement_id') is-invalid @enderror" name="etablissement_id" id="etablissement_id" required>
                                    <option value="">{{ __('employer_documents.select_establishment') }}</option>
                                    @foreach($establishments as $establishment)
                                        <option value="{{ $establishment->id }}" {{ (old('etablissement_id', $document->etablissement_id) == $establishment->id) ? 'selected' : '' }}>
                                            {{ $establishment->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('etablissement_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date" class="form-label required">{{ __('employer_documents.date') }} <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                       name="date" id="date" 
                                       value="{{ old('date', $document->date->format('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="validity" class="form-label required">{{ __('employer_documents.validity') }} <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('validity') is-invalid @enderror" 
                                       name="validity" id="validity" 
                                       value="{{ old('validity', $document->validity->format('Y-m-d')) }}" required>
                                <div class="form-text">{{ __('employer_documents.validity_help') }}</div>
                                @error('validity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="proof" class="form-label">{{ __('employer_documents.proof') }}</label>
                                @if($document->proof)
                                    <div class="mb-2">
                                        <a href="{{ Storage::url($document->proof) }}" target="_blank" class="btn btn-info btn-sm">
                                            <i class="bi bi-file-earmark"></i> {{ __('employer_documents.view_current_proof') }}
                                        </a>
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('proof') is-invalid @enderror" 
                                       name="proof" id="proof" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="ti ti-info-circle"></i> {{ __('employer_documents.accepted_files') }}
                                </small>
                                @error('proof')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if($document->is_approuved)
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i> {{ __('employer_documents.document_approved') }}
                                </div>
                            @endif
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

                    <div class="form-group d-flex justify-content-between mt-4">
                        <a href="{{ route('employer-documents.index', ['locale' => app()->getLocale()]) }}" class="btn btn-info">
                            <i class="bi bi-arrow-left-circle"></i> {{ __('employer_documents.back') }}
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save"></i> {{ __('employer_documents.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('date');
    const validityInput = document.getElementById('validity');
    const dateOrderMessage = {!! json_encode(__('employer_documents.validity_after_date'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!};

    function syncEmployerDocumentDateOrderValidity() {
        if (!dateInput || !validityInput) return;
        dateInput.setCustomValidity('');
        validityInput.setCustomValidity('');
        const d = dateInput.value;
        const v = validityInput.value;
        if (d && v && v <= d) {
            validityInput.setCustomValidity(dateOrderMessage);
        }
    }

    ['change', 'input'].forEach(function(ev) {
        dateInput.addEventListener(ev, syncEmployerDocumentDateOrderValidity);
        validityInput.addEventListener(ev, syncEmployerDocumentDateOrderValidity);
    });
    syncEmployerDocumentDateOrderValidity();
});
</script>
@endpush
@endsection 