@extends('layouts.app-bo')
@section('title', $form->name)
@section('content')
@php use Illuminate\Support\Facades\Storage; @endphp

<style>
    .form-table-style {
        border-collapse: collapse;
        width: 100%;
    }
    
    .form-section-cell {
        border: 1px solid #dee2e6;
        padding: 15px;
        vertical-align: top;
        background-color: #fff;
    }
    
    .form-section-cell:first-child {
        border-left: 2px solid #0066cc;
    }
    
    .form-field-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        text-align: center;
        font-size: 14px;
        padding: 5px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }
    
    .form-field-input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        text-align: center;
        font-size: 14px;
        background-color: #fff;
        margin-top: 5px;
    }
    
    .form-field-input:focus {
        border-color: #0066cc;
        box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.25);
        outline: none;
    }
    
    .form-textarea {
        width: 100%;
        min-height: 100px;
        padding: 10px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        text-align: left;
        font-size: 14px;
        background-color: #fff;
        resize: vertical;
        margin-top: 5px;
    }
    
    .form-textarea:focus {
        border-color: #0066cc;
        box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.25);
        outline: none;
    }
    
    .form-select-style {
        width: 100%;
        padding: 10px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        text-align: center;
        font-size: 14px;
        background-color: #fff;
        margin-top: 5px;
    }
    
    .form-select-style:focus {
        border-color: #0066cc;
        box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.25);
        outline: none;
    }
    
    .section-title {
        font-weight: bold;
        font-size: 16px;
        color: #000;
        text-align: center;
        padding: 12px;
        background-color: #e9ecef;
        border-bottom: 2px solid #0066cc;
        margin: 0;
        text-transform: uppercase;
    }
    
    .images-column {
        background-color: #f8f9fa;
        padding: 10px;
        min-height: 800px;
        border-right: 2px solid #dee2e6;
    }
    
    .form-column {
        padding: 20px;
        background-color: #fff;
    }
    
    .form-section-wrapper {
        margin-bottom: 20px;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        overflow: hidden;
    }
    
    .form-actions {
        margin-top: 30px;
        padding: 20px;
        border-top: 2px solid #dee2e6;
        background-color: #f8f9fa;
    }
    
</style>

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0 text-primary fw-bold">{{ $form->name }}</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('training.index', [$locale]) . '#' . $category->code }}" class="btn btn-secondary btn-sm">
                        <i class="ti ti-arrow-back-up"></i>
                        {{ __("app.back") }}
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                
                @php
                    $images_to_show = ($form_images ?? $form->images ?? collect());
                    $images_to_show = collect($images_to_show);
                @endphp
                
                <div class="row g-0">
                    @if ($images_to_show->count())
                        <div class="col-md-2 images-column">
                            @if ($images_to_show->count())
                                <div class="position-relative form-images-layer" style="min-height: 800px; width: 100%;">
                                    @foreach ($images_to_show as $form_image)
                                    @php
                                        $style_rules = [];
                                        $style_rules[] = 'position:absolute';
                                        $style_rules[] = 'max-width:180px';
                                        $style_rules[] = 'max-height:180px';
                                        $style_rules[] = 'background:#fff';
                                        $style_rules[] = 'padding:4px';
                                        $style_rules[] = 'border-radius:20px';
                                        $style_rules[] = 'box-shadow:0 2px 8px rgba(15,23,42,0.12)';
                                        $style_rules[] = 'margin-top:' . intval($form_image->margin_top ?? 0) . 'px';
                                        $style_rules[] = 'margin-left:' . intval($form_image->margin_left ?? 0) . 'px';
                                        $style_rules[] = 'margin-right:' . intval($form_image->margin_right ?? 0) . 'px';
                                        $style_rules[] = 'margin-bottom:' . intval($form_image->margin_bottom ?? 0) . 'px';
                                    @endphp
                                    <div class="form-image-item" style="{{ implode(';', $style_rules) }}; z-index: {{ 100 + $loop->index }};">
                                        <img src="{{ Storage::url($form_image->image_path) }}" alt="form-image-{{ $form_image->id }}" class="img-fluid" style="max-width: 100%; max-height: 100%;">
                                    </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                    <div class="{{ $images_to_show->count() ? 'col-md-10' : 'col-md-12' }} form-column">
                        <div class="niobec-form-content">
                            @foreach ($form_fields as $i => $form_field)
                            <div class="form-section-wrapper">
                                @include('lib.form-field')
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
