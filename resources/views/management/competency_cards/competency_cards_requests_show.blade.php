@extends('layouts.app-bo')

@section('title', __('users.competency_card_details'))

@push('styles')
<style>
    .competency-detail-title {
        color: #dc3545;
        font-weight: bold;
        text-align: center;
        margin-bottom: 30px;
    }
    .detail-view table {
        width: 100%;
        border-collapse: collapse;
    }
    .detail-view th {
        width: 35%;
        text-align: left;
        padding: 10px;
        font-weight: bold;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
    }
    .detail-view td {
        padding: 10px;
        border: 1px solid #dee2e6;
        text-align: left;
    }
    .prefix-section {
        margin-top: 30px;
        padding: 20px;
        border: 1px solid #dee2e6;
        background-color: #fff;
    }
    .competency-document-actions {
        display: inline-flex;
        flex-wrap: nowrap;
        align-items: center;
        gap: 0.5rem;
    }
    .competency-document-actions .btn.icon svg {
        display: block;
    }
    .competency-card-detail-actions {
        margin-top: 30px;
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        justify-content: flex-start;
        align-items: center;
        gap: 15px;
    }
    .competency-card-detail-actions > a,
    .competency-card-detail-actions > form,
    .competency-card-detail-actions > button {
        display: inline-block !important;
        flex: 0 0 auto;
        margin: 0 !important;
        width: auto !important;
    }
    .competency-card-detail-actions form {
        display: inline-block !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid main-content">
    <h2 class="competency-detail-title">{{ __('users.competency_card_details') }}</h2>

    <div class="card">
        <div class="card-body">
            <div class="detail-view">
                <table class="table">
                    <tr>
                        <th>{{ __('users.competency_card') }}</th>
                        <td>{{ $competencyCard->competency_name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('users.training_service') }}</th>
                        <td>{{ $competencyCard->training_service }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('users.document') }}</th>
                        <td>
                            @if($competencyCard->curriculum)
                                <div class="competency-document-actions">
                                    <a href="{{ route('competencycardrequests.curriculum', ['locale' => app()->getLocale(), 'id' => $competencyCard->id]) }}" target="_blank" class="text-primary">
                                        {{ basename($competencyCard->curriculum) }}
                                    </a>
                                    <a href="{{ route('competencycardrequests.download', ['locale' => app()->getLocale(), 'id' => $competencyCard->id]) }}" class="btn icon btn-success" title="{{ __('other.download') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                            <path fill-rule="evenodd" d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                                        </svg>
                                    </a>
                                </div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('users.approuved_by') }}</th>
                        <td>
                            @if($approverUsers->isNotEmpty())
                                <ul class="mb-0 ps-3">
                                    @foreach($approverUsers as $approver)
                                    <li>
                                        {{ trim(($approver->fname ?? '') . ' ' . ($approver->lname ?? '')) ?: ($approver->name ?? '') }}
                                        @if(!empty($approver->username))
                                            <span class="text-muted">[{{ $approver->username }}]</span>
                                        @endif
                                    </li>
                                    @endforeach
                                </ul>
                            @elseif(!empty($approverIds))
                                <span class="text-muted">#{{ implode(', #', $approverIds) }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                    @if($competencyCard->approved && $validatedByUser)
                    <tr>
                        <th>{{ __('users.approved_by') }}</th>
                        <td>
                            {{ trim(($validatedByUser->fname ?? '') . ' ' . ($validatedByUser->lname ?? '')) ?: ($validatedByUser->name ?? '') }}
                            @if(!empty($validatedByUser->username))
                                <span class="text-muted">[{{ $validatedByUser->username }}]</span>
                            @endif
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <th>{{ __('users.approval_status') }}</th>
                        <td>
                            @if($competencyCard->approved)
                                <span class="badge bg-success">{{ __('users.validated') }}</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ __('users.pending') }}</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>

            @if($canApprove)
            <div class="prefix-section">
                @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <form id="approve_competency_form" action="{{ route('competencycardrequests.approve', ['locale' => app()->getLocale(), 'id' => $competencyCard->id]) }}" method="POST">
                    @csrf
                    <label for="prefix" class="form-label fw-bold">{{ __('users.please_add_prefix') }}</label>
                    <input type="text" id="prefix" name="prefix" class="form-control @error('prefix') is-invalid @enderror" value="{{ old('prefix', $competencyCard->competency_name) }}" required maxlength="255">
                    @error('prefix')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </form>
            </div>
            @endif

            <div class="competency-card-detail-actions d-flex flex-row flex-nowrap justify-content-start align-items-center gap-3">
                <a href="{{ route('competencycardrequests.index', ['locale' => app()->getLocale()]) }}" class="btn btn-info">
                    {{ __('users.back') }}
                </a>

                @if($canApprove)
                <form action="{{ route('competencycardrequests.refuse', ['locale' => app()->getLocale(), 'id' => $competencyCard->id]) }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger" onclick="return confirm({{ json_encode(__('users.confirm_refuse_competency_card')) }});">
                        {{ __('users.refuse') }}
                    </button>
                </form>

                <button type="submit" form="approve_competency_form" class="btn btn-success" onclick="return confirm({{ json_encode(__('users.confirm_approve_competency_card')) }});">
                    {{ __('users.validate') }}
                </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
