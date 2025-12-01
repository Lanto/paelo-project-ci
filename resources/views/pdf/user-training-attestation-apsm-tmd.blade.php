@extends('layouts.app-pdf')
@section('title', $title)
@section('content')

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
        height: 140%;
        object-fit: cover;
        z-index: 1;
    " alt="Background" />
    @endif
       
<br><br><br><br><br><br><br><br><br><br><br><br><br><br>
    <div style="margin-left:150px; margin-top: 248px; position: relative; z-index: 2;">
            <span style="font-size: 16px;">
                {{ $user->fname }} {{ $user->lname }}
            </span>
    </div>

    <div style="margin-top: 72px; position: relative; z-index: 2;">   
        <div style="
            float: left;
            margin-left: 70px;
            text-align: center;
            width: 20%;
            ">
                <span style="font-size: 12px;">
                    @php
                        $attestDate = $user_training->attest_date ? \Carbon\Carbon::parse($user_training->attest_date) : now();
                        $datestr = $attestDate->format('d M Y');
                        $datestr = str_replace(['Feb', 'Apr', 'May', 'Jun', 'Jul'], ['Fev', 'Avr', 'Mai', 'Jui', 'Juil'], $datestr);
                        echo $datestr;
                    @endphp
                </span>
                <br>
                <br>
        </div>
        <div style="
            float: left;
            margin-left: 280px;
            margin-top: 12px;
            text-align: center;
            width: 20%;
            ">
                <span style="font-size: 12px;">
                    @php
                        $refreshDate = $user_training->attest_date ? \Carbon\Carbon::parse($user_training->attest_date)->addYears(2) : now()->addYears(2);
                        $dateR = $refreshDate->format('d M Y');
                        $dateR = str_replace(['Feb', 'Apr', 'May', 'Jun', 'Jul'], ['Fev', 'Avr', 'Mai', 'Jui', 'Juil'], $dateR);
                        echo $dateR;
                    @endphp
                </span>
                <br>
                <br>
        </div>
    </div>

    <div style="margin-top: 0px;">   
    </div>
</div>
@endsection 