@extends('layouts.app-bo')

@section('title', __('employer_documents.document_details'))

@section('styles')
<style>
    body {
        font-size: 18px !important;
        font-weight: normal;
        font-family: 'Montserrat', sans-serif;
    }
    h2 {
        color: red;
        font-weight: bold;
        text-align: center;
        margin-bottom: 30px;
    }
    .detail-view {
        margin-top: 20px;
    }
    .detail-view table {
        width: 100%;
        border-collapse: collapse;
    }
    .detail-view th {
        width: 30%;
        text-align: right;
        padding: 8px;
        font-weight: bold;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
    }
    .detail-view td {
        padding: 8px;
        border: 1px solid #dee2e6;
    }
    .doc-link {
        color: #007bff;
        text-decoration: none;
    }
    .doc-link:hover {
        text-decoration: underline;
    }
    .action-buttons {
        margin-top: 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        width: 100%;
    }
    .action-buttons .btn {
        font-size: 14px;
        padding: 0.25rem 0.5rem;
        min-width: 100px;
    }
    .action-buttons form {
        margin: 0;
        display: inline-block;
    }
    @media (max-width: 576px) {
        .action-buttons {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid main-content">
    @php
        $backUrl = request()->query('return_url', route('employer-documents.index', ['locale' => app()->getLocale()]));
    @endphp

    <h2>{{ __('employer_documents.document_details') }}</h2>

    <div class="employer-document-view">
        <div class="card">
            <div class="card-body">
                <div class="detail-view">
                    <table class="table">
                        <tr>
                            <th>{{ __('employer_documents.document') }}</th>
                            <td>{{ $document->document->name }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('employer_documents.employer') }}</th>
                            <td>{{ $document->employer->name }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('employer_documents.establishment') }}</th>
                            <td>{{ $document->establishment->name }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('employer_documents.date') }}</th>
                            <td>{{ $document->date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('employer_documents.validity') }}</th>
                            <td>{{ $document->validity->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('employer_documents.proof') }}</th>
                            <td>
                                @if($document->proof)
                                    <a href="{{ Storage::url($document->proof) }}" 
                                       target="_blank" 
                                       class="doc-link">
                                        {{ basename($document->proof) }} <i class="bi bi-download"></i>
                                    </a>
                                @else
                                    <span class="text-muted">{{ __('employer_documents.no_proof') }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('employer_documents.approval_status') }}</th>
                            <td>
                                @if($document->is_approuved)
                                    <span class="badge bg-success">{{ __('employer_documents.approved') }}</span>
                                @else
                                    <span class="badge bg-warning">{{ __('employer_documents.pending') }}</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="action-buttons">
                    <a href="{{ $backUrl }}" 
                       class="btn btn-info btn-sm">
                        <i class="bi bi-arrow-left-circle"></i> {{ __('employer_documents.back') }}
                    </a>

                    @if(!$document->is_approuved && in_array(auth()->user()->role_user->role_id, [1, 5]))
                        <form action="{{ route('employer-documents.destroy', ['locale' => app()->getLocale(), 'id' => $document->id]) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('{{ __('employer_documents.confirm_delete') }}')">
                                <i class="bi bi-x-circle"></i> {{ __('employer_documents.refuse') }}
                            </button>
                        </form>

                        <form action="{{ route('employer-documents.approve', ['locale' => app()->getLocale(), 'id' => $document->id]) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-success btn-sm"
                                    onclick="return confirm('{{ __('employer_documents.confirm_approve') }}')">
                                <i class="bi bi-check-circle"></i> {{ __('employer_documents.validate') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 