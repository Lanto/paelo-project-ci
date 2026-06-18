@extends('layouts.app-bo')
@section('title', __('users.company'))
@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header text-end">
                <div class="row">
                    <div class="col-md-6 page-title text-start">
                        <h3>{{ __('users.company') }}</h3>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-danger me-2" data-bs-toggle="modal" data-bs-target="#disableCompaniesModal">
                            <i class="ti ti-alert-triangle fs-4"></i>
                            {{ __('company.enable_maintenance_all') }}
                        </button>
                        @if($is_maintenance_active)
                        <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#reactivateCompaniesModal">
                            <i class="ti ti-power fs-4"></i>
                            {{ __('company.disable_maintenance_all') }}
                        </button>
                        @endif
                        <a class="btn btn-warning me-2" href="#" data-bs-toggle="modal" data-bs-target="#primary-header-modal-parent">
                            <i class="ti ti-circle-plus fs-4"></i>
                            {{ __('company.create_companies_parent') }}
                        </a>
                        <a class="btn btn-info ms-2" href="#" data-bs-toggle="modal" data-bs-target="#primary-header-modal">
                            <i class="ti ti-plus fs-4"></i>
                            {{ __('company.create_companies') }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table id="default_order" class="table table-striped table-bordered display text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>{{ __('other.company_name') }}</th>
                            <th>{{ __('users.team') }}</th>
                            <th>{{ __('users.firstlogo') }}</th>
                            <th>{{ __('users.secondelogo') }}</th>
                            <th>{{ __('users.max_user_number') }}</th>
                            <th>{{ __('auth.login_code') }}</th>
                            <th>{{ __('users.licence_type') }}</th>
                            <!--<th>{{ __('users.display') }}</th>!-->
                            <th>{{ __('users.disabled') }}</th>
                            <!-- <th>Stripe customer id</th>-->
                            <th>{{ __('app.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($companies as $company)
                        <tr>
                            <td>{{ $company->id }}</td>
                            <td>{{ $company->name }}</td>
                            <td>{{ $company->GroupsCompany->name ?? 'N/A' }}</td>
                            <td>
                                @if ($company->logo)
                                <img src="{{ asset('storage/' . $company->logo) }}" alt="Logo" width="50" height="50">
                                @endif
                            </td>
                            <td>
                                @if ($company->logo2)
                                <img src="{{ asset('storage/' . $company->logo2) }}" alt="Logo" width="50" height="50">
                                @endif
                            </td>
                            <td>{{ $company->max_users }}</td>
                            <td>{{ $company->login_code }}</td>
                            <td>
                                @if ($company->license_type )
                                TMDB
                                @else
                                LMS
                                @endif
                            </td>
                            <!--
                            <td class="text-center">
                                @if ($company->display)
                                <i class="ti ti-check fs-6 text-success"></i>
                                @else
                                <i class="ti ti-circle-x fs-6 text-danger"></i>
                                @endif
                            </td>!-->
                            <td class="text-center">
                                @if ($company->disabled)
                                <i class="ti ti-check fs-6 text-success"></i>
                                @else
                                <i class="ti ti-circle-x fs-6 text-danger"></i>
                                @endif
                            </td>
                            <!--<td>{{ $company->stripe_customer_id }}</td>!-->
                            <td>
                                <div class="btn-group" role="group" aria-label="Company Actions">
                                    <button type="button" class="btn icon btn-info" data-bs-toggle="modal" data-bs-target="#viewCompanyModal{{ $company->id }}" data-bs-toggle-tooltip="{{ __('title.view') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                            <path d="M12 4c-4.9 0-8.8 5.1-8.8 6s3.9 6 8.8 6 8.8-5.1 8.8-6-3.9-6-8.8-6zm0 10c-2.2 0-4-1.8-4-4s1.8-4 4-4 4 1.8 4 4-1.8 4-4 4z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="btn icon btn-warning" data-bs-toggle="modal" data-bs-target="#danger{{ $company->id }}" data-bs-toggle-tooltip="{{ __('title.edit') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                            <path d="M20.71 7.04l-3.75-3.75c-.78-.78-2.05-.78-2.83 0L2.29 16.29c-.39.39-.6.91-.6 1.46v4.25c0 .41.34.75.75.75h4.25c.55 0 1.07-.21 1.46-.6L20.71 9.87c.39-.39.6-.91.6-1.46v-4.25c0-.41-.34-.75-.75-.75zm-13.16 12.52l-1.85.62.62-1.85 9.33-9.33 1.23 1.23-9.33 9.33z" />
                                        </svg>
                                    </button>
                                    <form action="{{ route('companies.destroy', ['locale' => app()->getLocale(), 'id' => $company->id]) }}" method="POST" style="display: inline;">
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
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </section>
</div>

<!-- Modals for View, Edit, and Create -->

@foreach($companies as $company)
<!-- View Modal -->
<div class="modal fade" id="viewCompanyModal{{ $company->id }}" tabindex="-1" role="dialog" aria-labelledby="viewCompanyModalLabel{{ $company->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary text-white">
                <h5 class="modal-title text-white" id="viewCompanyModalLabel{{ $company->id }}">{{ __('company.detail_company') }} : {{ $company->name }}</h5>
                <button type="button" class="btn-close btn-close-white text-white" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <table class="table table-bordered">
                <tr>
                    <th>{{ __('other.company_name') }}</th>
                    <td>{{ $company->name }}</td>
                </tr>
                <tr>
                    <th>{{ __('users.team') }}</th>
                    <td>{{ $company->GroupsCompany->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>{{ __('users.firstlogo') }}</th>
                    <td>
                        @if($company->logo)
                        <img src="{{ asset('storage/' . $company->logo) }}" alt="Main Logo" width="100" height="100">
                        @else
                        N/A
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>{{ __('users.secondelogo') }}</th>
                    <td>
                        @if($company->logo2)
                        <img src="{{ asset('storage/' . $company->logo2) }}" alt="Secondary Logo" width="100" height="100">
                        @else
                        N/A
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>{{ __('users.max_user_number') }}</th>
                    <td>{{ $company->max_users }}</td>
                </tr>
                <tr>
                    <th>{{ __('auth.login_code') }}</th>
                    <td>{{ $company->login_code }}</td>
                </tr>
                <tr>
                    <th>{{ __('users.licence_type') }}</th>
                    <td> @if($company->license_type )
                        TMDB @else
                        LMS
                        @endif
                    </td>
                </tr>
                <!--
                <tr>
                    <th>{{ __('users.display') }}</th>
                    <td> @if ($company->display)
                        Yes
                        @else
                        NO
                        @endif
                    </td>
                </tr>
                -->
            </table>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block" >{{__("app.close")}}</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
@include('admin.companies.updatecompanies')

@endforeach

<!-- create Modal -->
@include('admin.companies.createcompanies')

<script>
$(document).ready(function() {
    $('#groupe_create_id').on('change', function() {
        let selected = $(this).find(':selected');
        let parent_company = selected.data('parent-company');
        $('#parent-compnay-name').val(parent_company);
    });

    // Sélection multiple - Réactivation compagnies
    $('#selectAllCompanies').on('change', function() {
        $('.company-reactivate-checkbox').prop('checked', $(this).is(':checked'));
    });

    $('.company-reactivate-checkbox').on('change', function() {
        let total = $('.company-reactivate-checkbox').length;
        let checked = $('.company-reactivate-checkbox:checked').length;
        $('#selectAllCompanies').prop('checked', total === checked);
        $('#selectAllCompanies').prop('indeterminate', checked > 0 && checked < total);
    });

    // Sélection multiple - Désactivation compagnies
    $('#selectAllCompaniesDisable').on('change', function() {
        $('.company-disable-checkbox').prop('checked', $(this).is(':checked'));
    });

    $('.company-disable-checkbox').on('change', function() {
        let total = $('.company-disable-checkbox').length;
        let checked = $('.company-disable-checkbox:checked').length;
        $('#selectAllCompaniesDisable').prop('checked', total === checked);
        $('#selectAllCompaniesDisable').prop('indeterminate', checked > 0 && checked < total);
    });
});
</script>

{{-- Modale de désactivation en masse avec sélection multiple --}}
<div class="modal fade" id="disableCompaniesModal" tabindex="-1" aria-labelledby="disableCompaniesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg" style="max-height: 80vh;">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title text-white" id="disableCompaniesModalLabel">
                    <i class="ti ti-alert-triangle"></i> {{ __('company.disable_selection_title') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('companies.maintenance.enable', $locale) }}" method="POST">
                @csrf
                <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                    <p class="text-muted mb-3">{{ __('company.disable_selection_description') }}</p>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">
                                        <input type="checkbox" id="selectAllCompaniesDisable" class="form-check-input" checked>
                                    </th>
                                    <th>{{ __('other.company_name') }}</th>
                                    <th>{{ __('users.disabled') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($companies->where('disabled', 0) as $activeCompany)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="company_ids[]" value="{{ $activeCompany->id }}" class="form-check-input company-disable-checkbox" checked>
                                    </td>
                                    <td>{{ $activeCompany->name }}</td>
                                    <td><span class="badge bg-success">{{ __('app.active') }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-alert-triangle"></i> {{ __('company.confirm_disable_selected') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modale de réactivation en masse avec sélection multiple --}}
<div class="modal fade" id="reactivateCompaniesModal" tabindex="-1" aria-labelledby="reactivateCompaniesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg" style="max-height: 80vh;">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title text-white" id="reactivateCompaniesModalLabel">
                    <i class="ti ti-power"></i> {{ __('company.reactivate_selection_title') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('companies.maintenance.disable', $locale) }}" method="POST">
                @csrf
                <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                    <p class="text-muted mb-3">{{ __('company.reactivate_selection_description') }}</p>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">
                                        <input type="checkbox" id="selectAllCompanies" class="form-check-input" checked>
                                    </th>
                                    <th>{{ __('other.company_name') }}</th>
                                    <th>{{ __('users.disabled') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($companies->where('disabled', '!=', 0) as $disabledCompany)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="company_ids[]" value="{{ $disabledCompany->id }}" class="form-check-input company-reactivate-checkbox" checked>
                                    </td>
                                    <td>{{ $disabledCompany->name }}</td>
                                    <td>
                                        @if($disabledCompany->disabled == 1)
                                            <span class="badge bg-warning">{{ __('users.license_expired') }}</span>
                                        @elseif($disabledCompany->disabled == 2)
                                            <span class="badge bg-danger">{{ __('users.technical_problem') }}</span>
                                        @elseif($disabledCompany->disabled == 3)
                                            <span class="badge bg-dark">{{ __('users.temporary_shutdown') }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                    <button type="submit" class="btn btn-success">
                        <i class="ti ti-power"></i> {{ __('company.confirm_reactivate_selected') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection