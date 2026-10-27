@extends('layouts.app-bo')

@section('title', __('users.create_competency_one_user'))
@section('content')

<div class="container-fluid main-content">
    <div class="page-title mb-4">
        <div class="row align-items-center">
            <div class="col-12 col-md-6">
                <h3>{{ __('users.create_competency_one_user') }} </h3>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @php
                    $preselectedUserId = old('user_id', $selectedUserId ?? request()->input('userID', request()->input('user_id')));
                    $returnTo = old('return_to', request('return_to'));
                @endphp
                <form id="w0" action="{{ route('competencyuser.store', ['locale' => app()->getLocale()]) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @if($returnTo === 'temporary')
                        <input type="hidden" name="return_to" value="temporary">
                    @endif
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="user_id" class="form-label">{{ __('users.users') }}</label>
                                <select id="user_id" class="form-control select2" name="user_id" required>
                                    <option value="">{{ __('users.username') }}</option>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ (string) $preselectedUserId === (string) $user->id ? 'selected' : '' }}>{{ $user->fname }} {{ $user->lname }} [{{ $user->uid }}]</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="competency_id" class="form-label">{{ __('users.competency') }}</label>
                                <select id="competency_id" class="form-control" name="competency_id" required>
                                    <option value="">{{ __('other.select') }}</option>
                                    @foreach($competencies as $competency)
                                    <option value="{{ $competency->id }}" {{ (string) old('competency_id') === (string) $competency->id ? 'selected' : '' }}>{{ $competency->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="service_id" class="form-label">{{ __('users.service') }}</label>
                                <select id="service_id" class="form-control" name="service_id" required>
                                    <option value="">{{ __('users.sectionservice') }}</option>
                                    @foreach($services as $service)
                                    <option value="{{ $service->id }}" data-competency-id="{{ $service->competency_id }}" {{ (string) old('service_id') === (string) $service->id ? 'selected' : '' }}>{{ $service->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date" class="form-label">{{ __('users.Date_of_issue') }}</label>
                                <input type="date" id="date" class="form-control" name="date" value="{{ old('date') }}" required>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="validity" class="form-label">{{ __('users.Validity_in_years') }}</label>
                                <input type="number" id="validity" class="form-control" name="validity" min="0" value="{{ old('validity', 0) }}" placeholder="0">
                                <small class="form-text text-muted">{{ __('users.validity_lifetime_hint') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="coursePlan" class="form-label">{{ __('users.download_certificate') }}</label>
                                <input type="file" id="coursePlan" class="form-control file-loading" name="coursePlan" accept=".pdf,.docx,.jpg,.jpeg,.png" data-krajee-fileinput="fileinput_4b998240">
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="ti ti-info-circle"></i> {{ __('users.accepted_file_types_competency_card') }}
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input type="checkbox" id="declaration" class="form-check-input" required>
                        <label for="declaration" class="form-check-label">
                            {{ __('users.declaration') }}
                        </label>
                    </div>

                    <div class="form-group d-flex justify-content-between">
                        <a href="{{ $returnTo === 'temporary' ? route('users.index_temporary', app()->getLocale()) : route('competencyuser.list', ['locale' => app()->getLocale()]) }}" class="btn btn-info">
                            <i class="bi bi-arrow-left-circle"></i> {{ __('users.back') }}
                        </a>
                        <button type="submit" class="btn btn-success">{{ __('other.save') }}</button>
                        <a href="{{ route('competencycardrequests.index',['locale' => app()->getLocale()]) }}" class="btn btn-primary">{{ __('users.request') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </section>


</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const preselectedUserId = @json($preselectedUserId ? (string) $preselectedUserId : '');
    if (preselectedUserId && window.jQuery && jQuery.fn.select2) {
        const userSelect = jQuery('#user_id');
        const hasOption = userSelect.find('option').filter(function () {
            return this.value === preselectedUserId;
        }).length > 0;
        if (hasOption) {
            userSelect.val(preselectedUserId).trigger('change');
        }
    }

    const competencySelect = document.getElementById('competency_id');
    const serviceSelect = document.getElementById('service_id');
    if (!competencySelect || !serviceSelect) {
        return;
    }

    const placeholder = serviceSelect.querySelector('option[value=""]');
    const services = Array.from(serviceSelect.querySelectorAll('option[data-competency-id]')).map(function (option) {
        return {
            value: option.value,
            label: option.textContent,
            competencyId: String(option.dataset.competencyId || '')
        };
    });
    const initialServiceId = serviceSelect.value;

    function renderServices(selectedId) {
        const competencyId = String(competencySelect.value || '');
        serviceSelect.innerHTML = '';
        if (placeholder) {
            serviceSelect.appendChild(placeholder.cloneNode(true));
        }

        services.forEach(function (service) {
            if (competencyId === '' || service.competencyId !== competencyId) {
                return;
            }
            const option = document.createElement('option');
            option.value = service.value;
            option.textContent = service.label;
            option.dataset.competencyId = service.competencyId;
            if (selectedId && String(selectedId) === service.value) {
                option.selected = true;
            }
            serviceSelect.appendChild(option);
        });
    }

    renderServices(initialServiceId);

    competencySelect.addEventListener('change', function () {
        renderServices('');
    });
});
</script>
@endsection