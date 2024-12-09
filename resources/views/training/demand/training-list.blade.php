<label for="training_ids">{{ __('app.training_name') }}</label>
<select class="form-select select2" id="training_ids" name="training_ids[]" aria-label="{{ __('app.training_name') }}" multiple="multiple">
    <option value="">{{ __('app.select') }} ...</option>
    @foreach ($trainings as $training)
    <option value="{{ $training->id }}">{{ $training->name }} [{{ $training->prefix }}]</option>
    @endforeach
</select>