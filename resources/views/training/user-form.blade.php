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
            @if ($assigned_training)
            <a href="{{ route('presentiel.view', [$locale, $assigned_training->presentiel_id]) }}" class="btn btn-secondary btn-sm">
                <i class="ti ti-arrow-back-up"></i>
                {{ __("app.back") }}
            </a>
            @elseif (isset($user_form) && $user_form)
                @if (isset($form) && $form->is_supervisor == 1)
                {{-- Pour les formulaires de superviseur, retourner vers le dashboard --}}
                <a href="{{ route('train-user.index', [$locale, $user_form->category_id]) }}" class="btn btn-secondary btn-sm">
                    <i class="ti ti-arrow-back-up"></i>
                    {{ __("app.back") }}
                </a>
                @else
                {{-- Pour les autres formulaires, retourner vers la page d'assignation --}}
                <a href="{{ route('assign-users.view', [$locale, $user_form->user_id]) }}" class="btn btn-secondary btn-sm">
                    <i class="ti ti-arrow-back-up"></i>
                    {{ __("app.back") }}
                </a>
                @endif
            @else
            <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">
                <i class="ti ti-arrow-back-up"></i>
                {{ __("app.back") }}
            </a>
            @endif
            @if ($is_view && isset($user_form) && $user_form->completed)
            <a href="{{ route('user-form.print', [$locale, $user_form->id]) }}" target="_blank" class="btn btn-success btn-sm">
                <i class="ti ti-printer"></i>
                {{ __("app.print") }}
            </a>
            @endif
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
                            @if (!$is_view)
                            @php
                            if (isset($fill)) $route = route('user-form.store-fill', $locale);
                            else if (isset($assigned_training) && $assigned_training) $route = route('user-form.store-presentiel', $locale);
                            else $route = route('user-form.store-fill', $locale);
                            @endphp
                            <form action="{{ $route }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                @csrf
                                @if (isset($assigned_training))
                                <input type="hidden" name="assigned_training_id" value="{{ $assigned_training->id ?? '' }}" />
                                @endif
                                <input type="hidden" name="user_form_id" value="{{ isset($user_form) ? $user_form->id : '' }}" />
                                @if (isset($fill))
                                <input type="hidden" name="form_id" value="{{ $form->id ?? '' }}" />
                                @endif
                                @if ($assigned_training)
                                <div class="col-md-12">
                                    <div class="form-floating mb-3 select2-auto-height">
                                        <select class="form-select" name="user_id" disabled>
                                            <option value=""></option>
                                            @foreach ($trainees as $trainee)
                                            @php $selected = $assigned_training->user->id == $trainee->id ? 'selected' : ''; @endphp;
                                            <option value="{{ $trainee->id }}" {{ $selected }}>[{{ $trainee->ref }}] {{ $trainee->fname }} {{ $trainee->lname }}</option>
                                            @endforeach
                                        </select>
                                        <label for="trainer_id">{{ __('app.trainee') }}</label>
                                    </div>
                                </div>
                                <hr />
                                @endif
                            
                        <div class="niobec-form-content">
                            @foreach ($form_fields as $i => $form_field)
                            @if (!(isset($user_form) && $user_form && $is_view && $form_field->type == 19))
                            <div class="form-section-wrapper">
                                @include('lib.form-field')
                            </div>
                            @endif
                            @endforeach
                        </div>
                            
                        <div class="form-actions">
                            <div class="text-center">
                                @if (isset($fill) || $form->is_supervisor)
                                <button type="submit" class="btn btn-primary m-2" onclick="if(typeof save_signature === 'function') save_signature(); if(typeof save_signature_i === 'function') save_signature_i(); if(typeof save_signature_s === 'function') save_signature_s();">
                                    <i class="ti ti-device-floppy fs-4"></i>
                                    {{ __('app.save_the_form_as_it_is') }}
                                </button>
                                <button type="submit" class="btn btn-success m-2" name="is_submitted" value="1" onclick="if(typeof save_signature === 'function') save_signature(); if(typeof save_signature_i === 'function') save_signature_i(); if(typeof save_signature_s === 'function') save_signature_s();">
                                    <i class="ti ti-device-floppy fs-4"></i>
                                    {{ __('app.submit_form') }}
                                </button>
                                @else
                                <button type="submit" class="btn btn-primary m-2" name="is_submitted" value="1" onclick="if(typeof save_signature === 'function') save_signature(); if(typeof save_signature_i === 'function') save_signature_i(); if(typeof save_signature_s === 'function') save_signature_s();">
                                    <i class="ti ti-device-floppy fs-4"></i>
                                    {{ __('app.save_form') }}
                                </button>
                                @endif
                            </div>
                        </div>
                        </form>
                        @else
                        <div class="niobec-form-content">
                            @foreach ($form_fields as $i => $form_field)
                            @if (!(isset($user_form) && $user_form && $is_view && $form_field->type == 19))
                            <div class="form-section-wrapper">
                                @include('lib.form-field')
                            </div>
                            @endif
                            @endforeach
                        </div>
                        @endif
                        
                        <!-- Définir les fonctions de signature vides si elles n'existent pas -->
                        <script>
                            if (typeof save_signature === 'undefined') {
                                function save_signature() {}
                            }
                            if (typeof save_signature_i === 'undefined') {
                                function save_signature_i() {}
                            }
                            if (typeof save_signature_s === 'undefined') {
                                function save_signature_s() {}
                            }
                            
                            // Initialize Select2 for "Assign to user" fields with search functionality
                            $(document).ready(function() {
                                $('.assign-user-select2').select2({
                                    width: '100%',
                                    placeholder: '{{ __("app.search") }}...',
                                    allowClear: true,
                                    language: {
                                        noResults: function() {
                                            return '{{ __("app.no_results_found") }}';
                                        },
                                        searching: function() {
                                            return '{{ __("app.searching") }}...';
                                        }
                                    }
                                });
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection