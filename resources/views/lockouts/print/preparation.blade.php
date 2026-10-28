<div class="section-banner">Préparation, avis et arrêt de l'équipement / Preparation, notification and shutdown</div>

<table class="sheet">
    <thead>
        <tr>
            <th style="width:12%;">Order</th>
            <th>Note</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($lockout->notesPreparation as $note)
            <tr>
                <td>{{ $note->pivot->order }}</td>
                <td>@include('lockouts.print._note', ['note' => $note])</td>
            </tr>
        @endforeach
    </tbody>
</table>
