<div class="col-12">
    <h4 class="text-center">Metiers / Trades</h4>
</div>
<div class="row py-3">
    <table class="table">
        <thead>
            <tr>
                <th>{{ __("trades.table.order") }}</th>
                <th>{{ __("trades.table.name") }}</th>
                <th>{{ __("trades.table.details") }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($lockout->trades as $trade)
                <tr>
                    <td>{{ $trade->pivot->order }}</td>
                    <td>{{ $trade->name }}</td>
                    <td>{{ $trade->details }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
