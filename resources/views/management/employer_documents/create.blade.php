@extends('layouts.app-bo')

@section('title', __('employer_documents.create_document'))

@section('styles')
<style>
    body {
        font-size: 18px !important;
        font-weight: normal;
        font-family: 'Montserrat', sans-serif;
    }
    h2 {
        color: red;
        font-weight: bold;
    }
    input, select {
        height: 55px !important;
        border-radius: 5px !important;
    }
    .select2-selection {
        height: 55px !important;
        border-radius: 5px !important;
    }
    .select2-container--default .select2-selection--multiple {
        height: auto !important;
        min-height: 55px !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #007bff;
        border: none;
        color: white;
        border-radius: 3px;
        padding: 2px 8px;
        margin: 4px;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: white;
        margin-right: 5px;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #fff;
        background: rgba(255,255,255,0.2);
    }
    #create-document-name {
        height: inherit !important;
        margin-right: 10px;
    }
    .file-preview {
        font-size: 12rem;
        text-align: center;
        margin: 20px 0;
    }
    .file-preview i {
        display: block;
    }
    .file-preview .text-primary { color: #007bff; }
    .file-preview .text-success { color: #28a745; }
    .file-preview .text-danger { color: #dc3545; }
    .file-preview .text-warning { color: #ffc107; }
    .file-preview .text-muted { color: #6c757d; }
</style>
@endsection

@section('content')
<div class="container-fluid main-content">
    <div class="page-title mb-4">
        <div class="row align-items-center">
            <div class="col-12 col-md-6">
                <h3>{{ __('employer_documents.create_document') }}</h3>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('employer-documents.store', ['locale' => app()->getLocale()]) }}" enctype="multipart/form-data" id="documentForm">
                    @csrf

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="employer_id" class="form-label required">{{ __('employer_documents.employer') }} <span class="text-danger">*</span></label>
                            @if($connectedEmployer)
                                <input type="hidden" name="employer_id" value="{{ $connectedEmployer }}">
                                <select class="form-select @error('employer_id') is-invalid @enderror" id="employer_id" disabled>
                                    <option value="{{ $connectedEmployer }}" selected>{{ $connectedEmployerName }}</option>
                                </select>
                            @else
                                <select class="form-select @error('employer_id') is-invalid @enderror" id="employer_id" disabled>
                                    <option value="">{{ __('employer_documents.no_employer_select_placeholder') }}</option>
                                </select>
                            @endif
                            @error('employer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="doc_id" class="form-label required">{{ __('employer_documents.document') }} <span class="text-danger">*</span></label>
                            <select class="form-select @error('doc_id') is-invalid @enderror" name="doc_id" id="doc_id" required>
                                <option value="">{{ __('employer_documents.select_document') }}</option>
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
                        <div class="col-md-12 mb-3">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="create-document-name" name="create_document">
                                        <label class="form-check-label" for="create-document-name">
                                            {{ __('employer_documents.create_new_document') }}
                                        </label>
                                    </div>
                                </div>

                                <div id="request" style="display: none;" class="mb-3">
                                    <a href="{{ route('employer-documents.request', ['locale' => app()->getLocale()]) }}" class="btn btn-success">
                                        {{ __('employer_documents.request_new_document') }}
                                    </a>
                                </div>
                            
                        </div>                          
                        <div class="col-md-12 mb-3">                            
                                <label for="etablissement_id" class="form-label required">{{ __('employer_documents.establishment') }} <span class="text-danger">*</span></label>
                                <select class="form-select @error('etablissement_id') is-invalid @enderror" name="etablissement_id" id="etablissement_id" required>
                                    <option value="">{{ __('employer_documents.select_establishment') }}</option>
                                </select>
                                @error('etablissement_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror                        
                        </div>

                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label for="date" class="form-label required">{{ __('employer_documents.date') }} <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                       name="date" id="date" value="{{ old('date') }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-lg-6 mb-3">
                                <label for="validity" class="form-label required">{{ __('employer_documents.validity') }} <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('validity') is-invalid @enderror" 
                                       name="validity" id="validity" value="{{ old('validity') }}" required>
                                {{-- <div class="form-text">{{ __('employer_documents.validity_help') }}</div> --}}
                                @error('validity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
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

                            <div class="col-md-12 mb-3">
                                <label for="proof" class="form-label required">{{ __('employer_documents.proof') }} <span class="text-danger">*</span></label>
                                <input type="file" class="form-control @error('proof') is-invalid @enderror" 
                                       name="proof" id="proof" accept=".pdf,.jpg,.jpeg,.png" required>
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="ti ti-info-circle"></i> {{ __('employer_documents.accepted_files') }}
                                </small>
                                <div id="file-preview" class="file-preview"></div>
                                @error('proof')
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

                    <div class="form-group d-flex justify-content-between mt-4">
                        <a href="{{ route('employer-documents.index', ['locale' => app()->getLocale()]) }}" class="btn btn-info">
                            <i class="bi bi-arrow-left-circle"></i> {{ __('employer_documents.back') }}
                        </a>
                        <button type="submit" class="btn btn-success" @disabled(!$connectedEmployer)>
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
$(document).ready(function() {
    // Initialize Select2 for all dropdowns
    $('#approvers').select2({
        placeholder: "{{ __('employer_documents.select_approvers') }}",
        allowClear: true,
        width: '100%',
        closeOnSelect: false
    });

    $('#etablissement_id').select2({
        placeholder: "{{ __('employer_documents.select_establishment') }}",
        allowClear: true,
        width: '100%'
    });

    $('#doc_id').select2({
        placeholder: "{{ __('employer_documents.select_document') }}",
        allowClear: true,
        width: '100%'
    });

    // Dates : pas de min/max ni de valeur imposée — l'utilisateur peut tout corriger à la main.
    // Contrôle cohérence au submit (comme le serveur after:date) via setCustomValidity uniquement.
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

    // Document creation checkbox
    const createDocCheckbox = document.getElementById('create-document-name');
    const requestDiv = document.getElementById('request');
    const docSelect = $('#doc_id');

    if (createDocCheckbox) {
        createDocCheckbox.addEventListener('change', function() {
            requestDiv.style.display = this.checked ? 'block' : 'none';
            docSelect.prop('disabled', this.checked);
        });

        docSelect.on('change', function() {
            createDocCheckbox.disabled = !!this.value;
        });
    }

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

    // Dependent dropdown for establishments
    $('#doc_id').on('change', function() {
        const docId = $(this).val();
        const etablissementSelect = $('#etablissement_id');
        const locale = "{{ app()->getLocale() }}";
        
        console.log('Document changed:', docId);
        
        // Clear and disable the establishments dropdown
        etablissementSelect.empty().prop('disabled', true);
        etablissementSelect.append(new Option("{{ __('employer_documents.select_establishment') }}", "", true, true));
        
        if (docId) {
            // Show loading state
            etablissementSelect.select2({
                placeholder: "{{ __('employer_documents.loading_establishments') }}",
                disabled: true
            });

            console.log('Fetching establishments for document:', docId);

            // Fetch establishments using the new route
            $.ajax({
                url: `/${locale}/api/documents/${docId}/establishments`,
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    console.log('Received establishments:', data);
                    
                    etablissementSelect.empty();
                    etablissementSelect.append(new Option("{{ __('employer_documents.select_establishment') }}", "", true, true));
                    
                    if (Array.isArray(data) && data.length > 0) {
                        data.forEach(function(etablissement) {
                            etablissementSelect.append(new Option(etablissement.name, etablissement.id));
                        });
                    } else {
                        console.log('No establishments found');
                        etablissementSelect.append(new Option("{{ __('employer_documents.no_establishments_found') }}", "", true, true));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching establishments:', {
                        status: status,
                        error: error,
                        response: xhr.responseText,
                        url: this.url
                    });
                    
                    etablissementSelect.empty();
                    etablissementSelect.append(new Option("{{ __('employer_documents.error_loading_establishments') }}", "", true, true));
                },
                complete: function() {
                    etablissementSelect.prop('disabled', false);
                    etablissementSelect.select2({
                        placeholder: "{{ __('employer_documents.select_establishment') }}",
                        allowClear: true,
                        width: '100%'
                    });
                }
            });
        } else {
            console.log('No document selected');
            etablissementSelect.prop('disabled', false);
            etablissementSelect.select2({
                placeholder: "{{ __('employer_documents.select_establishment') }}",
                allowClear: true,
                width: '100%'
            });
        }
    });

    // Initialize establishments if doc_id is pre-selected
    if ($('#doc_id').val()) {
        console.log('Initializing with pre-selected document:', $('#doc_id').val());
        $('#doc_id').trigger('change');
    }
});
</script>
@endpush
@endsection 