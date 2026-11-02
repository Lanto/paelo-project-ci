<div class="section-banner">Metiers / Trades</div>

<table class="sheet">
    <thead>
        <tr>
            <th style="width:12%;">Order</th>
            <th style="width:38%;">Note</th>
            <th>Details / Détails</th>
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
