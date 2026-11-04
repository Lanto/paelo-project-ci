@php
    $requiredChecked = filter_var(old('is_required', isset($question) ? $question->is_required : true), FILTER_VALIDATE_BOOLEAN);
    $highlightedChecked = filter_var(old('is_highlighted', isset($question) ? $question->is_highlighted : false), FILTER_VALIDATE_BOOLEAN);
    $selectedType = old('type', isset($question) ? $question->type : \App\Models\WorkCardQuestion::TYPE_YES_NO);
    $selectedTrigger = old('comment_trigger', isset($question) ? $question->comment_trigger : \App\Models\WorkCardQuestion::COMMENT_NONE);
    $selectedDepartment = old('department_id', isset($question) ? $question->department_id : null);
@endphp

<form action="{{ $action }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-12 col-md-6">
            <label for="department_id" class="form-label">{{ __('work_card.questions.department') }}</label>
            <select name="department_id" id="department_id" class="form-select" required>
                <option value="">{{ __('work_card.questions.choose_department') }}</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected((string) $selectedDepartment === (string) $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
            @error('department_id')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12 col-md-6">
            <label for="position" class="form-label">{{ __('work_card.questions.position') }}</label>
            <input type="number" name="position" id="position" class="form-control" min="0" required value="{{ old('position', isset($question) ? $question->position : 0) }}">
            @error('position')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12">
            <label for="label" class="form-label">{{ __('work_card.questions.label') }}</label>
            <textarea name="label" id="label" class="form-control" rows="3" required maxlength="5000">{{ old('label', isset($question) ? $question->label : '') }}</textarea>
            @error('label')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12 col-md-6">
            <label for="type" class="form-label">{{ __('work_card.questions.type') }}</label>
            <select name="type" id="type" class="form-select" required>
                <option value="{{ \App\Models\WorkCardQuestion::TYPE_YES_NO }}" @selected($selectedType === \App\Models\WorkCardQuestion::TYPE_YES_NO)>{{ __('work_card.questions.type_yes_no') }}</option>
                <option value="{{ \App\Models\WorkCardQuestion::TYPE_TEXT }}" @selected($selectedType === \App\Models\WorkCardQuestion::TYPE_TEXT)>{{ __('work_card.questions.type_text') }}</option>
            </select>
            @error('type')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12 col-md-6" id="comment-trigger-wrap">
            <label for="comment_trigger" class="form-label">{{ __('work_card.questions.comment_trigger') }}</label>
            <select name="comment_trigger" id="comment_trigger" class="form-select">
                <option value="{{ \App\Models\WorkCardQuestion::COMMENT_NONE }}" @selected($selectedTrigger === \App\Models\WorkCardQuestion::COMMENT_NONE)>{{ __('work_card.questions.comment_trigger_none') }}</option>
                <option value="{{ \App\Models\WorkCardQuestion::COMMENT_YES }}" @selected($selectedTrigger === \App\Models\WorkCardQuestion::COMMENT_YES)>{{ __('work_card.questions.comment_trigger_yes') }}</option>
                <option value="{{ \App\Models\WorkCardQuestion::COMMENT_NO }}" @selected($selectedTrigger === \App\Models\WorkCardQuestion::COMMENT_NO)>{{ __('work_card.questions.comment_trigger_no') }}</option>
            </select>
            @error('comment_trigger')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12 col-md-6">
            <input type="hidden" name="is_required" value="0">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" name="is_required" id="is_required" value="1" @checked($requiredChecked)>
                <label class="form-check-label" for="is_required">{{ __('work_card.questions.is_required') }}</label>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <input type="hidden" name="is_highlighted" value="0">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" name="is_highlighted" id="is_highlighted" value="1" @checked($highlightedChecked)>
                <label class="form-check-label" for="is_highlighted">{{ __('work_card.questions.is_highlighted') }}</label>
            </div>
        </div>
        <div class="col-12 d-flex flex-column flex-md-row gap-2 justify-content-md-end">
            <a href="{{ route('work-card.questions.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary">
                <iconify-icon icon="tabler:arrow-left"></iconify-icon>
                <span class="d-none d-md-inline ms-2">{{ __('app.back') }}</span>
            </a>
            <button type="submit" class="btn btn-primary">
                <iconify-icon icon="tabler:device-floppy"></iconify-icon>
                <span class="d-none d-md-inline ms-2">{{ __('app.save') }}</span>
            </button>
        </div>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const type = document.getElementById('type');
        const wrap = document.getElementById('comment-trigger-wrap');
        const trigger = document.getElementById('comment_trigger');
        if (!type || !wrap || !trigger) {
            return;
        }
        const sync = function () {
            const isText = type.value === '{{ \App\Models\WorkCardQuestion::TYPE_TEXT }}';
            wrap.classList.toggle('d-none', isText);
            if (isText) {
                trigger.value = '{{ \App\Models\WorkCardQuestion::COMMENT_NONE }}';
            }
        };
        type.addEventListener('change', sync);
        sync();
    });
</script>
