@php $required = $form_field->required ? 'required' : ''; @endphp
@php $disabled = isset($is_view) && $is_view == true ? 'disabled' : ''; @endphp
@php $answer = isset($user_form) && array_key_exists($form_field->field, $user_form->answers) ? $user_form->answers[$form_field->field] : '' @endphp
@if (in_array($form_field->type, array(1, 2, 11, 12, 13, 14, 15)))
    <input type="hidden" name="{{ $form_field->field }}" value="{{ $answer }}"/>
@endif
@switch($form_field->type)
    @case(1)
        <h4 class="card-title">{{ $form_field->field }}</h4>
        @break
    @case(2)
        <hr/>
        @break
    @case(3)
        <div class="row mb-3">
            <div class="col-md-8">
                <label class="form-label">{{ $form_field->field }} : </label>
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control" name="{{ $form_field->field }}" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(4)
        <div class="row mb-3">
            <div class="col-md-8">
                <label class="form-label">{{ $form_field->field }} : </label>
            </div>
            <div class="col-md-4">
                <input type="number" class="form-control" name="{{ $form_field->field }}" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(5)
        <div class="row mb-3">
            <div class="col-md-8">
                <label class="form-label">{{ $form_field->content }} : </label>
            </div>
            <div class="col-md-4">
                <select class="form-select" name="{{ $form_field->field }}" {{ $required }} {{ $disabled }}>
                    <option value=""></option>
                    @foreach ($form_field->list as $value)
                        @php $selected = $answer == $value ? 'selected' : ''; @endphp;
                        <option value="{{ $value }}" {{ $selected }}>{{ $value }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        @break
    @case(6)
        <div class="row mb-3">
            <div class="col-md-8">
                <label class="form-label">{{ $form_field->field }} : </label>
            </div>
            <div class="col-md-4">
                <input type="tel" class="form-control" name="{{ $form_field->field }}" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(7)
        <div class="row mb-3">
            <div class="col-md-8">
                <label class="form-label">{{ $form_field->field }} : </label>
            </div>
            <div class="col-md-4">
                <input type="email" class="form-control" name="{{ $form_field->field }}" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(8)
        <div class="row mb-3">
            <div class="col-md-8">
                <label class="form-label">{{ $form_field->field }} : </label>
            </div>
            <div class="col-md-4">
                @php $checked = $answer ? 'checked' : ''; @endphp
                <input type="checkbox" class="form-check" name="{{ $form_field->field }}" value="{{ $answer }}" $checked }} {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(9)
        <div class="row mb-3">
            <div class="col-md-8">
                <label class="form-label">{{ $form_field->field }} : </label>
            </div>
            <div class="col-md-4">
                <input type="date" class="form-control" name="{{ $form_field->field }}" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(10)
        <div class="row mb-3">
            <div class="col-md-8">
                <label class="form-label">{{ $form_field->field }} : </label>
            </div>
            <div class="col-md-4">
                <input type="number" class="form-control" name="{{ $form_field->field }}" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(11)
        <h5 class="card-title">{{ $form_field->field }}</h5>
        @break
    @case(12)
        <span class="mb-3 badge  bg-default-subtle text-none" style="border: solid 1px #eee;padding: 20px;width: 100%;text-align: left;--bs-badge-color: #000;">
            {{ $form_field->content }}
        </span>
        @break
    @case(13)
        <span class="mb-3 badge  bg-primary-subtle text-primary" style="padding: 20px;width: 100%;text-align: left;--bs-badge-color: #000;">
            {{ $form_field->content }}
        </span>
        @break
    @case(14)
        <span class="mb-3 badge  bg-warning-subtle text-warning" style="padding: 20px;width: 100%;text-align: left;--bs-badge-color: #000;">
            {{ $form_field->content }}
        </span>
        @break
    @case(15)
        <span class="mb-3 badge  bg-danger-subtle text-danger" style="padding: 20px;width: 100%;text-align: left;--bs-badge-color: #000;">
            {{ $form_field->content }}
        </span>
        @break
    @case(16)
        @php $signature_name = 'signature'; @endphp
        @include('lib.form-field-signature')
        @break
    @case(17)
        @php $signature_name = 'signature_i'; @endphp
        @include('lib.form-field-signature')
        @break
    @case(18)
        @php $signature_name = 'signature_s'; @endphp
        @include('lib.form-field-signature')
        @break
    @case(19)
        <div class="row mb-3">
            <div class="col-md-8">
                <label class="form-label">{{ $form_field->field }} : </label>
            </div>
            <div class="col-md-4">
                <select class="form-select" name="{{ $form_field->field }}" {{ $required }} {{ $disabled }}>
                    <option value=""></option>
                    @foreach ($assign_users as $assign_user)
                        @php $selected = $answer == $assign_user->id ? 'selected' : ''; @endphp;
                        <option value="{{ $assign_user->id }}" {{ $selected }}>{{ $assign_user->fname }} {{ $assign_user->lname }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        @break
    @case(20)
        @php
            $rows = intval($form_field->rows_number ?? 4);
            if ($rows <= 0) {
                $rows = 4;
            }
        @endphp
        @if ($form_field->content)
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="alert alert-info" role="alert">
                        {!! nl2br(e($form_field->content)) !!}
                    </div>
                </div>
            </div>
        @endif
        <div class="row mb-3">
            <div class="col-md-12">
                <label class="form-label">{{ $form_field->field }} : </label>
                <textarea class="form-control" name="{{ $form_field->field }}" rows="{{ $rows }}" {{ $required }} {{ $disabled }}>{{ $answer }}</textarea>
            </div>
        </div>
        @break
    @case(21)
        @php
            $field_name_html = str_replace(' ', '_', $form_field->field);
            $image_position = $form_field->image_position ?? 'right'; // Par défaut: droite
            $upload_col_order = ($image_position == 'left') ? 'order-2' : 'order-1';
            $preview_col_order = ($image_position == 'left') ? 'order-1' : 'order-2';
        @endphp
        <div class="row mb-4">
            <div class="col-md-12">
                <label class="form-label mb-3"><strong>{{ $form_field->field }}</strong></label>
                <div class="card border">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 {{ $upload_col_order }}">
                                <div class="mb-3">
                                    <label class="form-label">{{ __('app.upload_image') }}</label>
                                    <input type="file" class="form-control" id="image_{{ $field_name_html }}" name="{{ $field_name_html }}" accept="image/*" {{ $required }} {{ $disabled }} onchange="previewImage(this, 'preview_{{ $field_name_html }}', 'placeholder_{{ $field_name_html }}')"/>
                                    <small class="form-text text-muted">{{ __('app.image_upload_hint') }}</small>
                                </div>
                            </div>
                            <div class="col-md-6 {{ $preview_col_order }}">
                                <div class="text-center">
                                    <label class="form-label">{{ __('app.image_preview') }}</label>
                                    <div class="border rounded p-3" style="min-height: 200px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa;">
                                        @if ($answer)
                                            <img id="preview_{{ $field_name_html }}" src="{{ $answer }}" alt="{{ $form_field->field }}" class="img-fluid" style="max-width: 100%; max-height: 300px; border-radius: 4px;" />
                                            <div id="placeholder_{{ $field_name_html }}" style="display: none;" class="text-muted">
                                                <i class="ti ti-photo fs-1"></i>
                                                <p class="mt-2">{{ __('app.no_image_selected') }}</p>
                                            </div>
                                        @else
                                            <img id="preview_{{ $field_name_html }}" src="" alt="" class="img-fluid" style="max-width: 100%; max-height: 300px; border-radius: 4px; display: none;" />
                                            <div id="placeholder_{{ $field_name_html }}" class="text-muted">
                                                <i class="ti ti-photo fs-1"></i>
                                                <p class="mt-2">{{ __('app.no_image_selected') }}</p>
                                            </div>
                                        @endif
                                    </div>
                                    @if ($answer)
                                        <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeImage('{{ $field_name_html }}')" {{ $disabled }}>
                                            <i class="ti ti-trash"></i> {{ __('app.remove_image') }}
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            function previewImage(input, previewId, placeholderId) {
                const file = input.files[0];
                const preview = document.getElementById(previewId);
                const placeholder = document.getElementById(placeholderId);
                
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                        if (placeholder) placeholder.style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.src = '';
                    preview.style.display = 'none';
                    if (placeholder) placeholder.style.display = 'block';
                }
            }
            
            function removeImage(fieldName) {
                const input = document.getElementById('image_' + fieldName);
                const preview = document.getElementById('preview_' + fieldName);
                const placeholder = document.getElementById('placeholder_' + fieldName);
                
                if (input) input.value = '';
                if (preview) {
                    preview.src = '';
                    preview.style.display = 'none';
                }
                if (placeholder) placeholder.style.display = 'block';
            }
        </script>
        @break
    @default
        <p>{{ $form_field->field }}</p>
@endswitch