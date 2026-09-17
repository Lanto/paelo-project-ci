@extends('layouts.app-guest')
@section('title', __('strainer.identification_title'))
@section('content')
<div class="card-body">
    <div class="text-center mb-4">
        <h4 class="card-title">
            <i class="fas fa-user-shield text-primary"></i>
            {{ __('strainer.identification_title') }}
        </h4>
        <p class="text-muted small mb-0">{{ __('strainer.identification_subtitle') }}</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('strainer.verify.store', ['locale' => $locale]) }}" id="strainer-verify-form">
        @csrf

        {{-- Étape 1 : email --}}
        <div class="mb-3">
            <label for="operator_email" class="form-label">{{ __('strainer.your_email') }}</label>
            <div class="input-group">
                <input type="email"
                       class="form-control"
                       id="operator_email"
                       name="email"
                       value="{{ old('email') }}"
                       autocomplete="off"
                       required>
                <button type="button" class="btn btn-outline-primary" id="check-email-btn">
                    {{ __('strainer.continue') }}
                </button>
            </div>
            <div class="form-text" id="operator-greeting"></div>
        </div>

        {{-- Étape 2 : code (masquée tant que l'email n'est pas validé) --}}
        <div class="mb-3 d-none" id="code-section">
            <label for="operator_code" class="form-label">{{ __('strainer.your_code') }}</label>
            <input type="password"
                   class="form-control"
                   id="operator_code"
                   name="code"
                   autocomplete="off">
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary d-none" id="verify-submit-btn">
                {{ __('strainer.identify_me') }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const emailInput = document.getElementById('operator_email');
        const checkBtn = document.getElementById('check-email-btn');
        const greeting = document.getElementById('operator-greeting');
        const codeSection = document.getElementById('code-section');
        const submitBtn = document.getElementById('verify-submit-btn');
        const codeInput = document.getElementById('operator_code');
        const csrf = document.querySelector('input[name="_token"]').value;

        checkBtn.addEventListener('click', function () {
            const email = emailInput.value.trim();
            if (!email) {
                return;
            }

            checkBtn.disabled = true;
            greeting.textContent = '';
            greeting.classList.remove('text-danger', 'text-success');

            fetch("{{ route('strainer.verify.check-email', ['locale' => $locale]) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email: email })
            })
            .then(function (response) { return response.json(); })
            .then(function (data) {
                checkBtn.disabled = false;
                if (data.found) {
                    greeting.textContent = data.message;
                    greeting.classList.add('text-success');
                    codeSection.classList.remove('d-none');
                    submitBtn.classList.remove('d-none');
                    codeInput.setAttribute('required', 'required');
                    codeInput.focus();
                } else {
                    greeting.textContent = data.message;
                    greeting.classList.add('text-danger');
                    codeSection.classList.add('d-none');
                    submitBtn.classList.add('d-none');
                    codeInput.removeAttribute('required');
                }
            })
            .catch(function () {
                checkBtn.disabled = false;
                greeting.textContent = "{{ __('strainer.check_error') }}";
                greeting.classList.add('text-danger');
            });
        });
    });
</script>
@endpush
@endsection
