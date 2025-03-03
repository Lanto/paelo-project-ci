<table class="table" style="width:100%; font-size:10px">
    <tr>
        <td style="width:33.33%; text-align:left">
            <div>{{ $lockout->code }}_{{ $lockout->version }}.pdf</div>
        </td>
        <td style="width:33.33%; text-align:center">
            <div>{{ __('lockouts.label.label.printed_at') }} : {{ now()->format('d/m/Y H:i') }}</div>
        </td>
        <td style="width:33.33%; text-align:right">
            <div>{{ __('lockouts.label.label.version') }} : {{ $lockout->version }}</div>
        </td>
    </tr>
</table>


