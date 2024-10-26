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
</head>

<body id="body">
    
    @yield('content')

</body>

</html>