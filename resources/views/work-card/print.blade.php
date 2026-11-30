@php
    $printText = function (mixed $value): string {
        $text = trim((string) ($value ?? ''));

        return $text === '' ? __('work_card.print.empty') : $text;
    };

    $printChoice = function (?string $value) use ($printText): string {
        return match ($value) {
            \App\Models\WorkCards::FITNESS_YES => __('app.yes'),
            \App\Models\WorkCards::FITNESS_NO => __('app.no'),
            \App\Models\WorkCards::PLAN_ON_SITE_NA => __('work_card.form.na'),
            default => $printText(null),
        };
    };

    $printShift = function (?string $value) use ($printText): string {
        return match ($value) {
            \App\Models\WorkCards::QUART_DAY => __('work_card.shift.1'),
            \App\Models\WorkCards::QUART_NIGHT => __('work_card.shift.2'),
            default => $printText(null),
        };
    };

    $printUsage = function (?string $value) use ($printText): string {
        return match ($value) {
            \App\Models\WorkCards::USAGE_COMPLIANT => __('work_card.form.compliant'),
            \App\Models\WorkCards::USAGE_NON_COMPLIANT => __('work_card.form.non_compliant_nc'),
            default => $printText(null),
        };
    };

    $printAnswer = function (?string $answer, ?string $type) use ($printText, $printChoice): string {
        if ($type === \App\Models\WorkCardQuestion::TYPE_TEXT) {
            return $printText($answer);
        }

        if (in_array($answer, [
            \App\Models\WorkCards::FITNESS_YES,
            \App\Models\WorkCards::FITNESS_NO,
            \App\Models\WorkCards::PLAN_ON_SITE_NA,
        ], true)) {
            return $printChoice($answer);
        }

        return $printText($answer);
    };

    $printClock = function (mixed $value) use ($printText): string {
        $time = trim((string) ($value ?? ''));
        if ($time === '') {
            return $printText(null);
        }

        return strlen($time) >= 5 ? substr($time, 0, 5) : $time;
    };

    $printHtml = function (mixed $value) use ($printText): string {
        return nl2br(e($printText($value)));
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('work_card.print.filename') }}</title>
    <style>
        @page {
            margin: 14mm 12mm 16mm;
        }

        body, table, td, th, p, li, h1, h2, h3 {
            font-family: "DejaVu Sans", sans-serif;
            color: #1c1c1c;
        }

        body {
            font-size: 10.5px;
            line-height: 1.35;
            margin: 0;
        }

        h1 {
            font-size: 16px;
            margin: 0 0 8px;
            color: #1c1c1c;
        }

        h2 {
            font-size: 12px;
            margin: 14px 0 8px;
            padding: 0 0 3px;
            color: #1c1c1c;
            border-bottom: 3px solid #6c757d;
            page-break-after: avoid;
        }

        h3 {
            font-size: 11px;
            margin: 10px 0 4px;
            color: #1c1c1c;
            page-break-after: avoid;
        }

        .section-start h2 {
            border-bottom-color: #6c757d;
        }

        .section-inspection h2 {
            border-bottom-color: #dc3545;
        }

        .section-planning h2 {
            border-bottom-color: #0d6efd;
        }

        .section-decision h2 {
            border-bottom-color: #198754;
        }

        .section-execution h2 {
            border-bottom-color: #ffc107;
        }

        .section-finish h2 {
            border-bottom-color: #0dcaf0;
        }

        .company {
            font-size: 12px;
            font-weight: bold;
            margin: 0 0 2px;
        }

        table.logos {
            margin: 0 0 8px;
        }

        table.logos td {
            width: 50%;
            vertical-align: middle;
            padding: 0;
            border: 0;
        }

        .logo-left {
            text-align: left;
        }

        .logo-right {
            text-align: right;
        }

        .logo-formula {
            height: 84px;
            width: auto;
        }

        .logo-company {
            max-height: 64px;
            max-width: 180px;
            width: auto;
            height: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .grid td {
            width: 50%;
            vertical-align: top;
            padding: 2px 8px 2px 0;
        }

        table.meta td {
            background-color: #f4f4f4;
            padding: 5px 8px;
        }

        .label {
            font-size: 8.5px;
            color: #555;
            text-transform: uppercase;
        }

        .value,
        .comment,
        .question {
            margin: 0 0 4px;
        }

        .question {
            font-weight: bold;
            margin-top: 6px;
        }

        .comment {
            color: #333;
        }

        table.lines {
            margin: 4px 0 8px;
        }

        table.lines th,
        table.lines td {
            border: 1px solid #bbb;
            padding: 3px 5px;
            vertical-align: top;
            text-align: left;
        }

        table.lines th {
            background-color: #ececec;
            font-weight: bold;
            color: #1c1c1c;
        }

        ol, ul {
            margin: 0 0 6px;
            padding-left: 16px;
        }

        .footer {
            margin-top: 16px;
            padding-top: 6px;
            border-top: 1px solid #ccc;
            font-size: 9px;
            color: #555;
        }
    </style>
</head>
<body>
    @include('work-card.print.header')
    @include('work-card.print.start')
    @include('work-card.print.inspection')
    @include('work-card.print.planning')
    @include('work-card.print.decision')
    @include('work-card.print.execution')
    @include('work-card.print.finish')

    <p class="footer">{{ __('work_card.print.printed_at') }} {{ now()->format('Y-m-d H:i') }}</p>
</body>
</html>
