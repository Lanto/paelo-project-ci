<table class="table" style="width:100%; font-size:10px; margin-left: 20px; margin-right: 20px; border-top: 1px solid #000;">
    <tr>
        <td style="width:33.33%; text-align:left">
            <div>Par/By : {{ auth()->user()->name }}</div>
        </td>
        <td style="width:33.33%; text-align:center">
            <div><span class="pageNumber"></span> / <span class="totalPages"></span></div>
        </td>
        <td style="width:33.33%; text-align:right">
            <div>{{ config('app.name') }}</div>
        </td>
    </tr>
</table>
