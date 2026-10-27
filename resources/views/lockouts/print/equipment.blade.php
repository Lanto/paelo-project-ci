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
                <span class="text-center border rounded p-2 d-inline-block">{{ $lockout->mechanismGroups()->sum('count') }}</span>&nbsp;Mécanismes | mechanisms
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
        @foreach ($lockout->mechanismGroups() as $group)
            <tr>
                <td class="text-center align-middle">{{ $loop->iteration }}</td>
                <td class="text-center align-middle">
                    @include('lockouts.print._image', [
                        'src' => $group['mechanism']->icon,
                        'alt' => $group['mechanism']->type,
                        'title' => $group['mechanism']->title,
                        'style' => 'max-width:50px',
                    ])
                </td>
                <td class="align-middle">{{ $group['mechanism']->type }}</td>
                <td class="text-center align-middle">{{ $group['count'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
