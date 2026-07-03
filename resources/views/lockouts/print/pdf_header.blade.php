<table class="table" style="width:100%; font-size:10px; margin-left: 20px; margin-right: 20px; border-bottom: 1px solid #000;">
    <tr>
        <td style="width:33.33%; text-align:left">
            <div>{{ __('lockouts.label.printed_at') }} : {{ now()->format('d/m/Y H:i') }}</div>
        </td>
        <td style="width:33.33%; text-align:center">
            {{-- <div>{{ $lockout->code }}_{{ $lockout->version }}.pdf</div> --}}
            <div><span class="pageNumber"></span> / <span class="totalPages"></span></div>
        </td>
        <td style="width:33.33%; text-align:right">
            <div>Par/By : {{ auth()->user()->name }}</div>
            {{-- <div>{{ __('lockouts.label.version') }} : {{ $lockout->version }}</div> --}}
        </td>
    </tr>
</table>


