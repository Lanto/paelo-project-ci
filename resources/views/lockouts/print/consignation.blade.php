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
            <th>{{ __("devices.table.position") }}</th>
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
                <td>{{ $item->itemable->instruction->label }}</td>
                <td>@include('lockouts.print._image', ['src' => $item->itemable->image, 'alt' => $item->itemable->device_id ?? '', 'style' => 'max-width:50px'])</td>
                <td>{{ $item->itemable->position->label }}</td>
                <td>{{ $item->itemable->need_lockpad ? __('app.yes') : __('app.no') }}</td>
                <td>
                    @include('lockouts.print._image', [
                        'src' => $item->itemable->mechanism->icon,
                        'alt' => $item->itemable->mechanism->type,
                        'title' => $item->itemable->mechanism->title,
                        'style' => 'max-width:50px',
                    ])
                </td>
            </tr>
        @elseif ($lockout->isNote($item))
            <tr>
                <td>{{ $item->order }}</td>
                <td colspan="9" class="note-label-full">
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
