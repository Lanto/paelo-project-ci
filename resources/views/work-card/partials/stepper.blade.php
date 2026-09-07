<style>
 /* ===== Steps Wizard ===== */
 .steps-wizard {
     display: flex;
     justify-content: space-between;
     position: relative;
     margin: 40px 0 60px;
 }

 .steps-wizard::before {
     content: "";
     position: absolute;
     top: 22px;
     left: 0;
     width: 100%;
     height: 3px;
     /* background: #2b2f36; */
 }

 .step {
     position: relative;
     text-align: center;
     width: 100%;
 }

 .step-icon {
     width: 46px;
     height: 46px;
     line-height: 46px;
     border-radius: 50%;
     background: var(--bs-secondary);
     color: var(--bs-white);
     margin: 0 auto;
     font-weight: 600;
     position: relative;
     z-index: 9999;
 }

 .step-title {
     margin-top: 10px;
     font-size: 14px;
     color: #9ca3af;
     transform: rotate(-20deg);
 }

 /* Completed */
 .step.completed .step-icon {
     background: var(--bs-primary);
     color: #fff;
 }

 .step.completed .step-title {
     color: var(--bs-primary);
 }

 .step.active .step-title {
     color: #60a5fa;
     font-weight: 600;
 }

 /* Progress Line Fill */
 .step:not(:last-child)::after {
     content: "";
     position: absolute;
     top: 22px;
     left: 50%;
     width: 100%;
     height: 3px;
     background: var(--bs-secondary);
 }
 .step.completed::after {
     background: var(--bs-primary);
 }


 .step:last-child::after {
     display: none;
 }

 /* ===== Step Content ===== */
 .step-content {
     display: none;
 }

 .step-content.active {
     display: block;
 }
</style>

    <div class="steps-wizard">
        <div class="step completed">
            <div class="step-icon">1</div>
            <div class="step-title">{{ __('work_card.steps.start') }}</div>
        </div>

        <div class="step completed">
            <div class="step-icon">2</div>
            <div class="step-title">{{ __('work_card.steps.inspection') }}</div>
        </div>

        <div class="step active">
            <div class="step-icon">3</div>
            <div class="step-title">{{ __('work_card.steps.planning') }}</div>
        </div>

        <div class="step">
            <div class="step-icon">4</div>
            <div class="step-title">{{ __('work_card.steps.decision') }}</div>
        </div>

        <div class="step">
            <div class="step-icon">5</div>
            <div class="step-title">{{ __('work_card.steps.execution') }}</div>
        </div>

        <div class="step">
            <div class="step-icon">6</div>
            <div class="step-title">{{ __('work_card.steps.finish') }}</div>
        </div>
    </div>


    <div class="card p-4">
        <div class="step-content">
            <h5>Account Setup</h5>
            <p>Create your account using email and password.</p>
        </div>

        <div class="step-content">
            <h5>Profile Information</h5>
            <p>Fill in your personal and contact details.</p>
        </div>

        <div class="step-content active">
            <h5>Payment Method</h5>
            <p>Choose a payment method and complete checkout.</p>
        </div>

        <div class="step-content">
            <h5>Confirmation</h5>
            <p>Review all details and submit the form.</p>
        </div>
    </div>
