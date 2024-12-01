<div class="col-12">
    <h4 class="text-center">Déconsignation / Deconsignation</h4>
</div>
<div class="row border py-3">
    <div class="col-12">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>{{ __("notes.table.order") }}</th>
                <th>{{ __("notes.table.label") }}</th>
            </tr>
            </thead>
            <tbody>
                @foreach ($lockout->notesDeconsignation as $note)
                    <tr>
                        <td>{{ $note->pivot->order }}</td>
                        <td>{{ $note->label }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
