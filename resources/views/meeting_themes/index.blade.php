@extends('layouts.app-bo')

@section('title', __('meeting_themes.title'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ __('meeting_themes.list_title') }}</h5>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('meeting-reports.create', [$locale, 'category_id' => 10000000]) }}" class="btn btn-info btn-sm d-flex align-items-center gap-1">
                                <i class="ti ti-arrow-back-up"></i>
                                {{ __("app.back") }}
                            </a>
                            <a href="{{ route('meeting-themes.create', $locale) }}" class="btn btn-light text-success">
                                <i class="ti ti-plus"></i> {{ __('meeting_themes.create_button') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('meeting_themes.name') }}</th>
                                        <th class="text-end">{{ __('meeting_themes.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($themes as $index => $theme)
                                        <tr>
                                            <td>{{ $themes->firstItem() + $index }}</td>
                                            <td>{{ $theme->theme }}</td>
                                            <td class="text-end">
                                                <div class="btn-group">
                                                    <a href="{{ route('meeting-themes.edit', [$locale, $theme]) }}" class="btn btn-warning btn-sm">
                                                        <i class="ti ti-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('meeting-themes.destroy', [$locale, $theme]) }}" method="POST" onsubmit="return confirm('{{ __('meeting_themes.confirm_delete') }}');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="ti ti-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">
                                                {{ __('meeting_themes.empty') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $themes->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

