@extends('layouts.app-bo')
@section('title', __("app.assign_training_to_department"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="text-center">
            <h3>{{ __("app.assign_training_to_department") }}</h3>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h4 class="card-title">
                            <strong>{{ __("app.department") }} : </strong> {{ $department->name }}
                        </h4>
                        <div class="mb-3 card-subtitle">
                            <b>{{ __('app.category') }} : </b> {{ $category->new_name }}
                        </div>
                        <div class="mb-3 card-subtitle">
                            <b>{{ __('app.users_count') }} : </b> {{ $user_count }} {{ __('app.users') }}
                        </div>
                    </div>
                    <div class="mb-3 mb-md-0 text-end">
                        <h4 class="card-title">
                            {{ __("app.select_trainings") }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($trainings) }}</b> {{ __('app.items') }}</div>
                    </div>
                </div>
                
                <!-- Liste des utilisateurs du département -->
                <div class="alert alert-info">
                    <h6><i class="ti ti-users me-2"></i>{{ __('app.users_in_department') }}</h6>
                    <div class="row">
                        @foreach($users->take(10) as $user)
                            <div class="col-md-3 mb-2">
                                <span class="badge bg-primary">{{ $user->fname }} {{ $user->lname }}</span>
                            </div>
                        @endforeach
                        @if($users->count() > 10)
                            <div class="col-12">
                                <small class="text-muted">{{ __('app.and_more_users', ['count' => $users->count() - 10]) }}</small>
                            </div>
                        @endif
                    </div>
                </div>

                <br>
                <form action="{{ route('user-training.store-department-group', $locale) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    @csrf
                    <input type="hidden" name="department_id" value="{{ $department->id }}" />
                    <input type="hidden" name="category_id" value="{{ $category->id }}" />
                    
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="table-reference">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="training_select_all" title="{{ __('app.select_all') }}" data-bs-toggle="tooltip">
                                        </div>
                                    </th>
                                    <th>{{ __("app.platform") }}</th>
                                    <th>{{ __("app.department") }}</th>
                                    <th>{{ __("app.sub_department") }}</th>
                                    <th>{{ __("app.prefix") }}</th>
                                    <th>{{ __("app.revision") }}</th>
                                    <th>{{ __("app.name") }}</th>
                                    <th>{{ __("app.duration") }}</th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($trainings as $training)
                                <tr>
                                    <td class="table-reference">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input training-select" id="training_select_{{ $training->id }}" name="training_id[{{ $training->id }}]" value="{{ $training->id }}" title="{{ $training->name }}" data-bs-toggle="tooltip">
                                        </div>
                                    </td>
                                    <td>{{ $training->platform->type }}</td>
                                    <td>{{ $training->department->name }}</td>
                                    <td>{{ $training->subdepartment->name }}</td>
                                    <td>{{ $training->prefix }}</td>
                                    <td>{{ $training->rev }}</td>
                                    <td>{{ $training->name }}</td>
                                    <td>{{ $training->duration_pr + $training->duration_pr }} {{ __('app.minutes') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="alert alert-warning text-warning mt-4">
                        <i class="ti ti-alert-triangle me-2"></i>
                        {{ __('message.note_of_dates_affected_all_selected_trainings') }}
                        {{ __('message.note_of_future_assignment_batch') }}
                        <br>
                        <strong>{{ __('app.warning') }}:</strong> {{ __('app.this_will_assign_to_all_users_in_department') }}
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') ? : date('Y-m-d') }}" placeholder="{{ __('app.assignment_date') }}" required />
                                <label for="start_date">{{ __('app.assignment_date') }}</label>
                                @error('start_date')<div class="alert alert-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date') ? : '' }}" placeholder="{{ __('app.due_date') }}" />
                                <label for="end_date">{{ __('app.due_date') }} ({{ __('app.optional') }})</label>
                                @error('end_date')<div class="alert alert-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <div class="card-body border-top text-center">
                            <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                <i class="ti ti-users-group fs-4"></i>
                                {{ __('app.assign_to_department') }}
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
        const checkboxes = $("input.training-select");

        function updateSubmitButton() {
            const checkedCount = $("input.training-select:checked").length;
            submitBtn.prop('disabled', checkedCount === 0);
            
            if (checkedCount > 0) {
                submitBtn.html(`<i class="ti ti-users-group fs-4"></i> ${checkedCount} {{ __('app.trainings') }} → {{ $user_count }} {{ __('app.users') }}`);
            } else {
                submitBtn.html(`<i class="ti ti-users-group fs-4"></i> {{ __('app.assign_to_department') }}`);
            }
        }

        $("#training_select_all").click(function() {
            if (this.checked) {
                $("input.training-select").prop("checked", true);
            } else {
                $("input.training-select").prop("checked", false);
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