<table class="table table-bordered" style="width:100%">
    <tr>
        <td style="width:20%; text-align:center; padding:1rem">
            @if($lockout->company->logo)
                @include('lockouts.print._image', [
                    'src' => 'storage/' . $lockout->company->logo,
                    'alt' => 'Main Logo',
                    'style' => 'height:100px; width:auto; margin:auto',
                ])
            @endif
            <div style="margin-top:0.5rem">{{ $lockout->company->name }}</div>
        </td>
        <td style="width:50%; text-align:center; padding:1rem">
            <h3>Systeme de management QSE</h3>
            <h2>FICHE DE CONSIGNATION</h2>
        </td>
        <td style="width:30%; padding:1rem">
            <div style="display:flex; gap:0.5rem; margin-bottom:0.5rem">
                <label class="form-label" style="margin:0">{{ __('lockouts.table.code') }} :</label>
                <span>{{ $lockout->code }}</span>
            </div>
            <div style="display:flex; gap:0.5rem; margin-bottom:0.5rem">
                <label class="form-label" style="margin:0">{{ __('lockouts.table.version') }} :</label>
                <span>{{ $lockout->version }}</span>
            </div>
            <div style="display:flex; gap:0.5rem">
                <label class="form-label" style="margin:0">{{ __('lockouts.table.created_at') }} :</label>
                <span>{{ $lockout->created_at }}</span>
            </div>
        </td>
    </tr>
</table>

<table class="table table-bordered" style="width:100%">
    <tr>
        <td style="width:33.33%; text-align:center; padding:1rem">
            <h3>{{ $lockout->equipment_id }}</h3>
            <span>{{ $lockout->equipment_description }}</span>
        </td>
        <td style="width:33.33%; text-align:center; padding:1rem">
            @if($lockout->equipment_image)
                @include('lockouts.print._image', [
                    'src' => $lockout->equipment_image_filepath,
                    'alt' => 'Equipment Image',
                    'style' => 'max-height:150px',
                ])
            @endif
        </td>
        <td style="width:33.33%; text-align:center; padding:1rem">
            <h3>{{ $lockout->title }}</h3>
        </td>
    </tr>
</table>

<table class="table table-bordered" style="width:100%">
    <tr>
        <td style="padding:1rem">
            <div style="display:flex; gap:0.5rem">
                <label class="form-label" style="margin:0">{{ __('lockouts.table.equipment_localisation') }} :</label>
                <div>{{ $lockout->equipment_location }}</div>
            </div>
        </td>
    </tr>
</table>

<table class="table table-bordered bg-color-{{$lockout->status}}" style="width:100%">
    <tr>
        <td style="text-align:center; padding:0.5rem">
            <h3 style="margin:0">{{ __('lockouts.status.'.$lockout->status) }}</h3>
        </td>
    </tr>
</table>

<table class="table table-bordered" style="width:100%">
    <tr>
        <td style="width:50%; padding:1rem">
            <label class="form-label" style="margin:0">{{ __('lockouts.label.redacted_by') }} :</label>
            <div>John Doe</div>
        </td>
        <td style="width:50%; padding:1rem">
            <label class="form-label" style="margin:0">{{ __('lockouts.label.redacted_at') }} :</label>
            <div>12/12/2024</div>
        </td>
    </tr>
</table>