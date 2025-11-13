@extends('layouts.app-bo')

@section('title', __('etablissements.list_establishments'))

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
                        <a href="{{ route('etablissements.create', ['locale' => app()->getLocale()]) }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> {{ __('etablissements.create_establishment') }}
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
                            <th>{{ __('etablissements.name') }}</th>
                            <th>{{ __('etablissements.document') }}</th>
                            <th>{{ __('etablissements.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($etablissements as $index => $etablissement)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $etablissement->name }}</td>
                                <td>{{ $etablissement->document->name }}</td>
                                
                                <td>
                                    @if(auth()->user()->role_user->role_id != 6)
                                        <div class="btn-group">
                                            <a href="{{ route('etablissements.edit', ['locale' => app()->getLocale(), 'id' => $etablissement->id]) }}" 
                                               class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('etablissements.destroy', ['locale' => app()->getLocale(), 'id' => $etablissement->id]) }}" 
                                                  method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('{{ __('etablissements.delete_confirm') }}')">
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
                {{ $etablissements->links() }}
            </div>
        </div>
    </div>
</div>
@endsection 