@extends('emails.base')

@section('header-title')
    Demande d'approbation de document général / General Document Approval Request
@endsection

@section('content')
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <p>Bonjour,</p>
    <p>Une demande d'approbation de document général nécessite votre validation.</p>

    <p><strong>{{ __('employer_documents.document') }}</strong> : {{ optional($document->document)->name ?? '-' }}</p>
    <p><strong>{{ __('employer_documents.employer') }}</strong> : {{ optional($document->employer)->name ?? '-' }}</p>
    <p><strong>{{ __('employer_documents.establishment') }}</strong> : {{ optional($document->establishment)->name ?? '-' }}</p>
    <p><strong>{{ __('employer_documents.date') }}</strong> : {{ optional($document->date)->format('Y-m-d') }}</p>
    <p><strong>{{ __('employer_documents.validity') }}</strong> : {{ optional($document->validity)->format('Y-m-d') }}</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('login', ['locale' => 'fr']) }}" class="button">Cliquez ici pour vous connecter</a>
    </p>

    <p>Merci.</p>
</div>

<div class="content" style="padding: 20px 0;">
    <p>Hello,</p>
    <p>A general document approval request requires your validation.</p>

    <p><strong>Document</strong>: {{ optional($document->document)->name ?? '-' }}</p>
    <p><strong>Employer</strong>: {{ optional($document->employer)->name ?? '-' }}</p>
    <p><strong>Establishment</strong>: {{ optional($document->establishment)->name ?? '-' }}</p>
    <p><strong>Date</strong>: {{ optional($document->date)->format('Y-m-d') }}</p>
    <p><strong>Validity Date</strong>: {{ optional($document->validity)->format('Y-m-d') }}</p>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ route('login', ['locale' => 'en']) }}" class="button">Click here to login</a>
    </p>

    <p>Thank you.</p>
</div>
@endsection
