@extends('layouts.app-bo')

@section('title', __('general_documents.list_documents'))

@section('content')
<div class="main-content container-fluid">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <a href="{{ route('general-documents.menu', ['locale' => app()->getLocale()]) }}" class="btn btn-info">
                        <i class="fas fa-arrow-left"></i> {{ __('app.back') }}
                    </a>
                    @if(auth()->user()->role_user->role_id != 6)
                        <a href="{{ route('general-documents.create', ['locale' => app()->getLocale()]) }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> {{ __('general_documents.create_document') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('general_documents.name') }}</th>
                            <th>{{ __('other.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($documents as $index => $document)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $document->name }}</td>
                                <td>
                                    @if(auth()->user()->role_user->role_id != 6)
                                        <div class="btn-group">
                                            <a href="{{ route('general-documents.edit', ['locale' => app()->getLocale(), 'id' => $document->id]) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('general-documents.destroy', ['locale' => app()->getLocale(), 'id' => $document->id]) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('{{ __('general_documents.confirm_delete') }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $documents->links() }}
            </div>
        </div>
    </div>
</div>
@endsection 