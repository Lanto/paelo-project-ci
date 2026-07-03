<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ trans('lockouts.lockout_filename') }}</title>

    @include('lockouts.print._styles')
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




