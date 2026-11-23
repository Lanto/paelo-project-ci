<div class="section-banner">Materiel requis / Material required</div>

<table class="plain">
    <tr>
        <td style="width:50%;">
            <span class="count-box">{{ $lockout->devicesWithLockpad()->count() }}</span>Cadenas | Padlock
        </td>
        <td style="width:50%;">
            <span class="count-box">{{ $lockout->mechanismGroups()->sum('count') }}</span>Mécanismes | mechanisms
        </td>
    </tr>
</table>

<table class="sheet">
    <thead>
        <tr>
            <th class="center" style="width:8%;">#</th>
            <th class="center" style="width:22%;">Icône</th>
            <th style="width:48%;">Type de mécanisme</th>
            <th class="center" style="width:22%;">Number</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($lockout->mechanismGroups() as $group)
            <tr>
                <td class="center">{{ $loop->iteration }}</td>
                <td class="center">
                    @include('lockouts.print._image', [
                        'src' => $group['mechanism']->icon,
                        'alt' => $group['mechanism']->type,
                        'title' => $group['mechanism']->title,
                        'max' => 96,
                        'style' => 'max-width:48px; max-height:40px;',
                    ])
                </td>
                <td>{{ $group['mechanism']->type }}</td>
                <td class="center">{{ $group['count'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
