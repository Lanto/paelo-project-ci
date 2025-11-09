<ul class="nav nav-pills user-profile-tab" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link position-relative rounded-0  d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-notifications-tab" data-bs-toggle="pill" data-bs-target="#pills-notifications" type="button" role="tab" aria-controls="pills-notifications">
            <i class="ti ti-user-circle me-2 fs-6"></i>
            <span class="d-none d-md-block">{{ __('app.training') }} </span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-3" id="pills-bills-tab" data-bs-toggle="pill" data-bs-target="#pills-bills" type="button" role="tab" aria-controls="pills-bills" aria-selected="false">
            <i class="ti ti-article me-2 fs-6"></i>
            <span class="d-none d-md-block">{{ __('users.competency_card') }} </span>
        </button>
    </li>
</ul>
<div class="tab-content" id="pills-tabContent">
    <div class="tab-pane show active" id="pills-notifications" role="tabpanel" aria-labelledby="pills-notifications-tab" tabindex="0">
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

        <!-- Formations Présentielles -->
        @php
        $category_id = 1;
        $training_name = "presentiel_trainings";
        $training_iconify_icon = "mdi:account-group";
        $user_trainings = $user_presentiel_trainings;
        $platform_id = 2;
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
    </div>
    @include('management.users.competency-cards')
</div>


<!-- Javascript -->
<script>
    $(function() {
        $("#user-detail-name").html('[{{ $user_line->uid }}] {{ $user_line->fname }} {{ $user_line->lname }}');

        document.querySelector('#pills-notifications-tab').click();
    });
</script>