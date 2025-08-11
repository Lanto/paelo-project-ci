@extends('emails.base')

@section('content')
{{-- Version française --}}
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <div class="header">
        <h1>{{__("mail_training.new_training_demand_title", [], 'fr')}} <br> {{__("mail_training.new_training_demand_title", [], 'en')}}</h1>
    </div>

    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">{{__("mail_training.bonjour", [], 'fr')}} <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
        Vous avez été invité à participer à une formation qui va se faire en présentiel.
        Veuillez prendre contact avec formateur pour plus d'informations.
    </p>

    <div style="background-color: #e3f2fd; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #1976d2; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <p><span style="font-size: 18px; color: #1976d2; font-weight: bold; margin: 0;">{{__("app.training_name", [], 'fr')}} :</span> {{ $training_name }}</p>
        
        <p style="margin: 15px 0 5px 0;"><strong>Nom du Formateur :</strong> {{ $trainer_name }}</p>

        <div style="display: flex; margin: 10px 0;">
            <div style="flex: 1;">
                <p style="margin: 5px 0;"><strong>Date de début :</strong>
                {{ $start_date }}</p>
            </div>
            <div style="flex: 1;">
                <p style="margin: 5px 0;"><strong>Date de fin :</strong>
                {{ $end_date ?? 'Non défini' }}</p>
            </div>
        </div>

        <div style="display: flex; margin: 10px 0;">
            <div style="flex: 1;">
                <p style="margin: 5px 0;"><strong>Heure de début :</strong>
                {{ $time_start }} </p>
            </div>
            <div style="flex: 1;">
                <p style="margin: 5px 0;"><strong>Heure de fin :</strong>
                {{  $time_stop ?? 'Non défini' }} </p>
            </div>
        </div>

        <p style="margin: 15px 0 5px 0;"><strong>Lieu de la formation :</strong>
        {{ $location ?? 'Non défini' }}</p>
    </div>

    <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #f57c00;">
        <p style="color: #f57c00; font-weight: bold; margin: 0 0 15px 0; font-size: 16px;">Note :</p>
        <p style="font-size: 16px; margin: 10px 0 0 0; color: #333;">
            S’il manque des informations ou pour avoir plus d’informations, veuillez prendre contact avec votre formateur ou avec un responsable de votre compagnie. Vous pouvez ajouter cet évènement à votre calendrier. Dans le cas où il manque l’heure dans l’invitation, nous vous recommandons de contacter d’abord votre formateur avant de l’ajouter dans votre calendrier.
        </p>
    </div>
</div>

{{-- English Version --}}
<div class="content" style="padding: 20px 0;">
    <h2 style="color: #333; font-size: 20px; margin-bottom: 25px;">{{__("mail_training.bonjour", [], 'en')}} <span style="color: #1976d2;">{{ $user->fname }}</span>,</h2>

    <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
        You have been invited to participate in a presential training.
        Please, get in touch with your trainer for more information.
    </p>

    <div style="background-color: #e3f2fd; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #1976d2; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <p><span style="font-size: 18px; color: #1976d2; font-weight: bold; margin: 0;">{{__("app.training_name", [], 'en')}} :</span> {{ $training_name }}</p>

        <div style="margin: 15px 0;">
            <p style="margin: 5px 0;"><strong>Name of the trainer:</strong>
            {{ $trainer_name }}</p>
        </div>

        <div style="display: flex; margin: 10px 0;">
            <div style="flex: 1;">
                <p style="margin: 5px 0;"><strong>Start date:</strong>
                {{ $start_date }}</p>
            </div>
            <div style="flex: 1;">
                <p style="margin: 5px 0;"><strong>End date:</strong>
                {{ $end_date ?? 'Not defined' }}</p>
            </div>
        </div>

        <div style="display: flex; margin: 10px 0;">
            <div style="flex: 1;">
                <p style="margin: 5px 0;"><strong>Start time:</strong>
                {{ $time_start }}</p>
            </div>
            <div style="flex: 1;">
                <p style="margin: 5px 0;"><strong>End time:</strong>
                {{ $time_stop ?? 'Not defined' }}</p>
            </div>
        </div>

        <div style="margin: 15px 0;">
            <p style="margin: 5px 0;"><strong>Training Location:</strong>
            {{ $location ?? 'Not defined' }}</p>
        </div>
    </div>

    <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #f57c00;">
        <p style="color: #f57c00; font-weight: bold; margin: 0 0 15px 0; font-size: 16px;">Note :</p>
        <p style="font-size: 16px; margin: 10px 0 0 0; color: #333;">
            If any information is missing or if you want more information, please contact your trainer or a manager at your company. You can add this event to your calendar. If the time is missing from the invitation, we recommend that you first contact your trainer before adding it to your calendar.
        </p>
    </div>


</div>

<div class="footer" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; text-align: center; color: #666;">
    <p style="margin: 0;">© {{ date('Y') }} {{ config('app.name') }}. {{__("mail_training.tous_droits_reserves")}}</p>
    <p style="margin: 10px 0 0 0; font-size: 12px;">
        <a href="{{ url('/unsubscribe?email=' . $user->email) }}" style="color: #666; text-decoration: underline;">{{__("other.cliquer_ici_pour_vous_desabonner")}}</a>
    </p>
</div>
@endsection 