@extends('layouts.app-pdf')
@section('title', $title ?? 'Attestation de formation')
@section('content')

@php
    // Logique de récupération des données
    $usertr = $user_training;
    $u = $user;
    $date = $user_training->attest_date ? \Carbon\Carbon::parse($user_training->attest_date) : now();
    
    $company = $company ?? null;
    $companyName = $company ? $company->companyName : '';
    
    $training = $training ?? null;
    
    // Logique de mapping des formations
    if($training && $training->prefix == 'APSM-FI-01'){
        $trainingName = 'Loi C-21';
        $duration = '50 min';
    }else if($training && $training->prefix == 'APSM-FI-24'){
        $trainingName = 'Utilisation sécuritaire des transpalettes électriques - théorique';
        $duration = '1h 15min';
    }else if($training && $training->prefix == 'APSM-FI-10'){
        $trainingName = 'SIMDUT 2015';
        $duration = '1.5 h';
    }else if($training && $training->prefix == 'APSM-FI-26'){
        $trainingName = 'Prévenir le harcèlement par la civilité au travail';
        $duration = '60 min';
    }else if($training && $training->prefix == 'APSM-FI-28'){
        $trainingName = 'Risques électriques pour non-électricien';
        $duration = '45 min';
    }else if($training && $training->prefix == 'APSM-FI-29'){
        $trainingName = 'Sécurité des machines pour opérateurs';
        $duration = '45 min';
    }else if($training && $training->prefix == 'APSM-FI-30'){
        $trainingName = 'Utilisation sécuritaire du chariot élévateur - Formation de rappel';
        $duration = '60 min';
    }else if($training && $training->prefix == 'APSM-FI-32'){
        $trainingName = 'La maîtrise du cadenassage';
        $duration = '1.5 h';
    }else if($training && $training->prefix == 'APSM-FI-36'){
        $trainingName = 'Utilisation sécuritaire des palans et ponts roulants (rappel)';
        $duration = '60 min';
    }else{
        $trainingName = $training ? $training->name : '';
        $duration = $training ? $training->duration_th : '';
    }
@endphp

<div class="usertraining-pdfattestation" style="
    position: relative;
    top: 100px;
    height: 100%;
    ">
    
    <!-- Image de fond -->
    @if(isset($background_image_base64) && !empty($background_image_base64))
    <img src="data:image/jpeg;base64,{{ $background_image_base64 }}" style="
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        /* height: 140%; */
        object-fit: cover;
        z-index: 1;
    " alt="Background" />
    @endif
       
    <br><br><br><br><br><br><br><br><br><br><br><br><br><br>
    
    <div style="margin-left:230px; margin-top:60px; position: relative; z-index: 2;">
        <span style="font-size: 17px; font-weight: bold;">
            {{ $usertr->fname }} {{ $usertr->lname }}
        </span>
    </div>

    <div style="margin-left:230px; margin-top:8px; position: relative; z-index: 2;">
        <span style="font-size: 15px;">
            {{ $company->name }}
        </span>
    </div>
    
    <div style="margin-left:230px; margin-top:72px; position: relative; z-index: 2;">
        <span style="font-size: 15px; background-color: white; color:blue; font-weight:bold">
            {{ $trainingName }}
        </span>
    </div>
    
    <div style="margin-left:740px; margin-top:12px; position: relative; z-index: 2;">
        <span style="font-size: 15px; background-color: white">
            {{ $duration }}
        </span>
    </div>
   
    <div style="margin-top: 82px; position: relative; z-index: 2;">   
        <div style="
            float: left;
            margin-left: 197px;
            text-align: center;
            width: 20%;
            ">
            <span style="font-size:17px; font-weight: bold;">
                @php 
                    $datestr = $date->format('d M Y');
                    $datestr = str_replace(['Feb', 'Apr', 'May', 'Jun', 'Jul'], ['Fev', 'Avr', 'Mai', 'Jui', 'Juil'], $datestr);
                    echo $datestr; 
                @endphp
            </span>
            <br>
            <br>
        </div>
    </div>
</div>
@endsection