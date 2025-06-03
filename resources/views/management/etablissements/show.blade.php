@extends('layouts.app-bo')

@section('title', __('etablissements.establishment_details'))

@section('content')
<div class="main-content container-fluid">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <a href="{{ route('etablissements.index', ['locale' => app()->getLocale()]) }}" class="btn btn-info">
                        <i class="fas fa-arrow-left"></i> {{ __('app.back') }}
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table">
                        <tr>
                            <th>{{ __('etablissements.name') }}</th>
                            <td>{{ $etablissement->name }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('etablissements.document') }}</th>
                            <td>{{ $etablissement->document->name }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('etablissements.status') }}</th>
                            <td>
                                <span class="badge {{ $etablissement->is_valid ? 'bg-success' : 'bg-danger' }}">
                                    {{ $etablissement->is_valid ? __('etablissements.valid') : __('etablissements.invalid') }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('etablissements.edit', ['locale' => app()->getLocale(), 'id' => $etablissement->id]) }}" 
                   class="btn btn-warning">
                    <i class="fas fa-edit"></i> {{ __('etablissements.edit') }}
                </a>
                <form action="{{ route('etablissements.destroy', ['locale' => app()->getLocale(), 'id' => $etablissement->id]) }}" 
                      method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('{{ __('etablissements.delete_confirm') }}')">
                        <i class="fas fa-trash"></i> {{ __('etablissements.delete') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 