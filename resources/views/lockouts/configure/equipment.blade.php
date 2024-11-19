<div class="row">
    <div class="col-md-12">
        <h4 class="text-center">Materiel requis / Material required</h4>
    </div>
</div>
<div class="row">
    <div class="col-6 text-left">
        <h4>
            <span class="text-center border rounded p-2">{{ $lockout->devices->where('need_lockpad', true)->count() }}</span>&nbsp;Cadenas | Padlock
        </h4>
    </div>
    <div class="col-6 text-left"> 
        <h4>
            <span class="text-center border rounded p-2">{{ $lockout->devices->filter(function($device) {
                return $device->mechanism !== null;
            })->count() }}</span>&nbsp;Mécanismes | mechanisms
        </h4>
    </div>
</div>

{{-- table to list mechanisms with column icon, type and number, mechanisms need to be distinct --}}
<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Icon</th>
            <th>Type</th>
            <th>Number</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($lockout->devices->filter(function($device) {
            return $device->mechanism !== null;
        })->unique('mechanism.id') as $key => $device)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>
                    <img src="{{ $device->mechanism->icon }}" alt="{{ $device->mechanism->type }}" title="{{ $device->mechanism->title }}" class="img-fluid" style="max-width: 50px;">
                </td>
                <td>{{ $device->mechanism->type }}</td>
                <td>
                    {{ $lockout->devices->filter(function($_device) use ($device) {
                        return $device->mechanism_id === $_device->mechanism_id;
                    })->count() }}
                </td>
            </tr>
        @endforeach
    </tbody>

</table>

