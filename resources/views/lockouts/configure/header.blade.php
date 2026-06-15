<div class="row border py-3">
    <div class="col-2 text-center">
        <div class="row text-center">
            @if($lockout->company->logo)
                <img src="{{ asset('storage/' . $lockout->company->logo) }}" class="m-auto" alt="Main Logo" height="100" style="width:auto">
            @endif
        </div>
        <div class="row mt-2">
            <div>{{ $lockout->company->name }}</div>
        </div>
    </div>
    <div class="col-6 text-center align-items-center">
        <div class="row">
            <h3>Systeme de management QSE</h3>
        </div>
        <div class="row">
            <h2>
                FICHE DE CONSIGNATION
            </h2>
        </div>
    </div>
    <div class="col-4">
        <div class="row h-100 d-flex flex-column justify-content-around">
            <div class="col-12 d-flex align-items-center gap-2">
                <label class="form-label mb-0">{{ __('lockouts.table.code') }} :</label>
                <span> {{ $lockout->code }}</span>
            </div>
            <div class="col-12 d-flex align-items-center gap-2">
                <label class="form-label mb-0">{{ __('lockouts.table.version') }} :</label>
                <span> {{ $lockout->version }}</span>
            </div>
            <div class="col-12 d-flex align-items-center gap-2">
                <label class="form-label mb-0">{{ __('lockouts.table.created_at') }} :</label>
                <span> {{ $lockout->created_at }}</span>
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
            <img src="{{ $lockout->equipment_image_filepath }}" alt="Equipment Image" class="img-fluid" style="max-height: 150px;">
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

@php
    $statusActor = match ($lockout->status) {
        'draft' => [
            'by_label' => __('lockouts.label.created_by'),
            'at_label' => __('lockouts.label.created_at'),
            'by_name' => $lockout->createdBy?->fullname,
            'at_date' => $lockout->created_at?->format('d/m/Y'),
        ],
        'writed', 'in_verification' => [
            'by_label' => __('lockouts.label.redacted_by'),
            'at_label' => __('lockouts.label.redacted_at'),
            'by_name' => $lockout->createdBy?->fullname,
            'at_date' => $lockout->updated_at?->format('d/m/Y'),
        ],
        'approved' => [
            'by_label' => __('lockouts.label.approved_by'),
            'at_label' => __('lockouts.label.approved_at'),
            'by_name' => $lockout->approvedBy?->fullname,
            'at_date' => $lockout->approved_at?->format('d/m/Y'),
        ],
        default => null,
    };
@endphp
@if($statusActor)
<div class="row border py-3">
    <div class="col-6 py-0 d-flex align-items-center gap-2">
        <label class="form-label mb-0">{{ $statusActor['by_label'] }} :</label>
        <div>{{ $statusActor['by_name'] ?? '-' }}</div>
    </div>
    <div class="col-6 py-0 d-flex align-items-center gap-2">
        <label class="form-label mb-0">{{ $statusActor['at_label'] }} :</label>
        <div>{{ $statusActor['at_date'] ?? '-' }}</div>
    </div>
</div>
@endif

@if($lockout->status == 'verified' or $lockout_verifications->count() > 0)
    <div class="row border py-3">
        @foreach($lockout_verifications as $verification)
            <div class="col-6 py-0 d-flex align-items-center gap-2">
                <label class="form-label mb-0">{{ __('lockouts.label.verified_by') }} :</label>
                <div>{{ $verification->user->fullname }}</div>
            </div>
            <div class="col-6 py-0 d-flex align-items-center gap-2">
                <label class="form-label mb-0">{{ __('lockouts.label.verified_at') }} :</label>
                <div>{{ $verification->date_verified->format('d/m/Y') }}</div>
            </div>
        @endforeach
    </div>
@endif
@if($lockout->status == 'approved' && $lockout->approvedBy && $lockout->approved_at)
    <div class="row border py-3">
        <div class="col-6 py-0 d-flex align-items-center gap-2">
            <label class="form-label mb-0">{{ __('lockouts.label.approved_by') }} :</label>
            <div>{{ $lockout->approvedBy->fullname }}</div>
        </div>
        <div class="col-6 py-0 d-flex align-items-center gap-2">
            <label class="form-label mb-0">{{ __('lockouts.label.approved_at') }} :</label>
            <div>{{ $lockout->approved_at->format('d/m/Y') }}</div>
        </div>
    </div>
@endif

@if(isset($mode) && $mode == 'configure' && $lockout->status!='approved')
    @if($lockout->status == 'verified' && $lockout->status!='approved' or $lockout_verifications->count() > 0 && $lockout->status!='approved')
        <div class="row border py-3">
            <div class="col-12">
            <h5 class="mb-3">{{__('lockouts.verification.list_verifiers')}}</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>{{ __('lockouts.verification.user') }}</th>
                        @if($lockout->status == 'verified')
                        <th>{{ __('app.actions') }}</th>
                        @else
                            <th>{{ __('app.comments') }}</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($lockout_verifications as $verification)
                        <tr>
                            <td>
                                {{ $verification->user ? $verification->user->fullname : '-' }}
                                @if($verification->date_verified)
                                    <br>
                                    <small class="text-muted">
                                        Verifié le {{ $verification->date_verified->format('d/m/Y H:i') }}
                                    </small>
                                @endif
                            </td>
                            
                        @if($lockout->status == 'verified' && !$verification->deleted_at)
                            <td>
                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteVerificationModal{{ $verification->id }}">
                                    {{ __('app.button.delete') }}
                                </button>
                            </td>
                        @else
                            <td>
                                {{ $verification->comment_delete ? $verification->comment_delete : '-' }}
                            @if($verification->deleted_at)
                                <br>
                                <small class="text-muted">
                                    Commentaire du {{ $verification->deleted_at->format('d/m/Y H:i') }}
                                </small>
                            @endif
                            </td>
                        @endif
                        </tr>
                        @if($lockout->status == 'verified')
                        <!-- Modal de suppression -->
                        <div class="modal fade" id="deleteVerificationModal{{ $verification->id }}" tabindex="-1" aria-labelledby="deleteVerificationModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="deleteVerificationModalLabel">{{ __('lockouts.title.delete_verification') }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('lockout_verifications.destroy', [$locale, 'lockout' => $lockout, 'verification' => $verification]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-body">
                                            <p>{{ __('lockouts.message.confirm_delete_verification') }}</p>
                                            <div class="alert alert-danger" role="alert">
                                                <strong>Attention&nbsp;!</strong> Vous êtes sur le point de supprimer le dernier "Vérificateur" de la présente fiche.<br>
                                                Cela implique le retour vers l'état <strong>Rédaction</strong>.<br>
                                                Merci de laisser en commentaire la raison de votre action.
                                            </div>
                                            <div class="mb-3">
                                                <label for="comment_delete_{{ $verification->id }}" class="form-label">{{ __('lockouts.label.comment_delete') }} <span class="text-danger">*</span></label>
                                                <textarea class="form-control" id="comment_delete_{{ $verification->id }}" name="comment_delete" rows="3" required></textarea>
                                                @error('comment_delete')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('app.button.cancel') }}</button>
                                            <button type="submit" class="btn btn-danger">{{ __('app.button.delete') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">Aucune vérification trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>
    @endif

    {{-- create bootstrap accordion --}}
    <div class="accordion mt-4" id="accordionExample">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    <h4 class="card-title">
                        {{ __('lockouts.form_edit') }}
                    </h4>
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    @include('lockouts.configure.form.header')
                </div>
            </div>
        </div> 
    </div>
@endif
