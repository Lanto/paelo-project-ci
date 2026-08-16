@extends('layouts.app-bo')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">{{ __('employer_documents.request_new_document') }}</h4>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('employer-documents.store-request', ['locale' => app()->getLocale()]) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Employer Selection -->
                            <div class="col-md-6 mb-3">
                                <label for="employer_id" class="form-label">{{ __('employer_documents.employer') }} *</label>
                                <select name="employer_id" id="employer_id" class="form-select @error('employer_id') is-invalid @enderror" required>
                                    <option value="">{{ __('employer_documents.select_employer') }}</option>
                                    @foreach($employers as $employer)
                                        <option value="{{ $employer->id }}" {{ old('employer_id') == $employer->id ? 'selected' : '' }}>
                                            {{ $employer->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('employer_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- New Document Name -->
                            <div class="col-md-6 mb-3">
                                <label for="new_document_name" class="form-label">{{ __('employer_documents.new_document_name') }} *</label>
                                <input type="text" class="form-control @error('new_document_name') is-invalid @enderror" 
                                    id="new_document_name" name="new_document_name" value="{{ old('new_document_name') }}" required>
                                @error('new_document_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- New Establishment Name -->
                            <div class="col-md-6 mb-3">
                                <label for="new_establishment_name" class="form-label">{{ __('employer_documents.new_establishment_name') }} *</label>
                                <input type="text" class="form-control @error('new_establishment_name') is-invalid @enderror" 
                                    id="new_establishment_name" name="new_establishment_name" value="{{ old('new_establishment_name') }}" required>
                                @error('new_establishment_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Date -->
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label">{{ __('employer_documents.date') }} *</label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                    id="date" name="date" value="{{ old('date') }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Validity -->
                            <div class="col-md-6 mb-3">
                                <label for="validity" class="form-label">{{ __('employer_documents.validity') }} *</label>
                                <input type="date" class="form-control @error('validity') is-invalid @enderror" 
                                    id="validity" name="validity" value="{{ old('validity') }}" required>
                                @error('validity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Proof File -->
                            <div class="col-md-6 mb-3">
                                <label for="proof" class="form-label required">{{ __('employer_documents.proof') }} <span class="text-danger">*</span></label>
                                <input type="file" class="form-control @error('proof') is-invalid @enderror" 
                                    id="proof" name="proof" accept=".pdf,.jpg,.jpeg,.png" required>
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="ti ti-info-circle"></i> {{ __('employer_documents.accepted_files') }}
                                </small>
                                <div id="file-preview" class="file-preview"></div>
                                @error('proof')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Approvers -->
                            <div class="col-md-12 mb-3">
                                <label for="approvers" class="form-label">{{ __('app.approval_responsible') }}</label>
                                <select multiple class="form-select @error('approvers') is-invalid @enderror" name="approvers[]" id="approvers">
                                    @foreach($approvers as $approver)
                                        <option value="{{ $approver->id }}" {{ in_array($approver->id, old('approvers', [])) ? 'selected' : '' }}>
                                            {{ $approver->fname }} {{ $approver->lname }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">{{ __('employer_documents.approval_request_note') }}</small>
                                @error('approvers')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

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
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize Select2 for approvers
    $('#approvers').select2({
        placeholder: "{{ __('employer_documents.select_approvers') }}",
        allowClear: true,
        width: '100%',
        closeOnSelect: false
    });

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

    // File preview
    const proofInput = document.getElementById('proof');
    const filePreview = document.getElementById('file-preview');

    proofInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const ext = file.name.split('.').pop().toLowerCase();
            let icon = '';
            
            switch(ext) {
                case 'docx':
                case 'doc':
                    icon = '<i class="fas fa-file-word text-primary"></i>';
                    break;
                case 'xlsx':
                case 'xls':
                    icon = '<i class="fas fa-file-excel text-success"></i>';
                    break;
                case 'pptx':
                case 'ppt':
                    icon = '<i class="fas fa-file-powerpoint text-danger"></i>';
                    break;
                case 'jpg':
                case 'png':
                    icon = '<i class="fas fa-file-image text-warning"></i>';
                    break;
                case 'pdf':
                    icon = '<i class="fas fa-file-pdf text-danger"></i>';
                    break;
                case 'zip':
                    icon = '<i class="fas fa-file-archive text-muted"></i>';
                    break;
                default:
                    icon = '<i class="fas fa-file text-muted"></i>';
            }
            
            filePreview.innerHTML = icon;
        } else {
            filePreview.innerHTML = '';
        }
    });
});
</script>
@endpush
@endsection 