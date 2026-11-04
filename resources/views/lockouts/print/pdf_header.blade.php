@php
    $printer = auth()->user();
    $printerName = '';
    if ($printer) {
        $printerName = trim((string) ($printer->full_name ?? ''));
        if ($printerName === '') {
            $printerName = (string) ($printer->name ?? '');
        }
    }
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #000;
        }
        table { width: 100%; border-collapse: collapse; }
        td {
            color: #000;
            font-size: 9px;
            padding: 0 2px 3px;
            border-bottom: 1px solid #000;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <td style="width:42%; text-align:left;">Imprimé le/Printed:{{ now()->format('d M Y H:i:s') }}</td>
            <td style="width:16%; text-align:center;">Page <span class="pageNumber"></span>/<span class="totalPages"></span></td>
            <td style="width:42%; text-align:right;">Par/By : {{ $printerName }}</td>
        </tr>
    </table>
</body>
</html>
