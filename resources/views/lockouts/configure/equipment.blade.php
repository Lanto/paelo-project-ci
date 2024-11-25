<div class="row">
    <div class="col-md-12">
        <h4 class="text-center">Materiel requis / Material required</h4>
    </div>
</div>
<div class="row">
    <div class="col-6 text-left">
        <h4>
            <span class="text-center border rounded p-2">{{ $lockout->devicesWithLockpad()->count() }}</span>&nbsp;Cadenas | Padlock
        </h4>
    </div>
    <div class="col-6 text-left"> 
        <h4>
            <span class="text-center border rounded p-2">{{ $lockout->devicesWithMechanism()->count() }}</span>&nbsp;Mécanismes | mechanisms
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
        @foreach ($lockout->devicesWithMechanism()->unique('itemable.mechanism_id') as $item)
            <tr>
                <td>{{ $loop->index + 1 }}</td>
                <td>
                    <img src="{{ $item->itemable->mechanism->icon }}" alt="{{ $item->itemable->mechanism->type }}" title="{{ $item->itemable->mechanism->title }}" class="img-fluid" style="max-width: 50px;">
                </td>
                <td>{{ $item->itemable->mechanism->type }}</td>
                <td>
                    {{ $lockout->devicesWithMechanism()->filter(function($_item) use ($item) {
                        return $item->itemable->mechanism_id === $_item->itemable->mechanism_id;
                    })->count() }}
                </td>
            </tr>
        @endforeach
    </tbody>

</table>

