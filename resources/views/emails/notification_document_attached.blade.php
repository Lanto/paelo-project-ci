@extends('emails.base')

@section('content')
{{-- Version française --}}
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <div class="header">
        <h1>Notification - Document joint à la formation / Document attached to the training</h1>
    </div>

    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">{{__("mail_training.bonjour", [], 'fr')}} <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
        Un utilisateur a déposé un document à une formation dans <strong>{{ $user->company->name ?? 'votre compagnie' }}</strong> :
    </p>

    <div style="background-color: #e3f2fd; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #1976d2; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <p style="font-size: 18px; color: #1976d2; font-weight: bold; margin: 0 0 15px 0;">Détails du document déposé :</p>

        <div style="margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>Nom d'utilisateur :</strong><br>
            <span style="font-size: 16px; color: #333;">{{ $userAssigned->fname ?? '' }} {{ $userAssigned->lname ?? '' }}</span></p>
        </div>

        <div style="margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>Document joint :</strong><br>
            @foreach ($documents as $document)
                <span style="font-size: 16px; color: #333;">{{ basename($document) }}</span><br>
            @endforeach
            </p>
        </div>

        <div style="margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>{{__("app.training_name", [], 'fr')}} :</strong><br>
            <span style="font-size: 16px; color: #333;">{{ $training->name }}</span></p>
        </div>
    </div>
</div>

{{-- English Version --}}
<div class="content" style="padding: 20px 0;">
    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">{{__("mail_training.bonjour", [], 'en')}} <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
        A user has completed a training in <strong>{{ $data['userTraining']->user->company->name ?? 'your company' }}</strong> :
    </p>

    <div style="background-color: #e3f2fd; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #1976d2; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <p style="font-size: 18px; color: #1976d2; font-weight: bold; margin: 0 0 15px 0;">Document Attached Details :</p>

        <div style="margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>User Name :</strong><br>
            <span style="font-size: 16px; color: #333;">{{ $userAssigned->fname ?? '' }} {{ $userAssigned->lname ?? '' }}</span></p>
        </div>

        <div style="margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>Document Attached :</strong><br>
            @foreach ($documents as $document)
                <span style="font-size: 16px; color: #333;">{{ basename($document) }}</span><br>
            @endforeach
            </p>
        </div>

        <div style="margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>{{__("app.training_name", [], 'en')}} :</strong><br>
            <span style="font-size: 16px; color: #333;">{{ $training->name }}</span></p>
        </div>
    </div>
</div>

<div class="footer" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; text-align: center; color: #666;">
    <p style="margin: 0;">© {{ date('Y') }} {{ config('app.name') }}. {{__("mail_training.tous_droits_reserves")}}</p>
    <p style="margin: 10px 0 0 0; font-size: 12px;">
        <a href="{{ url('/unsubscribe?email=' . $user->email) }}" style="color: #666; text-decoration: underline;">{{__("other.cliquer_ici_pour_vous_desabonner")}}</a>
    </p>
</div>
@endsection 