@extends('emails.base')

@section('header-title')
    {{ $reportName }}
@endsection

@section('content')
<div class="content" style="padding: 20px 0;">
    <h2 style="color: #333; font-size: 20px; margin-bottom: 10px;">{{ $reportName }}</h2>
    <p style="font-size: 14px; color: #607284; margin-bottom: 20px;">
        {{ $companyName }} — {{ __('app.period') }} : {{ $period['from'] ?? '' }} → {{ $period['to'] ?? '' }}
    </p>

    <table width="100%" cellpadding="10" cellspacing="0" border="0" style="border-collapse: collapse; margin: 20px 0;">
        <tr>
            <td style="border:1px solid #e3e8ec;border-radius:8px;padding:12px;">
                <small style="color:#7b8998;display:block;">{{ __('app.filtered_assignments') }}</small>
                <strong style="font-size:20px;color:#087dbc;">{{ number_format($kpis['assigned'] ?? 0) }}</strong>
            </td>
            <td style="border:1px solid #e3e8ec;border-radius:8px;padding:12px;">
                <small style="color:#7b8998;display:block;">{{ __('app.completed') }}</small>
                <strong style="font-size:20px;color:#11a965;">{{ number_format($kpis['completed'] ?? 0) }} ({{ $kpis['completed_pct'] ?? 0 }}%)</strong>
            </td>
            <td style="border:1px solid #e3e8ec;border-radius:8px;padding:12px;">
                <small style="color:#7b8998;display:block;">{{ __('app.not_completed') }}</small>
                <strong style="font-size:20px;color:#e55252;">{{ number_format($kpis['not_completed'] ?? 0) }}</strong>
            </td>
        </tr>
    </table>

    <p style="font-size: 14px; line-height: 1.6; margin-top: 20px;">
        {{ __('app.scheduled_report_email_body') }}
    </p>
</div>
@endsection
