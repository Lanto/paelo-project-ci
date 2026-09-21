@extends('layouts.app-bo')
@section('title', __("app.assign_training_to_group"))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="text-center">
            <h3>{{ __("app.assign_training_to_group") }}</h3>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h4 class="card-title">
                            <strong>{{ __("app.group") }} : </strong> {{ $group->name }}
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
                
                <!-- Liste des utilisateurs du groupe -->
                <div class="mb-4">
                    <h5>{{ __('app.group_users') }} :</h5>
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
                <form action="{{ route('user-training.store-user-group', $locale) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    @csrf
                    <input type="hidden" name="group_id" value="{{ $group->id }}" />
                    <input type="hidden" name="category_id" value="{{ $category->id }}" />
                    
                    @php
                        $form_category_ids = [7, 9];
                        $report_category_ids = [8];
                        $is_form_category = in_array($category->id, $form_category_ids);
                        $is_report_category = in_array($category->id, $report_category_ids);
                    @endphp
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="table-reference">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="training_select_all" title="{{ __('app.select_all') }}" data-bs-toggle="tooltip">
                                        </div>
                                    </th>
                                    @if (!$is_form_category && !$is_report_category)
                                    <th>{{ __("app.platform") }}</th>
                                    <th>{{ __("app.department") }}</th>
                                    <th>{{ __("app.sub_department") }}</th>
                                    <th>{{ __("app.prefix") }}</th>
                                    <th>{{ __("app.revision") }}</th>
                                    @endif
                                    <th>{{ __("app.name") }}</th>
                                    @if (!$is_form_category && !$is_report_category)
                                    <th>{{ __("app.duration") }}</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach($trainings as $training)
                                <tr>
                                    <td class="table-reference">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input training-select" name="training_id[]" value="{{ $training->id }}" id="training_{{ $training->id }}">
                                        </div>
                                    </td>
                                    @if (!$is_form_category && !$is_report_category)
                                    <td>{{ $training->platform->type ?? '' }}</td>
                                    <td>{{ $training->department->name ?? '' }}</td>
                                    <td>{{ $training->subdepartment->name ?? '' }}</td>
                                    <td>{{ $training->prefix ?? '' }}</td>
                                    <td>{{ $training->revision ?? '' }}</td>
                                    @endif
                                    <td>{{ $training->name }}</td>
                                    @if (!$is_form_category && !$is_report_category)
                                    <td>{{ $training->duration ?? '' }}</td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-info text-info mt-4">{{ __('message.note_of_future_assignment_batch') }}</div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" class="form-control" id="start_date" name="start_date" required value="{{ date('Y-m-d') }}">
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
                                <i class="ti ti-users-group fs-4"></i>
                                {{ __('app.assign_to_group') }}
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
                submitBtn.html(`<i class="ti ti-users-group fs-4"></i> {{ __('app.assign_to_group') }}`);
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