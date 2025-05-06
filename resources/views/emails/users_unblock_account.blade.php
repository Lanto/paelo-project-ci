@extends('emails.base')

@section('content')
<div class="header">
    <h1>{{ __('app.account_unblock_request', [], 'fr') }}</h1>
    <h1>{{ __('app.account_unblock_request', [], 'en') }}</h1>
</div>

<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2>{{ __('app.hello', [], 'fr') }} {{ $user->fname }},</h2>

    <p>{{ __('app.account_unblock_code_message', [], 'fr') }}</p>

    <div style="background-color: #f5f5f5; padding: 15px; margin: 20px 0; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 5px; border-radius: 5px;">
        {{ $user->unblock_code }}
    </div>

    <p>{{ __('app.code_valid_for_hours', ['hours' => 5], 'fr') }}</p>
    
    <p>{{ __('app.if_not_requested_ignore', [], 'fr') }}</p>

    <p>{{ __('app.contact_support_if_needed', [], 'fr') }}</p>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>{{ __('app.hello', [], 'en') }} {{ $user->fname }},</h2>

    <p>{{ __('app.account_unblock_code_message', [], 'en') }}</p>

    <div style="background-color: #f5f5f5; padding: 15px; margin: 20px 0; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 5px; border-radius: 5px;">
        {{ $user->unblock_code }}
    </div>

    <p>{{ __('app.code_valid_for_hours', ['hours' => 5], 'en') }}</p>
    
    <p>{{ __('app.if_not_requested_ignore', [], 'en') }}</p>

    <p>{{ __('app.contact_support_if_needed', [], 'en') }}</p>
</div>

<div class="footer">
    <p>© {{ date('Y') }} {{ config('app.name') }}. {{ __('app.all_rights_reserved', [], 'fr') }}</p>
</div>
@endsection 