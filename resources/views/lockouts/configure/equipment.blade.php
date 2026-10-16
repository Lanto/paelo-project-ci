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
            <span class="text-center border rounded p-2">{{ $lockout->mechanismGroups()->sum('count') }}</span>&nbsp;Mécanismes | mechanisms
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
        @foreach ($lockout->mechanismGroups() as $group)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <img src="{{ $group['mechanism']->icon }}" alt="{{ $group['mechanism']->type }}" title="{{ $group['mechanism']->title }}" class="img-fluid" style="max-width: 50px;">
                </td>
                <td>{{ $group['mechanism']->type }}</td>
                <td>{{ $group['count'] }}</td>
            </tr>
        @endforeach
    </tbody>

</table>

