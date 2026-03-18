@extends('layouts.app-bo')
@section('title', __('groups.edit_title'))

@section('content')
    <style>
        /* General page styles */
        .main-content {
            padding: 2rem;
        }

        /* Header styles */
        .fs-6 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2c3e50;
        }

        /* Card styles */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            padding: 1rem 1.5rem;
            border-radius: 12px 12px 0 0;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Form styles */
        .form-label {
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .form-control,
        .form-select {
            border: 1px solid #e9ecef;
            border-radius: 6px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.15);
        }

        .required:after {
            content: " *";
            color: #dc3545;
        }

        /* Button styles */
        .btn {
            border-radius: 6px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background-color: #4361ee;
            border-color: #4361ee;
        }

        .btn-success {
            background-color: #2ea44f;
            border-color: #2ea44f;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        /* User list styles */
        .user-list {
            max-height: 400px;
            overflow-y: auto;
            padding: 1rem;
            border: 1px solid #e9ecef;
            border-radius: 6px;
            background-color: #fff;
        }

        .user-list::-webkit-scrollbar {
            width: 8px;
        }

        .user-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .user-list::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        .user-list::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Checkbox styles */
        .form-check {
            padding: 0.75rem 1rem;
            border-radius: 6px;
            transition: all 0.2s ease;
            margin-bottom: 0.5rem;
            position: relative;
            cursor: pointer;
        }

        .form-check:hover {
            background-color: #f8f9fa;
        }

        .form-check-input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        .form-check-label {
            position: relative;
            padding-left: 2rem;
            cursor: pointer;
            user-select: none;
            margin-bottom: 0;
            font-size: 0.95rem;
            color: #2c3e50;
        }

        .form-check-label::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            border: 2px solid #dee2e6;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .form-check-input:checked+.form-check-label::before {
            background-color: #4361ee;
            border-color: #4361ee;
        }

        .form-check-input:checked+.form-check-label::after {
            content: '✓';
            position: absolute;
            left: 5px;
            top: 50%;
            transform: translateY(-50%);
            color: white;
            font-size: 12px;
        }

        /* Filter section styles */
        .filter-section {
            background-color: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        .filter-section .form-label {
            font-size: 0.9rem;
            color: #6c757d;
        }

        /* Search section styles */
        .search-section {
            margin-bottom: 2rem;
        }

        .input-group {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .input-group .form-control {
            border-right: none;
        }

        .input-group .btn {
            border-left: none;
        }

        /* Alert styles */
        .alert {
            border: none;
            border-radius: 8px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>

    <div class="main-content container-fluid">
        <div class="d-md-flex align-items-center justify-content-between mb-7">
            <div class="mb-4 mb-md-0">
                <h4 class="fs-6 mb-0">{{ __('groups.edit_title') }}</h4>
                <p class="mt-2 text-sm text-gray-700">{{ __('groups.edit_description') }}</p>
            </div>
            <div class="d-flex align-items-center">
                <a href="{{ route('user-groups.index', ['locale' => app()->getLocale()]) }}"
                    class="btn btn-secondary d-flex align-items-center gap-1">
                    <i class="ti ti-arrow-left fs-4"></i>
                    {{ __('groups.back') }}
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-center">
                    <i class="ti ti-check-circle fs-4 me-2"></i>
                    <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-center">
                    <i class="ti ti-alert-circle fs-4 me-2"></i>
                    <div>{{ session('error') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('user-groups.update', ['locale' => app()->getLocale(), 'id' => $group->id]) }}"
            method="POST">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('groups.basic_info') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label for="name" class="form-label required">{{ __('groups.name') }}</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" value="{{ old('name', $group->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-4">
                            <label for="description" class="form-label">{{ __('groups.description') }}</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                rows="3">{{ old('description', $group->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Matricule_id Field -->
                        <div class="col-12">
                            <label for="matricule_ids" class="form-label">{{ __('groups.matricule_ids') }}</label>
                            <input type="text" class="form-control @error('matricule_ids') is-invalid @enderror"
                                id="matricule_ids" name="matricule_ids" value="{{ old('matricule_ids') }}">
                            @error('matricule_ids')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('groups.filters') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="department" class="form-label">{{ __('groups.department') }}</label>
                            <select class="form-select" id="department" name="department"
                                onchange="updateUrl('department', this.value)">
                                <option value="">{{ __('groups.select') }}</option>
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}"
                                        {{ request('department') == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="subdepartment" class="form-label">{{ __('groups.subdepartment') }}</label>
                            <select class="form-select" id="subdepartment" name="subdepartment"
                                onchange="updateUrl('subdepartment', this.value)">
                                <option value="">{{ __('groups.select') }}</option>
                                @foreach ($subdepartments as $subdept)
                                    <option value="{{ $subdept->id }}"
                                        {{ request('subdepartment') == $subdept->id ? 'selected' : '' }}>
                                        {{ $subdept->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="location" class="form-label">{{ __('groups.location') }}</label>
                            <select class="form-select" id="location" name="location"
                                onchange="updateUrl('location', this.value)">
                                <option value="">{{ __('groups.select') }}</option>
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}"
                                        {{ request('location') == $loc->id ? 'selected' : '' }}>
                                        {{ $loc->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" class="form-control" id="search" name="search"
                                    placeholder="{{ __('groups.search_placeholder') }}" value="{{ request('search') }}">
                                <button type="button" class="btn btn-primary" onclick="handleSearch('search')">
                                    <i class="ti ti-search me-1"></i>
                                    {{ __('groups.search') }}
                                </button>
                                <button type="button" class="btn btn-success" onclick="handleSearch('reset')">
                                    <i class="ti ti-refresh me-1"></i>
                                    {{ __('groups.show_all') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('groups.user_management') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="select-all-available">
                                        <label class="form-check-label" for="select-all-available">
                                            {{ __('groups.available_users') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <div class="user-list" id="available-users">
                                        @forelse($availableUsers as $user)
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input user-checkbox"
                                                    id="available-user-{{ $user->id }}" value="{{ $user->id }}"
                                                    name="available_users[]">
                                                <label class="form-check-label" for="available-user-{{ $user->id }}">
                                                    <i class="ti ti-user me-2"></i>
                                                    {{ $user->lname }} {{ $user->fname }}
                                                </label>
                                            </div>
                                        @empty
                                            <div class="text-center text-muted py-3">
                                                {{ __('groups.no_users') }}
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2 d-flex flex-column justify-content-center align-items-center">
                            <button type="button" class="btn btn-success mb-2 w-100"
                                onclick="moveUsers('available-users', 'group-users')">
                                <i class="ti ti-arrow-right me-1"></i>
                                {{ __('groups.add') }}
                            </button>
                            <button type="button" class="btn btn-danger w-100"
                                onclick="moveUsers('group-users', 'available-users')">
                                <i class="ti ti-arrow-left me-1"></i>
                                {{ __('groups.remove') }}
                            </button>
                        </div>

                        <div class="col-md-5">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">{{ __('groups.group_users') }}</h6>
                                </div>
                                <div class="card-body p-0">
                                    <div class="user-list" id="group-users">
                                        @forelse($group->users as $user)
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input user-checkbox"
                                                    id="group-user-{{ $user->id }}" value="{{ $user->id }}"
                                                    name="users[]" checked>
                                                <label class="form-check-label" for="group-user-{{ $user->id }}">
                                                    <i class="ti ti-user me-2"></i>
                                                    {{ $user->lname }} {{ $user->fname }}
                                                </label>
                                            </div>
                                        @empty
                                            <div class="text-center text-muted py-3">
                                                {{ __('groups.no_users') }}
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 text-center">
                            <a href="{{ route('user-groups.index', ['locale' => app()->getLocale()]) }}"
                                class="btn btn-light me-2">
                                <i class="ti ti-x me-1"></i>
                                {{ __('groups.cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i>
                                {{ __('groups.save') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection

@section('scripts')
    <script>
        function updateUrl(param, value) {
            const url = new URL(window.location.href);
            if (value) {
                url.searchParams.set(param, value);
            } else {
                url.searchParams.delete(param);
            }
            window.location.href = url.toString();
        }

        function handleSearch(action) {
            const url = new URL(window.location.href);
            if (action === 'search') {
                const searchValue = document.getElementById('search').value;
                url.searchParams.set('search', searchValue);
            } else {
                url.searchParams.delete('search');
                url.searchParams.delete('department');
                url.searchParams.delete('subdepartment');
                url.searchParams.delete('location');
                document.getElementById('search').value = '';
                document.getElementById('department').value = '';
                document.getElementById('subdepartment').value = '';
                document.getElementById('location').value = '';
            }
            window.location.href = url.toString();
        }

        function moveUsers(fromId, toId) {
            const fromContainer = document.getElementById(fromId);
            const toContainer = document.getElementById(toId);
            const checkboxes = fromContainer.querySelectorAll('input[type="checkbox"]:checked');

            if (checkboxes.length === 0) {
                return;
            }

            checkboxes.forEach(checkbox => {
                const div = checkbox.closest('.form-check');
                const newDiv = div.cloneNode(true);
                const newCheckbox = newDiv.querySelector('input[type="checkbox"]');

                if (toId === 'group-users') {
                    newCheckbox.id = 'group-user-' + checkbox.value;
                    newCheckbox.name = 'users[]';
                    newCheckbox.checked = true;
                } else {
                    newCheckbox.id = 'available-user-' + checkbox.value;
                    newCheckbox.name = 'available_users[]';
                    newCheckbox.checked = false;
                }

                const label = newDiv.querySelector('label');
                label.htmlFor = newCheckbox.id;

                const existingCheckbox = toContainer.querySelector(`input[value="${checkbox.value}"]`);
                if (!existingCheckbox) {
                    toContainer.appendChild(newDiv);
                }

                div.remove();
            });

            // Mettre à jour les messages "aucun utilisateur"
            updateEmptyMessages();
        }

        function updateEmptyMessages() {
            const containers = ['available-users', 'group-users'];
            containers.forEach(containerId => {
                const container = document.getElementById(containerId);
                const hasUsers = container.querySelectorAll('.form-check').length > 0;
                const emptyMessage = container.querySelector('.text-muted');

                if (!hasUsers && !emptyMessage) {
                    const message = document.createElement('div');
                    message.className = 'text-center text-muted py-3';
                    message.textContent = '{{ __('groups.no_users') }}';
                    container.appendChild(message);
                } else if (hasUsers && emptyMessage) {
                    emptyMessage.remove();
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Select all available users
            document.getElementById('select-all-available').addEventListener('change', function() {
                const availableUsers = document.getElementById('available-users');
                const checkboxes = availableUsers.querySelectorAll('input[type="checkbox"]');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });

            // Gérer le changement d'état des cases à cocher
            document.querySelectorAll('.form-check-input').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const label = this.nextElementSibling;
                    if (this.checked) {
                        label.classList.add('checked');
                    } else {
                        label.classList.remove('checked');
                    }
                });
            });

            // S'assurer que tous les utilisateurs du groupe sont sélectionnés avant la soumission
            document.querySelector('form').addEventListener('submit', function(e) {
                e.preventDefault();

                const groupUsers = document.getElementById('group-users');
                const checkboxes = groupUsers.querySelectorAll('input[type="checkbox"]');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = true;
                });

                const availableUsers = document.getElementById('available-users');
                const availableCheckboxes = availableUsers.querySelectorAll('input[type="checkbox"]');
                availableCheckboxes.forEach(checkbox => {
                    checkbox.checked = false;
                });

                setTimeout(() => {
                    this.submit();
                }, 100);
            });

            // Initialize select2 for better UX
            if (typeof $.fn.select2 !== 'undefined') {
                $('#department, #subdepartment, #location').select2({
                    placeholder: "{{ __('groups.select') }}",
                    allowClear: true,
                    width: '100%'
                });
            }

            // Initialiser les messages "aucun utilisateur"
            updateEmptyMessages();
        });
    </script>
@endsection
