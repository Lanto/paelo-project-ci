<div class="row d-flex">
    <div class="col-12">
        <h4 class="text-center">Consignation</h4>
    </div>
</div>
<div class="row border py-3">
    <div class="{{ $setting->table_div_class }}">
        <table class="{{ $setting->table_class }}">
            <thead class="{{ $setting->table_thead_class }}">
            <tr>
                <th class="table-reference">#</th>
                <th>{{ __("ID") }}</th>
                <th>{{ __("devices.table.order") }}</th>
                <th>{{ __("devices.table.device_id") }}</th>
                <th>{{ __("devices.table.icon") }}</th>
                <th>{{ __("devices.table.energy") }}</th>
                <th>{{ __("devices.table.emplacement") }}</th>
                <th>{{ __("devices.table.instruction") }}</th>
                <th>{{ __("devices.table.image") }}</th>
                <th>{{ __("devices.table.position") }}</th>
                <th>{{ __("devices.table.cadenas") }}</th>
                <th>{{ __("devices.table.mechanism") }}</th>
                @if (isset($mode) && $mode == 'configure')
                    <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                @endif
            </tr>
            </thead>
            <tbody class="{{ $setting->table_tbody_class }}">
                @foreach ($lockout->devices as $device)
                {{-- @dd($device->energy->label) --}}
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $device->id }}</td>
                        <td>{{ $device->pivot->order }}</td>
                        <td>{{ $device->device_id }}</td>
                        <td><img src="{{ $device->icon->icon }}" alt="{{ $device->icon->icon }}" title="{{ $device->icon->icon }}" class="img-fluid" style="max-width: 50px;"></td>
                        <td>{{ $device->energy->label }}</td>
                        <td>{{ $device->emplacement }}</td>
                        <td>{{ $device->instruction->label }}</td>
                        <td><img src="{{ $device->image }}" alt="{{ $device->image }}" title="{{ $device->image }}" class="img-fluid" style="max-width: 50px;"></td>
                        <td>{{ $device->position->label }}</td>
                        <td>{{ $device->need_lockpad ? __('app.yes') : __('app.no') }}</td>
                        <td>{{ $device->mechanism->type }}</td>
                        @if (isset($mode) && $mode == 'configure')
                            <td>
                                <form action="{{ route('lockouts.configure.devices.destroy', [$locale, $lockout, $device]) }}" method="post">
                                    @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('lockouts.message.confirm.delete_device') }}')">
                                    <i class="ti ti-trash fs-5 text-danger" title="{{ __('app.button.title.delete') }}"></i>
                                </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if (isset($mode) && $mode == 'configure')
<div class="row py-3">
    <div class="col-12">
        <!-- create form to add devices to the lockout-->
        <form action="{{ route('lockouts.configure.devices.store', [$locale, $lockout]) }}" method="post">
            @csrf
            <div class="form-group">
                <label for="device_id">{{ __("devices.table.device_id") }}</label>
                <select name="device_id" id="device_id" class="form-control">
                    <option value="">{{ __("app.select") }}</option>
                    @foreach ($devices as $device)
                        <option value="{{ $device->id }}">{{ $device->device_id }}</option>
                    @endforeach
                </select>
            </div>
            {{-- <div class="row">or</div> --}}
            {{-- <div class="form-group">
                <label for="note_id">{{ __("devices.table.note") }}</label>
                <select name="note_id" id="note_id" class="form-control">
                    <option value="">{{ __("app.select") }}</option>
                    @foreach ($device_notes as $note)
                        <option value="{{ $note->id }}">{{ $note->label }}</option>
                    @endforeach
                </select>
            </div> --}}
            <button type="submit" class="btn btn-primary mt-3">{{ __("app.add") }}</button>
        </form> 
    </div>
</div>
@endif


