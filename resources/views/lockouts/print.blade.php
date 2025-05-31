<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ trans('lockouts.lockout_filename') }}</title>

    <!-- Bootstrap 5 CSS -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
    <link rel="stylesheet" href="http://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/css/bootstrap.css">
    <link rel="stylesheet" href="http://<?php echo $_SERVER['HTTP_HOST']; ?>/assets/css/style.css">

    <!-- Styles personnalisés pour l'impression -->
    <style>
        @media print {
            margin: 0;
            padding: 0;

            h2 {
                font-size: 1.2rem;
            }
            h3 {
                font-size: 1rem;
            }
        }
        .page-break-before {
            page-break-before: always;
        }
        table.no-border {
            border-color: #fff !important;
        }

    </style>
</head>

<body>
    <div class="container-fluid">
        @include('lockouts.print.header')
        <div class="page-break-before"></div>
        @include('lockouts.print.control')
        <div class="page-break-before"></div>
        @include('lockouts.print.equipment')
        <div class="page-break-before"></div>
        @include('lockouts.print.trades')
        <div class="page-break-before"></div>
        @include('lockouts.print.preparation')
        <div class="page-break-before"></div>
        @include('lockouts.print.consignation')
        <div class="page-break-before"></div>
        @include('lockouts.print.deconsignation')
        <div class="page-break-before"></div>
        @include('lockouts.print.deficiencies')
        <div class="page-break-before"></div>
        @if($linkedLockout)
            <h2 class="text-center mb-4">{{ __('lockouts.linked_lockout') }}</h2>
            @php
                $lockout = $linkedLockout;
            @endphp
            @include('lockouts.print.header')
            <div class="page-break-before"></div>
            @include('lockouts.print.control')
            <div class="page-break-before"></div>
            @include('lockouts.print.equipment')
            <div class="page-break-before"></div>
            @include('lockouts.print.trades')
            <div class="page-break-before"></div>
            @include('lockouts.print.preparation')
            <div class="page-break-before"></div>
            @include('lockouts.print.consignation')
            <div class="page-break-before"></div>
            @include('lockouts.print.deconsignation')
            <div class="page-break-before"></div>
            @include('lockouts.print.deficiencies')
        @endif
    </div>
</body>

</html>




