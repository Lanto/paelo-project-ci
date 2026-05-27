@extends('layouts.app-bo')
@section('title', !isset($form_field) ? __("app.create_form_field") : (__('app.update_form_field') . ' : ' . $form_field->name))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <form action="{{ route('form-field.store', $locale) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            @csrf
            <input type="hidden" name="id" value="{{ isset($form_field) ? $form_field->id : '' }}" />
            <input type="hidden" name="company_id" value="{{ $company->id }}" />
            <input type="hidden" name="form_id" value="{{ $form->id }}" />
            <div class="card">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                @if (isset($form_field))
                                    {{ __("app.update_form_field") }} : {{ $form_field->name }}
                                @else
                                    {{ __("app.create_form_field") }}
                                @endif
                            </h4>
                            <div class="mb-3 card-subtitle"><b>{{ __('app.form') }} : </b> {{ $form->name }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6">
                            <a href="{{ route('form.edit', [$locale, $form->id]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-arrow-back-up fs-4"></i>
                                {{ __("app.back") }}
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('field') is-invalid @enderror" id="field" name="field" value="{{ old('field') ? : (isset($form_field) ? $form_field->field : '') }}" placeholder="{{ __('app.field') }}" required />
                                <label for="field">{{ __('app.field') }}</label>
                                @error('field')<div class="alert alert-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select id="type" class="form-control" name="type" aria-label="{{ __('app.type') }}" aria-required="true" aria-invalid="true" required>
                                    <option>{{ __('app.select') }} ...</option>
                                    @foreach ($form_field_types as $form_field_type)
                                        @if (!$has_assign_to_user || $form_field_type->id != 19)
                                            <option value="{{ $form_field_type->id }}" {{ isset($form_field) && $form_field_type->id == $form_field->type ? 'selected' : '' }}>{{ __('app.' . $form_field_type->name) }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <label for="type">{{ __('app.type') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row div_content">
                        <div class="col-md-12 mb-3 div_type_text div_type_text_5">
                            <span class="mb-3 badge  bg-info-subtle text-info" style="padding: 20px;width: 100%;text-align: left;">
                                {{ __('app.form_field_title_choice') }}
                            </span>
                        </div>
                        <div class="col-md-12 mb-3 div_type_text div_type_text_12">
                            <span class="mb-3 badge  bg-default-subtle text-none" style="border: solid 1px #eee;padding: 22px 28px;width: 100%;text-align: left;--bs-badge-color: #000; white-space: pre-wrap; overflow-wrap: anywhere; word-break: break-word; line-height: 1.9; letter-spacing: 0.2px;">
                                {{ __('app.form_field_title_text_plain') }}
                            </span>
                        </div>
                        <div class="col-md-12 mb-3 div_type_text div_type_text_13">
                            <span class="mb-3 badge" style="padding: 22px 28px; width: 100%; text-align: left; color: #5d87ff; background-color: #e8f1ff; border: 2px solid rgba(93, 135, 255, 0.2); white-space: pre-wrap; overflow-wrap: anywhere; word-break: break-word; line-height: 1.9; letter-spacing: 0.2px;">
                                {{ __('app.form_field_title_text_blue') }}
                            </span>
                        </div>
                        <div class="col-md-12 mb-3 div_type_text div_type_text_14">
                            <span class="mb-3 badge  bg-warning-subtle text-warning" style="padding: 22px 28px;width: 100%;text-align: left; white-space: pre-wrap; overflow-wrap: anywhere; word-break: break-word; line-height: 1.9; letter-spacing: 0.2px;">
                                {{ __('app.form_field_title_text_yellow') }}
                            </span>
                        </div>
                        <div class="col-md-12 mb-3 div_type_text div_type_text_15">
                            <span class="mb-3 badge  bg-danger-subtle text-danger" style="padding: 22px 28px;width: 100%;text-align: left; white-space: pre-wrap; overflow-wrap: anywhere; word-break: break-word; line-height: 1.9; letter-spacing: 0.2px;">
                                {{ __('app.form_field_title_text_red') }}
                            </span>
                        </div>
                        <div class="col-md-12 mb-3 div_type_text div_type_text_20">
                            <span class="mb-3 badge  bg-info-subtle text-info" style="padding: 20px;width: 100%;text-align: left;">
                                {{ __('app.form_field_title_multimodal') }}
                            </span>
                        </div>
                        <div class="col-md-12 div_type_rows_number div_type_rows_number_20">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="rows_number" name="rows_number" value="{{ old('rows_number') ? : (isset($form_field) ? $form_field->rows_number : '') }}" placeholder="{{ __('app.rows_number') }}" min="1" />
                                <label for="rows_number">{{ __('app.rows_number') }}</label>
                                <small class="form-text text-muted">{{ __('app.rows_number_hint') }}</small>
                            </div>
                        </div>
                       
                        <div class="col-md-12 mb-3 div_type_text div_type_text_21">
                            <span class="mb-3 badge  bg-info-subtle text-info" style="padding: 20px;width: 100%;text-align: left;">
                                {{ __('app.form_field_title_image') }}
                            </span>
                        </div>
                        <div class="col-md-12 div_type_image_position div_type_image_position_21">
                            <div class="form-floating mb-3">
                                <select id="image_position" class="form-control" name="image_position" aria-label="{{ __('app.image_position') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    <option value="left" {{ isset($form_field) && $form_field->image_position == 'left' ? 'selected' : '' }}>{{ __('app.left') }}</option>
                                    <option value="right" {{ isset($form_field) && $form_field->image_position == 'right' ? 'selected' : '' }}>{{ __('app.right') }}</option>
                                </select>
                                <label for="image_position">{{ __('app.image_position') }}</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="content" class="form-label">{{ __('app.content') }}</label>
                                <textarea
                                    class="form-control"
                                    id="content"
                                    name="content"
                                    rows="1"
                                    placeholder="{{ __('app.content') }}"
                                    style="white-space: pre-wrap; overflow-wrap: anywhere; word-break: break-word; line-height: 1.7; min-height: 44px; resize: none; overflow-y: hidden;"
                                >{{ old('content') ? : (isset($form_field) ? $form_field->content : '') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select id="required" class="form-control" name="required" aria-label="{{ __('app.required') }}" aria-required="true" aria-invalid="true">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    <option value="0" {{ isset($form_field) && $form_field->required == "0" ? 'selected' : '' }}>{{ __('app.no') }}</option>
                                    <option value="1" {{ isset($form_field) && $form_field->required == "1" ? 'selected' : '' }}>{{ __('app.yes') }}</option>
                                </select>
                                <label for="required">{{ __('app.required') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="card-body border-top text-center">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.save') }}
                            </button>
                            <a href="{{ route('form.edit', [$locale, $form->id]) }}" class="btn bg-danger-subtle text-danger ms-6">
                                <i class="ti ti-circle-x fs-4"></i>
                                {{ __('app.cancel') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>

<script type="text/javascript">
    $(function() {
        const contentTextarea = document.getElementById('content');
        if (contentTextarea) {
            const autoResize = function() {
                contentTextarea.style.height = 'auto';
                contentTextarea.style.height = contentTextarea.scrollHeight + 'px';
            };
            contentTextarea.addEventListener('input', autoResize);
            autoResize();
        }

        $("select#type").change(function() {
            change_type($(this).val());
        }).change();
    });

    function change_type(type) {
        var div_content = $("div.div_content");
        var div_type_text = $("div.div_type_text");
        var div_type_image_position = $("div.div_type_image_position");
        var div_type_rows_number = $("div.div_type_rows_number");
        var div_type_content = $("div.div_type_content");
        var array_content_type = ["3", "5", "12", "13", "14", "15", "20", "21"];
        var array_content_type_text = ["5", "12", "13", "14", "15", "20", "21"];
        div_type_text.hide();
        div_type_image_position.hide();
        div_type_rows_number.hide();
        div_type_content.hide();
        if (array_content_type.includes(type)) {
            div_content.show();
        } else {
            div_content.hide();
        }
        if (array_content_type_text.includes(type)) {
            $("div.div_type_text_" + type).show();
        }
        if (type == "20") {
            $("div.div_type_rows_number_20").show();
            $("div.div_type_content_20").show();
        }
        if (type == "21") {
            $("div.div_type_image_position_21").show();
        }
    }
</script>

@endsection