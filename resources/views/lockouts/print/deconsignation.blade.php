<div class="section-banner">Déconsignation et remise en service / Lock removal and return to service</div>

<table class="sheet">
    <thead>
        <tr>
            <th style="width:12%;">Order</th>
            <th>Note</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($lockout->notesDeconsignation as $note)
            <tr>
                <td>{{ $note->pivot->order }}</td>
                <td>@include('lockouts.print._note', ['note' => $note])</td>
            </tr>
        @endforeach
    </tbody>
</table>
