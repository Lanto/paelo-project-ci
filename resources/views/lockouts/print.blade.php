<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ trans('lockouts.lockout_filename') }}</title>
    @include('lockouts.print._styles')
</head>
<body>
    @include('lockouts.print.header')
    @include('lockouts.print.control')
    @include('lockouts.print.equipment')
    @include('lockouts.print.trades')
    @include('lockouts.print.preparation')
    @include('lockouts.print.consignation')
    @include('lockouts.print.deconsignation')
    @include('lockouts.print.deficiencies')

    @if ($linkedLockout)
        <div class="page-break-before"></div>
        <div class="linked-title">{{ __('lockouts.linked_lockout') }}</div>
        @php
            $lockout = $linkedLockout;
        @endphp
        @include('lockouts.print.header')
        @include('lockouts.print.control')
        @include('lockouts.print.equipment')
        @include('lockouts.print.trades')
        @include('lockouts.print.preparation')
        @include('lockouts.print.consignation')
        @include('lockouts.print.deconsignation')
        @include('lockouts.print.deficiencies')
    @endif
</body>
</html>
