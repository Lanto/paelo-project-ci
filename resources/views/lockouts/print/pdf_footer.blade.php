<table class="table" style="width:100%; font-size:10px">
    <tr>
        <td style="width:33.33%; text-align:left">
            <div>{{ auth()->user()->name }}</div>
        </td>
        <td style="width:33.33%; text-align:center">
            <div>Page {PAGENO}/{nbpg}</div>
        </td>
        <td style="width:33.33%; text-align:right">
            <div>{{ config('app.name') }}</div>
        </td>
    </tr>
</table>
