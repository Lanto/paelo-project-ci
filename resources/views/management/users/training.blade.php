<div class="tab-pane show active" id="pills-notifications" role="tabpanel" aria-labelledby="pills-notifications-tab" tabindex="0">
    <div class="row justify-content-center">
        <div class="main-content container-fluid">
            <section class="section">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center mb-4">
                            <div class="col-md-4">
                                <div class="d-flex gap-3">
                                    @if(auth()->user()->role_user->role_id != 2)
                                        <a href="{{ route('assign-users.view', [$locale, $user->id]) }}" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2 shadow-sm">
                                            <i class="ti ti-edit fs-4"></i>
                                            <span>{{ __('users.edit_user_trainings') }}</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('users.download-trainings', [$locale, $user->id]) }}" class="btn btn-success d-flex align-items-center gap-2 px-4 py-2 shadow-sm">
                                        <i class="ti ti-download fs-4"></i>
                                        <span>{{ __('app.download') }}</span>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-2 text-end">
                                <h4 class="mb-0 card-title fw-semibold">{{ __('app.legend') }} : </h4>
                            </div>
                            <div class="col-md-6">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center bg-success-subtle rounded-3 p-3 shadow-sm">
                                            <i class="ti ti-check-circle fs-4 text-success me-2"></i>
                                            <div class="flex-grow-1">
                                                <div class="small text-success">{{ __('users.completed_trainings') }}</div>
                                                <div class="h4 mb-0 text-success">{{ 0 }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center bg-danger-subtle rounded-3 p-3 shadow-sm">
                                            <i class="ti ti-alert-circle fs-4 text-danger me-2"></i>
                                            <div class="flex-grow-1">
                                                <div class="small text-danger">{{ __('users.not_completed_trainings') }}</div>
                                                <div class="h4 mb-0 text-danger">{{ 0 }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center bg-warning-subtle rounded-3 p-3 shadow-sm">
                                            <i class="ti ti-clock-exclamation fs-4 text-warning me-2"></i>
                                            <div class="flex-grow-1">
                                                <div class="small text-warning">{{ __('users.expired_trainings') }}</div>
                                                <div class="h4 mb-0 text-warning">{{ 0 }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @php
                $color_disable_training = "--bs-table-bg: pink;";
                $color_paid_training = "";
                $color_immutable_training = "--bs-table-bg: #c5fcc8;";
                @endphp

                <!-- online_training_and_evaluation -->
                @php
                $category_id = 1;
                $training_name = "online_training_and_evaluation";
                $training_iconify_icon = "healthicons:i-training-class-outline";
                $user_trainings = $user_trainings_1;
                @endphp
                @include("training.user-assign.training-list")

                <!-- online_reading_procedures -->
                @php
                $category_id = 2;
                $training_name = "online_reading_procedures";
                $training_iconify_icon = "ant-design:delivered-procedure-outlined";
                $user_trainings = $user_trainings_2;
                @endphp
                @include("training.user-assign.training-list")

                <!-- interactive_apprentice_booklet -->
                @php
                $category_id = 3;
                $training_name = "interactive_apprentice_booklet";
                $training_iconify_icon = "lucide:notebook";
                $user_trainings = $user_trainings_3;
                @endphp
                @include("training.user-assign.training-list")

                <!-- interactive_survey -->
                @php
                $category_id = 4;
                $training_name = "interactive_survey";
                $training_iconify_icon = "fluent-mdl2:survey-questions";
                $user_trainings = $user_trainings_4;
                @endphp
                @include("training.user-assign.training-list")

                <!-- personal_survey -->
                @php
                $category_id = 5;
                $training_name = "personal_survey";
                $training_iconify_icon = "wpf:survey";
                $user_trainings = $user_trainings_5;
                @endphp
                @include("training.user-assign.training-list")

                <!-- inspection_of_equipment_in_3d -->
                @php
                $category_id = 6;
                $training_name = "inspection_of_equipment_in_3d";
                $training_iconify_icon = "tdesign:map-3d";
                $user_trainings = $user_trainings_6;
                @endphp
                @include("training.user-assign.training-list")

                <!-- Section Formations Présentielles -->
                <div class="card mt-5" id="presentiel_trainings">
                    <div class="card-body">
                        <div class="d-md-flex align-items-center justify-content-between">
                            <div class="mb-4 mb-md-0">
                                <h4 class="card-title">
                                    <iconify-icon icon="mdi:account-group"></iconify-icon>
                                    Formations Présentielles
                                </h4>
                                <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($user_presentiel_trainings) }}</b> {{ __('app.items') }}</div>
                            </div>
                        </div>
                        <div class="{{ isset($setting) ? $setting->table_div_class : 'table-responsive' }}">
                            <table class="{{ isset($setting) ? $setting->table_class : 'table table-bordered' }}">
                                <thead class="{{ isset($setting) ? $setting->table_thead_class : '' }}">
                                    <tr>
                                        <th>{{ __("app.attestation") }}</th>
                                        <th>{{ __("app.certification") }}</th>
                                        <th>{{ __("app.department") }}</th>
                                        <th>{{ __("app.sub_department") }}</th>
                                        <th>{{ __("app.prefix") }}</th>
                                        <th>{{ __("app.revision") }}</th>
                                        <th>{{ __("app.name") }}</th>
                                        <th>{{ __("app.refresh_date") }}</th>
                                        <th>{{ __("app.time_taken") }}</th>
                                    </tr>
                                </thead>
                                <tbody class="{{ isset($setting) ? $setting->table_tbody_class : '' }}">
                                    @forelse($user_presentiel_trainings as $presentiel)
                                        @php
                                            $assigned_training = $presentiel->assigned_training->where('user_id', $user->id)->first();
                                        @endphp
                                        <tr>
                                            <td>
                                                @if($assigned_training && $assigned_training->attestation)
                                                    <i class="ti ti-star fs-5"></i> {{ $assigned_training->attest_date }}
                                                @endif
                                            </td>
                                            <td>
                                                @if($assigned_training && $assigned_training->certification)
                                                    <i class="ti ti-circle-check fs-5"></i> {{ $assigned_training->cert_date }}
                                                @endif
                                            </td>
                                            <td>{{ $presentiel->training->department->name ?? '-' }}</td>
                                            <td>{{ $presentiel->training->subdepartment->name ?? '-' }}</td>
                                            <td>{{ $presentiel->training->prefix ?? '-' }}</td>
                                            <td>{{ $presentiel->training->rev ?? '-' }}</td>
                                            <td>{{ $presentiel->training->name ?? '-' }}</td>
                                            <td>{{ $assigned_training->refresh_date ?? '-' }}</td>
                                            <td>{{ $assigned_training->time_taken ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center">Aucune formation présentielle</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- form -->
                @php
                $category_id = 7;
                $training_name = "form";
                $training_iconify_icon = "fluent:notepad-edit-16-regular";
                $user_forms = $user_forms_7;
                @endphp
                @include("training.user-assign.form-list")

                <!-- reports -->
                @php
                $category_id = 8;
                $training_name = "reports";
                $training_iconify_icon = "mdi:report-multiple";
                $user_reports = $user_reports;
                @endphp
                @include("training.user-assign.report-list")

                <!-- work_card -->
                @php
                $category_id = 9;
                $training_name = "work_card";
                $training_iconify_icon = "entypo:v-card";
                $user_forms = $user_forms_9;
                @endphp
                @include("training.user-assign.form-list")
            </section>
        </div>
    </div>
</div>