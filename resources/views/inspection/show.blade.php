@extends('layouts.app-bo')
@section('title', __('inspection.inspection_level_details'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="page-title text-center mb-4">
                    <h3>{{ __('inspection.inspection_level_details') }}</h3>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4 class="mb-4">{{ $inspectionLevel->level_name }}</h4>
                                        <p><strong>{{ __('inspection.table.id') }}:</strong> {{ $inspectionLevel->id }}</p>
                                        <p><strong>{{ __('inspection.table.level_name') }}:</strong> {{ $inspectionLevel->level_name }}</p>
                                        <p><strong>{{ __('app.Created_at') }}:</strong> {{ $inspectionLevel->created_at->format('d/m/Y H:i') }}</p>
                                        <p><strong>{{ __('app.Updated_at') }}:</strong> {{ $inspectionLevel->updated_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('inspection-levels.index', app()->getLocale()) }}" class="btn btn-secondary">{{ __('app.button.back_to_list') }}</a>
                    <a href="{{ route('inspection-levels.edit', [app()->getLocale(), $inspectionLevel]) }}" class="btn btn-primary">{{ __('app.button.edit') }}</a>
                    <form action="{{ route('inspection-levels.destroy', [app()->getLocale(), $inspectionLevel]) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('{{ __('inspection.message.confirm.delete') }}')">{{ __('app.button.delete') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

