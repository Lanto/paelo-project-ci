<div class="row border py-3">
    <div class="col-md-2 text-center">
        <div class="row text-center">
            @if($lockout->company->logo)
                <img src="{{ asset('storage/' . $lockout->company->logo) }}" class="m-auto" alt="Main Logo" height="100" style="width:auto">
            @endif
        </div>
        <div class="row mt-2">
            <div>{{ $lockout->company->name }}</div>
        </div>
    </div>
    <div class="col-md-7 text-center align-items-center">
        <div class="row">
            <h3>Systeme de management QSE</h3>
        </div>
        <div class="row">
            <h2>
                FICHE DE CONSIGNATION
            </h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="row">
            <div class="col-12 d-flex align-items-center gap-2">
                <label class="form-label mb-0">{{ __('lockouts.table.code') }} :</label>
                <div>{{ $lockout->code }}</div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 d-flex align-items-center gap-2">
                <label class="form-label mb-0">{{ __('lockouts.table.version') }} :</label>
                <div>{{ $lockout->version }}</div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 d-flex align-items-center gap-2">
                <label class="form-label mb-0">{{ __('lockouts.table.created_at') }} :</label>
                <div>{{ $lockout->created_at }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row border py-3">
    <div class="col-md-4 text-center">
        <h3>{{ $lockout->equipment_id }}</h3>
    </div>
    <div class="col-md-4 text-center">
        @if($lockout->equipment_image)
            <img src="{{ $lockout->equipment_image }}" alt="Equipment Image" class="img-fluid" style="max-height: 150px;">
        @endif
    </div>
    <div class="col-md-4 text-center">
        <h3>{{ $lockout->title }}</h3>
    </div>
</div>

<div class="row border py-3">
    <div class="col-12 d-flex align-items-center gap-2">
        <label class="form-label mb-0">{{ __('lockouts.table.equipment_localisation') }} :</label>
        <div>{{ $lockout->equipment_location }}</div>
    </div>
</div>

<div class="row border py-2 bg-color-{{$lockout->status}}">
    <div class="col-12 text-center py-0">
        <h3 class="mb-0">{{ __('lockouts.status.'.$lockout->status) }}</h3>
    </div>
</div>


