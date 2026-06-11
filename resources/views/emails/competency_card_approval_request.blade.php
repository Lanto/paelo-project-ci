@extends('emails.base')

@section('header-title')
Demande d'approbation de carte de competence / Competency Card Approval Request
@endsection

@section('content')
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <p>Bonjour,</p>
    <p>Une demande d'approbation de carte de competence necessite votre approbation.</p>

    <p><strong>Demandeur</strong> : {{ $requester->name ?? ($requester->fname . ' ' . $requester->lname) }}</p>
    <p><strong>Competence</strong> : {{ $competencyCard->competency_name ?? '-' }}</p>
    <p><strong>Service de formation</strong> : {{ $competencyCard->training_service ?? '-' }}</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('competencycardrequests.show', ['locale' => 'fr', 'id' => $competencyCard->id]) }}" class="button">
            Cliquer ici pour traiter la demande
        </a>
    </p>

    <p>Merci.</p>
</div>

<div class="content" style="padding: 20px 0;">
    <p>Hello,</p>
    <p>A competency card approval request requires your approval.</p>

    <p><strong>Requester</strong>: {{ $requester->name ?? ($requester->fname . ' ' . $requester->lname) }}</p>
    <p><strong>Competency</strong>: {{ $competencyCard->competency_name ?? '-' }}</p>
    <p><strong>Training service</strong>: {{ $competencyCard->training_service ?? '-' }}</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('competencycardrequests.show', ['locale' => 'en', 'id' => $competencyCard->id]) }}" class="button">
            Click here to review the request
        </a>
    </p>

    <p>Thank you.</p>
</div>
@endsection
