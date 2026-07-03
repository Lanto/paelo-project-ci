<div class="row">
    <div class="col-12">
        <h4 class="text-center">Materiel requis / Material required</h4>
    </div>
</div>
<table class="table no-border" style="width:100%">
    <tr>
        <td style="width:50%">
            <h4>
                <span class="text-center border rounded p-2 d-inline-block">{{ $lockout->devicesWithLockpad()->count() }}</span>&nbsp;Cadenas | Padlock
            </h4>
        </td>
        <td style="width:50%">
            <h4>
                <span class="text-center border rounded p-2 d-inline-block">{{ $lockout->devicesWithMechanism()->count() }}</span>&nbsp;Mécanismes | mechanisms
            </h4>
        </td>
    </tr>
</table>

<table class="table table-bordered" style="width:100%">
    <thead>
        <tr>
            <th class="text-center" style="width:10%">#</th>
            <th class="text-center" style="width:20%">Icon</th>
            <th class="text-center" style="width:45%">Type</th>
            <th class="text-center" style="width:25%">Number</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($lockout->devicesWithMechanism()->unique('itemable.mechanism_id') as $item)
            <tr>
                <td class="text-center align-middle">{{ $loop->index + 1 }}</td>
                <td class="text-center align-middle">
                    @include('lockouts.print._image', [
                        'src' => $item->itemable->mechanism->icon,
                        'alt' => $item->itemable->mechanism->type,
                        'title' => $item->itemable->mechanism->title,
                        'style' => 'max-width:50px',
                    ])
                </td>
                <td class="align-middle">{{ $item->itemable->mechanism->type }}</td>
                <td class="text-center align-middle">
                    {{ $lockout->devicesWithMechanism()->filter(function($_item) use ($item) {
                        return $item->itemable->mechanism_id === $_item->itemable->mechanism_id;
                    })->count() }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
