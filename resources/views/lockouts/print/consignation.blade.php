<div class="section-banner">Consignation, contrôle et vérification / Lockout, control and verification</div>

<table class="sheet consignation-table">
    <thead>
        <tr>
            <th rowspan="2" style="width:4%;">N°</th>
            <th rowspan="2" style="width:12%;">Identifiant</th>
            <th style="width:11%;">Icons</th>
            <th rowspan="2" style="width:11%;">Emplacements</th>
            <th rowspan="2" style="width:14%;">Instructions</th>
            <th rowspan="2" style="width:9%;">Image</th>
            <th style="width:13%;">Position<br>Consignation</th>
            <th rowspan="2" style="width:7%;">Cadenas<br>Padlock</th>
            <th rowspan="2" style="width:8%;">Mechanism</th>
            <th colspan="2" style="width:11%;">Initial</th>
        </tr>
        <tr>
            <th>Energies</th>
            <th>Position<br>Operation</th>
            <th class="nowrap">Test</th>
            <th class="nowrap">Déc</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($lockout->allItems as $item)
            @if ($lockout->isDevice($item))
                @php
                    $device = $item->itemable;
                    $instruction = $item->resolvedInstruction();
                    $positionCad = $item->resolvedPositionCad();
                    $positionOperation = $item->resolvedPositionOperation();
                    $mechanism = $item->resolvedMechanism();
                    $deviceImage = $device->getRawOriginal('image');
                @endphp
                <tr>
                    <td class="center">{{ $item->order }}</td>
                    <td>{{ $device->device_id }}</td>
                    <td class="center">
                        @include('lockouts.print._image', [
                            'src' => $device->icon?->icon,
                            'alt' => $device->icon?->description ?? '',
                            'max' => 96,
                            'style' => 'max-width:28px; max-height:28px;',
                        ])
                        @include('lockouts.print._bilingual', [
                            'fr' => $device->icon?->description_fr,
                            'en' => $device->icon?->description_en,
                        ])
                        @include('lockouts.print._bilingual', [
                            'fr' => $device->energy?->label_fr,
                            'en' => $device->energy?->label_en,
                        ])
                    </td>
                    <td>{{ $device->emplacement }}</td>
                    <td>
                        @include('lockouts.print._bilingual', [
                            'fr' => $instruction?->label_fr,
                            'en' => $instruction?->label_en,
                        ])
                    </td>
                    <td class="center">
                        @if ($deviceImage)
                            @include('lockouts.print._image', [
                                'src' => \App\Models\Devices::PUBLIC_STORAGE.$deviceImage,
                                'alt' => $device->device_id,
                                'max' => 96,
                                'style' => 'max-width:42px; max-height:42px;',
                            ])
                        @endif
                    </td>
                    <td>
                        @include('lockouts.print._bilingual', [
                            'fr' => $positionCad?->label_fr,
                            'en' => $positionCad?->label_en,
                        ])
                        @if ($positionOperation)
                            <div style="margin-top:3px;">
                                @include('lockouts.print._bilingual', [
                                    'fr' => $positionOperation->label_fr,
                                    'en' => $positionOperation->label_en,
                                ])
                            </div>
                        @endif
                    </td>
                    <td class="center">
                        @if (! $device->need_lockpad)
                            <span class="padlock-no">&#10005;</span>
                        @endif
                    </td>
                    <td class="center">
                        @if ($mechanism)
                            @include('lockouts.print._image', [
                                'src' => $mechanism->icon,
                                'alt' => $mechanism->type,
                                'title' => $mechanism->title,
                                'max' => 96,
                                'style' => 'max-width:32px; max-height:32px;',
                            ])
                        @endif
                    </td>
                    <td class="initial">&nbsp;</td>
                    <td class="initial">&nbsp;</td>
                </tr>
            @elseif ($lockout->isNote($item))
                <tr>
                    <td class="center">{{ $item->order }}</td>
                    <td colspan="10">
                        @include('lockouts.print._note', ['note' => $item->itemable])
                    </td>
                </tr>
            @endif
        @endforeach
    </tbody>
</table>
