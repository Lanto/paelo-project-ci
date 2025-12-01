@extends('layouts.app-bo')

@section('title', __('meetings.title'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ __('meetings.list_title') }}</h5>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('meeting-reports.create', [$locale, 'category_id' => 10000000]) }}" class="btn btn-info btn-sm d-flex align-items-center gap-1">
                                <i class="ti ti-arrow-back-up"></i>
                                {{ __("app.back") }}
                            </a>
                            <a href="{{ route('meetings.create', $locale) }}" class="btn btn-light text-primary">
                                <i class="ti ti-plus"></i> {{ __('meetings.create_button') }}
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
                                        <th>{{ __('meetings.name') }}</th>
                                        <th class="text-end">{{ __('meetings.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($meetings as $index => $meeting)
                                        <tr>
                                            <td>{{ $meetings->firstItem() + $index }}</td>
                                            <td>{{ $meeting->meeting_name }}</td>
                                            <td class="text-end">
                                                <div class="btn-group">
                                                    <a href="{{ route('meetings.edit', [$locale, $meeting]) }}" class="btn btn-warning btn-sm">
                                                        <i class="ti ti-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('meetings.destroy', [$locale, $meeting]) }}" method="POST" onsubmit="return confirm('{{ __('meetings.confirm_delete') }}');">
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
                                                {{ __('meetings.empty') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $meetings->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

