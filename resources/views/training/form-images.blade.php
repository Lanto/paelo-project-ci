@extends('layouts.app-bo')
@section('title', __('app.manage_images') . ' - ' . $form->name)
@section('content')
@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
@endphp

<div class="main-content container-fluid">
    <section class="section">
        <div class="row g-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header text-bg-primary">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <p class="text-white-50 mb-1">{{ __('app.category') }} : {{ __('menus.' . $category->code) }}</p>
                                <h4 class="mb-0 text-white">{{ $form->name }}</h4>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('form.edit', [$locale, $form->id]) }}" class="btn btn-light text-primary">
                                    <i class="ti ti-arrow-back-up fs-4"></i>
                                    {{ __('app.back') }}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info d-flex align-items-center gap-3" role="alert">
                            <i class="ti ti-info-circle fs-3"></i>
                            <div>
                                <strong>{{ __('app.images_library') }}</strong><br/>
                                {{ __('app.images_library_hint') }}
                            </div>
                        </div>
                        <div class="row g-3 text-center">
                            <div class="col-md-4">
                                <div class="p-3 border rounded-3 bg-light-subtle">
                                    <div class="fw-bold text-muted">{{ __('app.Total') }}</div>
                                    <div class="fs-3">{{ count($form_images) }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 border rounded-3 bg-light-subtle">
                                    <div class="fw-bold text-muted">{{ __('app.updated_at') }}</div>
                                    <div>{{ optional($form->updated_at)->format('d/m/Y H:i') ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 border rounded-3 bg-light-subtle">
                                    <div class="fw-bold text-muted">{{ __('app.training') }}</div>
                                    <div>{{ $form->training->name ?? '—' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                {{ isset($editing_image) && $editing_image ? __('app.edit_image') : __('app.new_image') }}
                            </h5>
                            @if(isset($editing_image) && $editing_image)
                            <a href="{{ route('form-image.index', [$locale, $form->id]) }}" class="btn btn-sm btn-light text-primary">
                                <i class="ti ti-plus"></i> {{ __('app.new_image') }}
                            </a>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('form-image.store', $locale) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                            @csrf
                            <input type="hidden" name="form_id" value="{{ $form->id }}" />
                            <input type="hidden" name="id" value="{{ $editing_image->id ?? '' }}">
                            @if(isset($editing_image) && $editing_image)
                            <div class="col-12">
                                <label class="form-label">{{ __('app.preview') }}</label>
                                <div class="border rounded-3 p-3 text-center bg-light-subtle">
                                    <img src="{{ Storage::url($editing_image->image_path) }}" alt="form-image-{{ $editing_image->id }}" class="img-fluid" style="max-height: 220px;">
                                    <div class="small text-muted mt-2 text-truncate">{{ Storage::url($editing_image->image_path) }}</div>
                                </div>
                            </div>
                            @endif
                            <div class="col-12">
                                <label class="form-label">{{ __('app.upload_image') }}</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept="image/*" {{ isset($editing_image) && $editing_image ? '' : 'required' }}>
                                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                @if(isset($editing_image) && $editing_image)
                                <small class="text-muted">{{ __('app.keep_image_hint') }}</small>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('app.order') }}</label>
                                <input type="number" class="form-control" name="order" min="1" placeholder="1" value="{{ old('order', $editing_image->order ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">URL</label>
                                <input type="text" class="form-control" placeholder="{{ __('app.generated_after_upload') }}" disabled>
                            </div>
                            <div class="col-12">
                                <div class="row g-2">
                                    <div class="col-6 col-md-3">
                                        <label class="form-label">{{ __('app.margin_top') }}</label>
                                        <input type="number" class="form-control" name="margin_top" value="{{ old('margin_top', $editing_image->margin_top ?? 0) }}" />
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <label class="form-label">{{ __('app.margin_right') }}</label>
                                        <input type="number" class="form-control" name="margin_right" value="{{ old('margin_right', $editing_image->margin_right ?? 0) }}" />
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <label class="form-label">{{ __('app.margin_bottom') }}</label>
                                        <input type="number" class="form-control" name="margin_bottom" value="{{ old('margin_bottom', $editing_image->margin_bottom ?? 0) }}" />
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <label class="form-label">{{ __('app.margin_left') }}</label>
                                        <input type="number" class="form-control" name="margin_left" value="{{ old('margin_left', $editing_image->margin_left ?? 0) }}" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-success">
                                    <i class="ti ti-device-floppy fs-4"></i>
                                    {{ isset($editing_image) && $editing_image ? __('app.save_changes') : __('app.save') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

@endsection

