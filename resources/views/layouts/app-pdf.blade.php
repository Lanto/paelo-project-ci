<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon icon-->
    <link rel="shortcut icon" href="{{url('assets/images/favicon.svg')}}" type="image/x-icon">

    <!-- Style app -->
    <link rel="stylesheet" href="{{ url ('assets/css/app-pdf.css') }}" />

    <!-- Title -->
    <title>{{ config('app.name', 'Paelo') }} - @yield('title')</title>
    <style>
        @page {
            margin: 0;
        }
        body {
            margin: 0;
            font-family:'Cormorant Garamond', serif;
            position: relative;
        }

        .background {
            position: absolute;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .certificate-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            padding: 0;
        }

        .title {
            position: absolute;
            top: 100px;
            width: 100%;
            text-align: center;
            font-size: 25px;
            font-weight: bold;
            
        }

        .subtitle {
            position: absolute;
            top: 190px;
            width: 100%;
            text-align: center;
            font-size: 16px;
            text-transform: uppercase;
        }

        .recipient {
            position: absolute;
            top: 260px;
            width: 100%;
           
            text-align: center;
        }

        .recipient h2 {
            font-size: 40px;
        }

        .description {
            position: absolute;
            top: 375px;
            width: 100%;
            text-align: center;
            font-size: 15px;
            text-transform: uppercase;
        }

        .training {
            position: absolute;
            top: 400px;
            width: 100%;
            text-align: center;
            font-size: 13px;
        }

        .date {
            position: absolute;
            top: 550px;
            left: 150px;
            font-size: 15px;
        }

        .valid {
            position: absolute;
            top: 585px;
            left: 150px;
            font-size: 15px;
        }
        .uppercase-text {
            position: absolute;
            bottom: 175px;
            left: 400px;
            font-size: 25px;
            text-transform: uppercase;
        }

        .uppercase-image {
            position: absolute;
            bottom: 130px;
            left: 800px;
            width: 150%;
            text-transform: uppercase;
        }
        .uppercase-image_cert {
            position: absolute;
            top: 10px;
           
            width: 150%;
            
        }
        .signature-label {
            position: absolute;
            bottom: 155px;
            left: 300px;
            font-size: 12px;
        }
    </style>
</head>

<body id="body">
    


<div class="content">
    @yield('content')
</div>


</body>

</html>