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
                        @if ($assigned_training)
                        <a href="{{ route('presentiel.view', [$locale, $assigned_training->presentiel_id]) }}" class="btn btn-secondary align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                        @elseif (isset($user_form) && $user_form)
                        <a href="{{ route('train-user.index', [$locale, $user_form->category_id]) }}" class="btn btn-secondary align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                        @else
                        <a href="{{ url()->previous() }}" class="btn btn-secondary align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                        @endif
                        @if ($is_view && $user_form->completed)
                        <a href="{{ route('user-form.print', [$locale, $user_form->id]) }}" target="_blank" class="btn btn-success align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-printer fs-4"></i>
                            {{ __("app.print") }}
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                @php
                    $images_to_show = ($form_images ?? $form->images ?? collect());
                    $images_to_show = collect($images_to_show);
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
                    @endif
                    @foreach ($form_fields as $i => $form_field)
                    @if (!(isset($user_form) && $user_form && $is_view && $form_field->type == 19))
                    @include('lib.form-field')
                    @endif
                    @endforeach
                    @if (!$is_view)
                    <div class="form-actions">
                        <div class="card-body border-top text-center">
                            @if (isset($fill) || $form->is_supervisor)
                            <button type="submit" class="btn btn-primary m-3" onclick="save_signature();save_signature_i();save_signature_s();">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.save_the_form_as_it_is') }}
                            </button>
                            <button type="submit" class="btn btn-success m-3" name="is_submitted" value="1" onclick="save_signature();save_signature_i();save_signature_s();">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.submit_form') }}
                            </button>
                            @else
                            <button type="submit" class="btn btn-primary m-3" name="is_submitted" value="1" onclick="save_signature();save_signature_i();save_signature_s();">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.save_form') }}
                            </button>
                            @endif
                        </div>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </section>
</div>

@endsection