@extends('layouts.app-bo')
@section('title', $form->name)
@section('content')
@php use Illuminate\Support\Facades\Storage; @endphp

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header text-bg-primary">
                <div class="row">
                    <div class="col-md-9">
                        <h4 class="mb-0 text-white">{{ $form->name }}</h4>
                    </div>
                    <div class="col-md-3 text-end gap-6">
                        <a href="{{ route('training.index', [$locale]) . '#' . $category->code }}" class="btn btn-secondary align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @php
                    $images_to_show = collect($form_images ?? $form->images ?? []);
                @endphp
                @if ($images_to_show->count())
                <div class="mb-4">
                    <h5 class="card-title">{{ __('app.images_form') }}</h5>
                    <div class="border rounded-3 bg-light-subtle p-0 position-relative form-images-layer" style="min-height: 520px; overflow: auto;">
                        @foreach ($images_to_show as $form_image)
                        @php
                            $style_rules = [];
                            $style_rules[] = 'position:absolute';
                            $style_rules[] = 'max-width:320px';
                            $style_rules[] = 'max-height:320px';
                            $style_rules[] = 'border:1px solid #e5e7eb';
                            $style_rules[] = 'background:#fff';
                            $style_rules[] = 'padding:8px';
                            $style_rules[] = 'border-radius:8px';
                            $style_rules[] = 'box-shadow:0 2px 8px rgba(15,23,42,0.12)';
                            $style_rules[] = 'top:' . intval($form_image->margin_top ?? 0) . 'px';
                            $style_rules[] = 'left:' . intval($form_image->margin_left ?? 0) . 'px';
                            if (!is_null($form_image->margin_right)) {
                                $style_rules[] = 'right:' . intval($form_image->margin_right) . 'px';
                            }
                            if (!is_null($form_image->margin_bottom)) {
                                $style_rules[] = 'bottom:' . intval($form_image->margin_bottom) . 'px';
                            }
                        @endphp
                        <div class="form-image-item" style="{{ implode(';', $style_rules) }}; z-index: {{ 100 + $loop->index }};">
                            <img src="{{ Storage::url($form_image->image_path) }}" alt="form-image-{{ $form_image->id }}" class="img-fluid" style="max-width: 100%; max-height: 100%;">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                @foreach ($form_fields as $i => $form_field)
                    @include('lib.form-field')
                @endforeach
            </div>
        </div>
    </section>
</div>

@endsection