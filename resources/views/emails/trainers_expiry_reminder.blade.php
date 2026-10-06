@extends('emails.base')

@section('header-title')
    @if ($horizon === 'day')
        Formations expirant demain / Trainings expiring tomorrow
    @else
        Formations expirant dans 1 mois / Trainings expiring in 1 month
    @endif
@endsection

@section('content')
@php
    $expiredUrlFr = url('/fr/user-training/expired');
    $expiredUrlEn = url('/en/user-training/expired');
    $introFr = $horizon === 'day'
        ? 'Les formations en ligne et procédures ci-dessous expireront demain. Vous devez effectuer manuellement leur réassignation afin de renouveler leur période de validité. À défaut de réassignation avant leur expiration, celles-ci passeront au statut « Expiré ».'
        : 'Les formations en ligne et procédures ci-dessous expireront dans un mois. Vous devez effectuer manuellement leur réassignation afin de renouveler leur période de validité. À défaut de réassignation avant leur expiration, celles-ci passeront au statut « Expiré ».';
    $introEn = $horizon === 'day'
        ? 'The online training courses and procedures listed below will expire tomorrow. You must manually reassign them to renew their validity period. If they are not reassigned before their expiration date, they will be marked as “Expired.”'
        : 'The online training courses and procedures listed below will expire in one month. You must manually reassign them to renew their validity period. If they are not reassigned before their expiration date, they will be marked as “Expired.”';
@endphp

{{-- Version française --}}
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">Bonjour <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">{{ $introFr }}</p>

    <table width="100%" cellpadding="8" cellspacing="0" border="0" style="border-collapse: collapse; margin: 20px 0;">
        <tr style="background-color: #e3f2fd;">
            <th align="left" style="border-bottom: 1px solid #bbdefb;">Utilisateur</th>
            <th align="left" style="border-bottom: 1px solid #bbdefb;">Nom de la formation</th>
            <th align="left" style="border-bottom: 1px solid #bbdefb;">Date d'expiration</th>
        </tr>
        @foreach ($items as $item)
        <tr>
            <td style="border-bottom: 1px solid #eee; vertical-align: top;">{{ $item['trainee'] }}</td>
            <td style="border-bottom: 1px solid #eee; vertical-align: top;">{{ $item['training'] }}</td>
            <td style="border-bottom: 1px solid #eee; vertical-align: top; white-space: nowrap;">{{ $item['refresh_date'] }}</td>
        </tr>
        @endforeach
    </table>

    <div style="text-align: center; margin: 25px 0;">
        <a href="{{ $expiredUrlFr }}" style="background-color: #1976d2; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">Voir les formations expirées</a>
    </div>
</div>

{{-- English version --}}
<div class="content" style="padding: 20px 0;">
    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">Hello <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">{{ $introEn }}</p>

    <table width="100%" cellpadding="8" cellspacing="0" border="0" style="border-collapse: collapse; margin: 20px 0;">
        <tr style="background-color: #e3f2fd;">
            <th align="left" style="border-bottom: 1px solid #bbdefb;">User</th>
            <th align="left" style="border-bottom: 1px solid #bbdefb;">Training name</th>
            <th align="left" style="border-bottom: 1px solid #bbdefb;">Expiration date</th>
        </tr>
        @foreach ($items as $item)
        <tr>
            <td style="border-bottom: 1px solid #eee; vertical-align: top;">{{ $item['trainee'] }}</td>
            <td style="border-bottom: 1px solid #eee; vertical-align: top;">{{ $item['training'] }}</td>
            <td style="border-bottom: 1px solid #eee; vertical-align: top; white-space: nowrap;">{{ $item['refresh_date'] }}</td>
        </tr>
        @endforeach
    </table>

    <div style="text-align: center; margin: 25px 0;">
        <a href="{{ $expiredUrlEn }}" style="background-color: #1976d2; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">View expired trainings</a>
    </div>
</div>
@endsection
