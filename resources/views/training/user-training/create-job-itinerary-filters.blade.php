@extends('layouts.app-bo')
@section('title', __("app.assign_job_itinerary_to_filters"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="text-center">
            <h3>{{ __("app.assign_job_itinerary_to_filters") }}</h3>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h4 class="card-title">
                            <strong>{{ __("app.category") }} : </strong> {{ __('menus.'.$category->code) }}
                        </h4>
                        <div class="mb-3 card-subtitle">
                            <b>{{ __('app.users_count') }} : </b> {{ $user_count }} {{ __('app.users') }}
                        </div>
                        @if(!empty($filters_info))
                        <div class="mb-3 card-subtitle">
                            <b>{{ __('app.applied_filters') }} : </b>
                            @foreach($filters_info as $filter)
                                <span class="badge bg-light text-dark me-1">{{ $filter }}</span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    <div class="mb-3 mb-md-0 text-end">
                        <h4 class="card-title">
                            {{ __("app.select_job_itineraries") }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($job_itineraries) }}</b> {{ __('app.items') }}</div>
                    </div>
                </div>
                
                <!-- Liste des utilisateurs filtrés -->
                <div class="mb-4">
                    <h5>{{ __('app.filtered_users') }} :</h5>
                    <div class="row">
                        @foreach($users as $user)
                        <div class="col-md-4 col-lg-3 mb-2">
                            <div class="badge bg-primary-subtle text-primary p-2">
                                <i class="ti ti-user me-1"></i>
                                {{ $user->fname }} {{ $user->lname }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <br>
                <form action="{{ route('user-training.store-job-itinerary-filters', $locale) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    @csrf
                    <input type="hidden" name="category_id" value="{{ $category->id }}" />
                    <input type="hidden" name="department_id" value="{{ $department_id }}" />
                    <input type="hidden" name="subdepartment_id" value="{{ $subdepartment_id }}" />
                    <input type="hidden" name="employer_id" value="{{ $employer_id }}" />
                    <input type="hidden" name="position_id" value="{{ $position_id }}" />
                    <input type="hidden" name="location_id" value="{{ $location_id }}" />
                    <input type="hidden" name="section_id" value="{{ $section_id }}" />
                    <input type="hidden" name="team_id" value="{{ $team_id }}" />
                    <input type="hidden" name="employee_category_id" value="{{ $employee_category_id }}" />
                    <input type="hidden" name="birth_place_id" value="{{ $birth_place_id }}" />
                    <input type="hidden" name="minority_id" value="{{ $minority_id }}" />
                    <input type="hidden" name="gender" value="{{ $gender }}" />
                    <input type="hidden" name="language_id" value="{{ $language_id }}" />
                    <input type="hidden" name="work_status" value="{{ $work_status }}" />
                    
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="table-reference">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="job_itinerary_select_all" title="{{ __('app.select_all') }}" data-bs-toggle="tooltip">
                                        </div>
                                    </th>
                                    <th>{{ __("app.name") }}</th>
                                    <th>{{ __("app.description") }}</th>
                                    <th>{{ __("app.trainings_count") }}</th>
                                    <th>{{ __("app.status") }}</th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach($job_itineraries as $itinerary)
                                <tr>
                                    <td class="table-reference">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input job-itinerary-select" name="job_itinerary_id[]" value="{{ $itinerary->id }}" id="itinerary_{{ $itinerary->id }}">
                                        </div>
                                    </td>
                                    <td>{{ $itinerary->name }}</td>
                                    <td>{{ $itinerary->description ?? '-' }}</td>
                                    <td>{{ $itinerary->trainings->count() }}</td>
                                    <td>
                                        @if($itinerary->status == 1)
                                            <span class="badge bg-success">{{ __('app.active') }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ __('app.inactive') }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="start_date" name="start_date" required>
                                <label for="start_date">{{ __('app.start_date') }} *</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="end_date" name="end_date">
                                <label for="end_date">{{ __('app.end_date') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="card-body border-top text-center">
                            <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                <i class="ti ti-route fs-4"></i>
                                {{ __('app.assign_to_users') }}
                            </button>
                            <a href="{{ route('training.user-assign.groups', $locale) }}" class="btn bg-danger-subtle text-danger ms-6">
                                <i class="ti ti-circle-x fs-4"></i>
                                {{ __('app.cancel') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        const submitBtn = $("#submitBtn");
        const checkboxes = $("input.job-itinerary-select");

        function updateSubmitButton() {
            const checkedCount = $("input.job-itinerary-select:checked").length;
            submitBtn.prop('disabled', checkedCount === 0);
            
            if (checkedCount > 0) {
                submitBtn.html(`<i class="ti ti-route fs-4"></i> ${checkedCount} {{ __('app.job_itineraries') }} → {{ $user_count }} {{ __('app.users') }}`);
            } else {
                submitBtn.html(`<i class="ti ti-route fs-4"></i> {{ __('app.assign_to_users') }}`);
            }
        }

        $("#job_itinerary_select_all").click(function() {
            if (this.checked) {
                $("input.job-itinerary-select").prop("checked", true);
            } else {
                $("input.job-itinerary-select").prop("checked", false);
            }
            updateSubmitButton();
        });

        checkboxes.change(function() {
            updateSubmitButton();
        });

        // Initial check
        updateSubmitButton();
    });
</script>
@endsection 