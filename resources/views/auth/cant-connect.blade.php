@extends('layouts.app-guest')
@section('title', __('auth.having_issues'))
@section('content')
<style>
    #login-langue {
        margin-top: -30px;
        text-align: end;
    }

    .cant-connect-choice {
        display: block;
        width: 100%;
        margin-bottom: 12px;
        padding: 14px 16px;
        background: #fff;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        border-radius: 4px;
        cursor: pointer;
    }

    .cant-connect-choice-yes {
        border: 2px solid #28a745;
        color: #1e7e34;
    }

    .cant-connect-choice-yes:hover {
        background: #f4fff6;
        color: #1e7e34;
    }

    .cant-connect-choice-no {
        border: 2px solid #f0ad4e;
        color: #8a6d3b;
    }

    .cant-connect-choice-no:hover {
        background: #fffaf0;
        color: #8a6d3b;
    }

    .cant-connect-question,
    .cant-connect-success {
        font-weight: bold;
        color: #115e39;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        padding: 15px;
        border-radius: 5px;
        text-align: center;
    }

    .cant-connect-question {
        margin-bottom: 16px;
    }

    .cant-connect-form-link {
        display: inline-block;
        margin-top: 12px;
        padding: 8px 16px;
        background: #fff;
        color: #1e7e34;
        border: 2px solid #28a745;
        border-radius: 4px;
        font-weight: 700;
        text-decoration: none;
    }

    .cant-connect-form-link:hover {
        background: #f4fff6;
        color: #1e7e34;
    }

    .cant-connect-reset-link,
    .cant-connect-reset-link:hover,
    .cant-connect-reset-link:focus,
    .cant-connect-reset-link:visited {
        color: #8a6d3b;
        font-weight: 700;
        text-decoration: underline;
    }

    .cant-connect-back {
        display: block;
        width: 100%;
        margin-top: 4px;
        padding: 14px 16px;
        background: #fff;
        border: 2px solid #6c757d;
        border-radius: 4px;
        color: #495057;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
    }

    .cant-connect-back:hover {
        background: #f8f9fa;
        color: #495057;
    }
</style>

<div class="card-body">
    <div id="login-langue" class="dropdown nav-icon-hover-bg dark">
        <button class="dropdown-toggle btn btn-info" type="button" data-bs-toggle="dropdown" style="padding: 3px 10px;">
            <img src="{{ url('assets/images/flag/icon-flag-'.$locale.'.svg') }}" alt="" width="20px" height="20px" class="rounded-circle object-fit-cover round-20" />
            {{ __(strtoupper($locale)) }}
        </button>
        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
            <div class="message-body">
                @foreach ($langs as $lang)
                <a href="{{ url('/'.$lang->code.$uri) }}" class="d-flex align-items-center gap-2 px-4 dropdown-item">
                    <div class="position-relative">
                        <img src="{{ url('assets/images/flag/icon-flag-'.$lang->code.'.svg') }}" alt="" width="20px" height="20px" class="rounded-circle object-fit-cover round-20" />
                    </div>
                    <p class="mb-0 fs-3">&nbsp;{{ __($lang->name) }}</p>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="text-center mb-3">
        <img src="{{ url('assets/images/favicon.svg') }}" height="100" class="mb-3" alt="PAELO">
        <h3>{{ __('auth.having_issues') }}</h3>
    </div>

    <p class="cant-connect-question">
        <i data-feather="check-circle" style="width: 24px; height: 24px; margin-right: 10px; vertical-align: middle;"></i>
        {{ __('auth.tried_reset_password') }}
    </p>

    <button type="button" class="cant-connect-choice cant-connect-choice-yes" id="cant-connect-yes">
        {{ __('app.yes') }}
    </button>

    <div id="cant-connect-yes-message" class="alert cant-connect-success text-center mb-3" style="display: none;">
        <i data-feather="check-circle" style="width: 24px; height: 24px; margin-right: 10px; vertical-align: middle;"></i>
        {{ __('auth.reset_link_check_inbox') }}
        <br>
        <a href="{{ route('contact.create', ['locale' => app()->getLocale()]) }}" class="cant-connect-form-link">{{ __('auth.contact_form_link') }}</a>
    </div>

    <button type="button" class="cant-connect-choice cant-connect-choice-no" id="cant-connect-no">
        {{ __('app.no') }}
    </button>

    <div id="cant-connect-no-message" class="alert text-center mb-3" style="display: none; background-color: #fff3cd; border: 1px solid #f0ad4e; color: #856404;">
        <a href="{{ route('password.request', ['locale' => app()->getLocale()]) }}" class="cant-connect-reset-link">{{ __('auth.please_click_here') }}</a>
    </div>

    <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="cant-connect-back">
        {{ __('app.back') }}
    </a>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof feather !== 'undefined') {
            feather.replace();
        }

        var yesButton = document.getElementById('cant-connect-yes');
        var yesMessage = document.getElementById('cant-connect-yes-message');
        var noButton = document.getElementById('cant-connect-no');
        var noMessage = document.getElementById('cant-connect-no-message');

        if (yesButton && yesMessage) {
            yesButton.addEventListener('click', function () {
                yesMessage.style.display = 'block';
                if (noMessage) {
                    noMessage.style.display = 'none';
                }
            });
        }

        if (noButton && noMessage) {
            noButton.addEventListener('click', function () {
                noMessage.style.display = 'block';
                if (yesMessage) {
                    yesMessage.style.display = 'none';
                }
            });
        }
    });
</script>
@endsection
