@extends('layouts.app-bo')
@section('title', __('content.contents'))
@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="majesticons:document-text-line"></iconify-icon>
                            {{ __('menus.code_qr_equipment') }}
                        </h4>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('content.qr-codes', $locale) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-qrcode fs-4"></i>
                            {{ __('menus.code_qr_equipment') }}
                        </a>
                        <a href="{{ route('content.select-type', $locale) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-plus fs-4"></i>
                            {{ __('content.create_content') }}
                        </a>
                    </div>
                </div>

                <!-- Filtres -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="{{ __('content.search_placeholder') }}" value="{{ $filters['search'] ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <select name="content_type" class="form-select">
                            <option value="">{{ __('content.all_types') }}</option>
                            @foreach($content_types as $key => $label)
                                <option value="{{ $key }}" {{ ($filters['content_type'] ?? '') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="department_id" class="form-select">
                            <option value="">{{ __('content.all_departments') }}</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ ($filters['department_id'] ?? '') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-search"></i>
                        </button>
                    </div>
                </form>

                <!-- Table des contenus -->
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>{{ __('content.name') }}</th>
                                <th>{{ __('content.prefix') }}</th>
                                <th>{{ __('content.type') }}</th>
                                <th>{{ __('content.department') }}</th>
                                <th>{{ __('content.qr_code') }}</th>
                                <th>{{ __('content.created_by') }}</th>
                                <th>{{ __('content.created_at') }}</th>
                                <th>{{ __('content.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contents as $content)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($content->file_path)
                                            @if($content->content_type === 'pdf')
                                                <iconify-icon icon="majesticons:file-pdf" class="me-2 text-danger"></iconify-icon>
                                            @else
                                                <iconify-icon icon="majesticons:video" class="me-2 text-primary"></iconify-icon>
                                            @endif
                                        @endif
                                        <div>
                                            <strong>{{ $content->name }}</strong>
                                            @if($content->details)
                                                <br><small class="text-muted">{{ Str::limit($content->details, 50) }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $content->prefix ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $content->content_type === 'pdf' ? 'bg-danger' : 'bg-primary' }}">
                                        {{ $content_types[$content->content_type] ?? $content->content_type }}
                                    </span>
                                </td>
                                <td>
                                    @if($content->department)
                                        {{ $content->department->name }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($content->qr_code_path)
                                        <a href="{{ route('content.download-qr', [$locale, $content]) }}" class="btn btn-sm btn-outline-primary" title="{{ __('content.download_qr_code') }}">
                                            <i class="ti ti-qrcode"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($content->creator)
                                        {{ $content->creator->fname }} {{ $content->creator->lname }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $content->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('content.show', [$locale, $content]) }}" class="btn btn-sm btn-outline-info" title="{{ __('content.view') }}">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <a href="{{ route('content.edit', [$locale, $content]) }}" class="btn btn-sm btn-outline-warning" title="{{ __('content.edit') }}">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        @if($content->file_path)
                                            <a href="{{ route('content.download', [$locale, $content]) }}" class="btn btn-sm btn-outline-primary" title="{{ __('content.download') }}">
                                                <i class="ti ti-download"></i>
                                            </a>
                                        @endif
                                        <form method="POST" action="{{ route('content.destroy', [$locale, $content]) }}" class="d-inline" onsubmit="return confirm('{{ __('content.confirm_delete') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('content.delete') }}">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    {{ __('content.no_contents_found') }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($contents->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $contents->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection
