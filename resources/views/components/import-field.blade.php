@props([
    'field_name' => '',
    'required' => false,
    'notes' => false,
    'disabled' => false,
    'translation_file' => 'users',
    'translation' => null,
    'default' => false,
])


<div class="row" style="margin-top: 25px;" id="{{ $field_name }}_row" style="display: inline-block;">
    <div class="col-lg-2">
        <input type="checkbox" id="{{ $field_name }}_exists" name="{{ $field_name }}_exists"
            {{ $disabled ? 'disabled checked' : ($required ? 'checked' : '') }} class="exists" />
    </div>
    <div class="col-lg-5">
        <label class="control-label" for="{{ $field_name }}"
            style="font-size:1.2rem; {{ $required ? 'color:red; font-weight:bold;' : '' }}">{{ __($translation_file . '.' . ($translation ? $translation : $field_name)) }}</label>
        <p style="color:green;"><i>{{ $notes ? __($translation_file . '.' . $notes) : '' }}</i></p>
        <p style="color:blue;"><i>{{ $default ? __($translation_file . '.' . $default) : '' }}</i></p>
    </div>
    <div class="col-lg-5">
        <input type="text" name="{{ $field_name }}" id="{{ $field_name }}"
            value="{{ $disabled ? __($translation_file . '.' . $field_name) : '' }}"
            class="form-control input-lg @error($field_name) is-invalid @enderror" oninput="checkField(this)" />
        <div style="font-weight:bold; color:red;" id="{{ $field_name }}_errors"></div>
    </div>

    @if ($required)
        <input type="hidden" name="{{ $field_name }}_exists" value="on" />
    @endif

</div>
