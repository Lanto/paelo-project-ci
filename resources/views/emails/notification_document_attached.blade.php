@extends('emails.base')

@section('header-title')
    Notification - Document joint à la formation / Document attached to the training
@endsection

@section('content')
{{-- Version française --}}
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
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
            @foreach ($documents as $fileName => $filePath)
                <div style="margin: 10px 0; padding: 10px; background-color: #f5f5f5; border-radius: 4px;">
                    <span style="font-size: 16px; color: #333; display: block; margin-bottom: 5px;">
                        {{ $fileName }}
                    </span>
                    @if(isset($documentUrls[$fileName]))
                        <a href="{{ $documentUrls[$fileName] }}" 
                           style="display: inline-block; padding: 8px 16px; background-color: #1976d2; color: white; text-decoration: none; border-radius: 4px; font-size: 14px; margin-top: 5px;">
                            Télécharger
                        </a>
                    @endif
                </div>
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
            @foreach ($documents as $fileName => $filePath)
                <div style="margin: 10px 0; padding: 10px; background-color: #f5f5f5; border-radius: 4px;">
                    <span style="font-size: 16px; color: #333; display: block; margin-bottom: 5px;">
                        {{ $fileName }}
                    </span>
                    @if(isset($documentUrls[$fileName]))
                        <a href="{{ $documentUrls[$fileName] }}" 
                           style="display: inline-block; padding: 8px 16px; background-color: #1976d2; color: white; text-decoration: none; border-radius: 4px; font-size: 14px; margin-top: 5px;">
                            Download
                        </a>
                    @endif
                </div>
            @endforeach
            </p>
        </div>

        <div style="margin-bottom: 15px;">
            <p style="margin: 5px 0;"><strong>{{__("app.training_name", [], 'en')}} :</strong><br>
            <span style="font-size: 16px; color: #333;">{{ $training->name }}</span></p>
        </div>
    </div>
</div>
@endsection 