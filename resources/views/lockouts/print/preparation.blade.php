<div class="col-12">
    <h4 class="text-center">Préparation et arrêt / Preparation and shutdown</h4>
</div>
<div class="row py-3">
    <div class="col-12">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>{{ __("notes.table.order") }}</th>
                <th>{{ __("notes.table.label") }}</th>
            </tr>
            </thead>
            <tbody>
                @foreach ($lockout->notesPreparation as $note)
                    <tr>
                        <td>{{ $note->pivot->order }}</td>
                        <td class="note-label-full">{!! $note->labelFull !!}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
