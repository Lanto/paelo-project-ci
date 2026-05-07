@extends('layouts.app-bo')
@section('title', __('users.competency_card') )
@section('content')


<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>{{ __('users.competency_card') }}</h3>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <a class="btn btn-outline-success" href="#" data-bs-toggle="modal" data-bs-target="#createLocationModal">{{ __('users.competency_card_request') }}</a>
            </div>
            <div class="card-body">
                <!-- Pending Approval Cards -->
                <h4 class="mb-3">{{ __('users.pending_approval') }}</h4>
                <div class="table-responsive">
                    <table id="pending_cards" class="table table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th style="display: none;">#</th>
                                <th>{{ __('users.training_service') }}</th>
                                <th>{{ __('users.competency') }}</th>
                                <th>{{ __('users.approuved') }}</th>
                                <th>{{ __('users.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pending_competency_cards as $competency)
                                @if(!$competency->approved)
                                <tr>
                                    <td style="display: none;">{{ $competency->id }}</td>
                                    <td>{{ $competency->training_service }}</td>
                                    <td>{{ $competency->competency_name }}</td>
                                    <td>
                                        @if($competency->approved)
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="green" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="red" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                                <line x1="6" y1="6" x2="18" y2="18"></line>
                                            </svg>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-location" role="location" aria-label="Company Actions">
                                            <a href="javascript:void(0)" class="btn icon btn-warning" data-bs-toggle-tooltip="{{ __('title.edit') }}" data-bs-toggle="modal" data-bs-target="#edit-location-modal-{{ $competency->id }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                    <path d="M20.71 7.04l-3.75-3.75c-.78-.78-2.05-.78-2.83 0L2.29 16.29c-.39.39-.6.91-.6 1.46v4.25c0 .41.34.75.75.75h4.25c.55 0 1.07-.21 1.46-.6L20.71 9.87c.39-.39.6-.91.6-1.46v-4.25c0-.41-.34-.75-.75-.75zm-13.16 12.52l-1.85.62.62-1.85 9.33-9.33 1.23 1.23-9.33 9.33z" />
                                                </svg>
                                            </a>&nbsp;
                                            <form action="{{ route('competencycardrequests.destroy', ['locale' => app()->getLocale(), 'id' => $competency->id]) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn icon btn-danger" data-bs-toggle-tooltip="{{ __('title.delete') }}" onclick="return confirm('Are you sure you want to delete this item?');">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                        <path d="M19 5h-4.2l-.8-1H9.97l-.8 1H5v2h14V5zm-3 12H8l-.6-7.6h10.3L16 17zm-2.25-8.75c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25zm-3.5 0c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25zm6.5 0c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25z" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Approved Cards -->
                <h4 class="mb-3 mt-4">{{ __('users.approved_cards') }}</h4>
                <div class="table-responsive">
                    <table id="approved_cards" class="table table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('users.training_service') }}</th>
                                <th>{{ __('users.competency') }}</th>
                                <th>{{ __('users.approuved') }}</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($approved_competency_cards as $competency)
                                @if($competency->approved)
                                <tr>
                                    <td>{{ $competency->id }}</td>
                                    <td>{{ $competency->training_service }}</td>
                                    <td>{{ $competency->competency_name }}</td>
                                    <td>
                                        @if($competency->approved)
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="green" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="red" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                                <line x1="6" y1="6" x2="18" y2="18"></line>
                                            </svg>
                                        @endif
                                    </td>
                                    
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Create Location Modal -->
<div class="modal fade text-left" id="createLocationModal" tabindex="-1" role="dialog" aria-labelledby="createLocationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title white" id="createLocationModalLabel">
                    {{ __('users.create_competency') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="create_competency_form" action="{{ route('competencycardrequests.store',app()->getLocale()) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="competency_name" class="form-label">{{ __('users.competency_name') }}</label>
                        <input type="text" name="competency_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="training_service" class="form-label">{{ __('users.training_service') }}</label>
                        <input type="text" name="training_service" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        
                            <div class="form-group">
                                <label for="coursePlan" class="form-label">{{ __('users.download_certificate') }}</label>
                                <input type="file" id="coursePlan" class="form-control file-loading" name="coursePlan">
                                <small class="text-muted">{{ __('users.accepted_file_types_competency_card') }}</small>
                            </div>
                        
                    </div>
                    <div class="mb-3">
                        <label for="approved_by" class="form-label">{{ __('users.approved_by') }}</label>
                        <select id="approved_by" class="form-control select2" name="approved_by[]" multiple required>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} [{{ $user->username }}]</option>
                            @endforeach
                        </select>
                        
                    </div>
                    <!-- Champ caché pour approuver -->
                    <input type="hidden" id="approved" name="approved" value="0">

                    <!-- Ajout de la case à cocher de confirmation -->
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="confirmation_checkbox" required>
                            <label class="form-check-label" for="confirmation_checkbox">
                                <span class="text-danger">*</span> {{ __('users.confirmation_message') }}
                            </label>
                        </div>
                        <small class="text-muted">{{ __('users.confirmation_warning') }}</small>
                    </div>

                    <button type="submit" class="btn btn-primary" id="submit_button" disabled>{{ __('other.save') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>


@foreach($competencies as $competency)
<!-- Edit Location Modal -->
<div class="modal fade" id="edit-location-modal-{{ $competency->id }}" tabindex="-1" role="dialog" aria-labelledby="editLocationModalLabel-{{ $competency->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title white" id="editLocationModalLabel-{{ $competency->id }}">
                    {{ __('users.update_competency_card') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('competencycardrequests.update', ['locale' => app()->getLocale(), 'id' => $competency->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="approved" value="1">
                    <input type="hidden" name="approved_by" value="{{ auth()->id() }}">
                    <div class="mb-3">
                        <label for="competency_name_{{ $competency->id }}" class="form-label">{{ __('users.competency_name') }}</label>
                        <input type="text" id="competency_name_{{ $competency->id }}" name="competency_name" class="form-control" value="{{ $competency->competency_name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="training_service_{{ $competency->id }}" class="form-label">{{ __('users.training_service') }}</label>
                        <input type="text" id="training_service_{{ $competency->id }}" name="training_service" class="form-control" value="{{ $competency->training_service }}" required>
                    </div>
                    <div class="mb-3">                        
                            <div class="form-group">
                                <label> Curriculum</label> 
                                @if($competency->curriculum)
                                <div class="d-flex gap-2">                                   
                                    <a href="{{ route('competencycardrequests.view', ['locale' => app()->getLocale(), 'id' => $competency->id]) }}" target="_blank">
                                        {{$competency->curriculum}}
                                    </a>
                                    <a href="{{ route('competencycardrequests.download', ['locale' => app()->getLocale(), 'id' => $competency->id]) }}" class="btn btn-sm btn-success">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                            <path fill-rule="evenodd" d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                                        </svg>
                                    </a>
                                </div>
                                @endif
                            </div>
                    </div>

                    <!-- Ajout de la case à cocher de confirmation -->
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input confirmation-checkbox" type="checkbox" id="confirmation_checkbox_{{ $competency->id }}" required>
                            <label class="form-check-label" for="confirmation_checkbox_{{ $competency->id }}">
                            <span class="text-danger">*</span> {{ __('users.confirmation_message') }}</label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success update-button" id="update_button_{{ $competency->id }}" disabled>{{ __('other.save') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
<script>
    function checkApproved() {
        var approvedBy = document.getElementById('approved_by').selectedOptions.length;
        var approvedField = document.getElementById('approved');
        
        if (approvedBy) {
            approvedField.value = 1; // Si une valeur est sélectionnée, approuvé
        } else {
            approvedField.value = 0; // Sinon, non approuvé
        }
    }

    function toggleCreateSubmitButton() {
        const createForm = document.getElementById('create_competency_form');
        const createSubmitButton = document.getElementById('submit_button');

        if (!createForm || !createSubmitButton) {
            return;
        }

        createSubmitButton.disabled = !createForm.checkValidity();
    }

    // Script pour gérer les cases à cocher de confirmation
    document.addEventListener('DOMContentLoaded', function() {
        const createApproverSelect = document.getElementById('approved_by');
        const createForm = document.getElementById('create_competency_form');
        const createRequiredInputs = document.querySelectorAll('#create_competency_form input[required], #create_competency_form select[required], #create_competency_form textarea[required]');
        const createModal = $('#createLocationModal');

        if (createApproverSelect && typeof $ !== 'undefined' && $.fn.select2) {
            $('#approved_by').select2({
                width: '100%',
                dropdownParent: createModal,
                placeholder: "{{ __('users.username') }}",
                allowClear: true
            });
        }

        if (createApproverSelect) {
            createApproverSelect.addEventListener('change', checkApproved);
            checkApproved();
        }

        if (createForm) {
            createForm.addEventListener('submit', function(event) {
                if (!createForm.checkValidity()) {
                    event.preventDefault();
                }
            });
        }

        createRequiredInputs.forEach(input => {
            input.addEventListener('input', toggleCreateSubmitButton);
            input.addEventListener('change', toggleCreateSubmitButton);
        });

        toggleCreateSubmitButton();

        // Sélectionner toutes les cases à cocher de confirmation
        const checkboxes = document.querySelectorAll('.confirmation-checkbox');
        
        checkboxes.forEach(checkbox => {
            const competencyId = checkbox.id.split('_').pop();
            const updateButton = document.getElementById(`update_button_${competencyId}`);
            
            checkbox.addEventListener('change', function() {
                updateButton.disabled = !this.checked;
            });
        });
    });
</script>
@endsection