@extends('emails.base')

@section('content')
<div class="header">
    <h1>{{ __('app.account_unblock_request') }}</h1>
</div>

<div class="content">
    <h2>{{ __('app.hello') }} {{ $user->fname }},</h2>

    <p>{{ __('app.account_unblock_code_message') }}</p>

    <div style="background-color: #f5f5f5; padding: 15px; margin: 20px 0; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 5px; border-radius: 5px;">
        {{ $user->unblock_code }}
    </div>

    <p>{{ __('app.code_valid_for_hours', ['hours' => 5]) }}</p>
    
    <p>{{ __('app.if_not_requested_ignore') }}</p>

    <p>{{ __('app.contact_support_if_needed') }}</p>
</div>

<div class="footer">
    <p>© {{ date('Y') }} {{ config('app.name') }}. {{ __('app.all_rights_reserved') }}</p>
</div>
@endsection 