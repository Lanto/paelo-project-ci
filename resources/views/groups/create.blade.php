@extends('layouts.app-bo')
@section('title', __('groups.create_title'))

@section('content')
    <div class="main-content container-fluid">
        <div class="d-md-flex align-items-center justify-content-between mb-7">
            <div class="mb-4 mb-md-0">
                <h4 class="fs-6 mb-0">{{ __('groups.create_title') }}</h4>
                <p class="mt-2 text-sm text-gray-700">{{ __('groups.create_description') }}</p>
            </div>
            <div class="d-flex align-items-center">
                <a href="{{ route('user-groups.index', ['locale' => app()->getLocale()]) }}"
                    class="btn btn-secondary d-flex align-items-center gap-1">
                    <i class="ti ti-arrow-left fs-4"></i>
                    {{ __('app.back') }}
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('user-groups.store', ['locale' => app()->getLocale()]) }}" method="POST">
                    @csrf

                    <div class="row">
                        <!-- Name Field -->
                        <div class="col-md-12 mb-4">
                            <label for="name" class="form-label required">{{ __('groups.name') }}</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>



                        <!-- Description Field -->
                        <div class="col-12 mb-4">
                            <label for="description" class="form-label">{{ __('groups.description') }}</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        <!-- Matricule_id Field -->
                        <div class="col-12 mb-4">
                            <label for="matricule_ids" class="form-label">{{ __('groups.matricule_ids') }}</label>
                            <input type="text" class="form-control @error('matricule_ids') is-invalid @enderror"
                                id="matricule_ids" name="matricule_ids" value="{{ old('matricule_ids') }}">
                            @error('matricule_ids')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('user-groups.index', ['locale' => app()->getLocale()]) }}"
                                class="btn btn-light">
                                {{ __('app.cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary">
                                {{ __('app.save') }}
                            </button>
                        </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .required:after {
            content: " *";
            color: red;
        }

        .form-label {
            font-weight: 500;
            color: #2c3e50;
        }

        .form-control,
        .form-select {
            border-radius: 6px;
            border: 1px solid #e9ecef;
            padding: 0.5rem 0.75rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.05);
        }

        .btn {
            border-radius: 6px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            font-weight: 600;
            color: #2c3e50;
            background-color: #f8f9fa;
        }

        .table td {
            vertical-align: middle;
        }

        .form-check-input:checked {
            background-color: #4361ee;
            border-color: #4361ee;
        }
    </style>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Initialize DataTable for users
            $('#users-table').DataTable({
                language: {
                    url: "{{ asset('js/datatables/' . app()->getLocale() . '.json') }}"
                },
                pageLength: 10,
                order: [
                    [1, 'asc']
                ],
                columnDefs: [{
                    orderable: false,
                    targets: 0
                }]
            });

            // Select all users functionality
            $('#select-all-users').change(function() {
                $('.user-checkbox').prop('checked', $(this).prop('checked'));
            });

            // Update select all checkbox when individual checkboxes change
            $('.user-checkbox').change(function() {
                if (!$(this).prop('checked')) {
                    $('#select-all-users').prop('checked', false);
                } else {
                    let allChecked = true;
                    $('.user-checkbox').each(function() {
                        if (!$(this).prop('checked')) {
                            allChecked = false;
                            return false;
                        }
                    });
                    $('#select-all-users').prop('checked', allChecked);
                }
            });

            // Company change handler to update users list
            $('#company_id').change(function() {
                let companyId = $(this).val();
                if (companyId) {
                    // You can implement AJAX call here to fetch users for the selected company
                    // For now, we'll just show/hide users based on the company
                    $('#users-table tbody tr').each(function() {
                        let userCompanyId = $(this).data('company-id');
                        $(this).toggle(userCompanyId == companyId);
                    });
                }
            });
        });
    </script>
@endsection
