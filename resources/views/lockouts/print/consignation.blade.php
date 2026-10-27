<div class="row">
    <div class="col-12">
        <h4 class="text-center">Consignation</h4>
    </div>
</div>

<table class="table table-bordered" style="width:100%">
    <thead>
        <tr>
            <th>{{ __("devices.table.order") }}</th>
            <th>{{ __("devices.table.device_id") }}</th>
            <th>{{ __("devices.table.icon") }}</th>
            <th>{{ __("devices.table.energy") }}</th>
            <th>{{ __("devices.table.emplacement") }}</th>
            <th style="width:20%">{{ __("devices.table.instruction") }}</th>
            <th>{{ __("devices.table.image") }}</th>
            <th>{{ __("devices.table.position_cad") }}</th>
            <th>{{ __("lockouts.device_override.position_operation") }}</th>
            <th>{{ __("devices.table.cadenas") }}</th>
            <th>{{ __("devices.table.mechanism") }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($lockout->allItems as $item)
        @if ($lockout->isDevice($item))
            <tr>
                <td>{{ $item->order }}</td>
                <td>{{ $item->itemable->device_id }}</td>
                <td>@include('lockouts.print._image', ['src' => $item->itemable->icon?->icon, 'alt' => $item->itemable->icon?->description ?? '', 'style' => 'max-width:50px'])</td>
                <td>{{ $item->itemable->energy->label }}</td>
                <td>{{ $item->itemable->emplacement }}</td>
                <td>{{ $item->resolvedInstruction()?->label }}</td>
                <td>@include('lockouts.print._image', ['src' => $item->itemable->image, 'alt' => $item->itemable->device_id ?? '', 'style' => 'max-width:50px'])</td>
                <td>{{ $item->resolvedPositionCad()?->label }}</td>
                <td>{{ $item->resolvedPositionOperation()?->label }}</td>
                <td>{{ $item->itemable->need_lockpad ? __('app.yes') : __('app.no') }}</td>
                <td>
                    @if ($item->resolvedMechanism())
                        @include('lockouts.print._image', [
                            'src' => $item->resolvedMechanism()->icon,
                            'alt' => $item->resolvedMechanism()->type,
                            'title' => $item->resolvedMechanism()->title,
                            'style' => 'max-width:50px',
                        ])
                    @endif
                </td>
            </tr>
        @elseif ($lockout->isNote($item))
            <tr>
                <td>{{ $item->order }}</td>
                <td colspan="10" class="note-label-full">
                    {!! $item->itemable->labelFull !!}
                    @if ($item->itemable->image)
                        <div style="width:100%; text-align:center">
                            @include('lockouts.print._image', [
                                'src' => $item->itemable->image,
                                'alt' => $item->itemable->title,
                                'title' => $item->itemable->title,
                                'style' => 'max-width:100px',
                            ])
                        </div>
                    @endif
                </td>
            </tr>
        @endif
        @endforeach
    </tbody>
</table>
