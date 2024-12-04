<select class="form-select select2" id="training_id" name="training_id" aria-label="{{ __('app.training_name') }}">
    <option value="">{{ __('app.select') }} ...</option>
    @foreach ($trainings as $training)
    <option value="{{ $training->id }}">{{ $training->name }} [{{ $training->prefix }}]</option>
    @endforeach
</select>
<label for="training_id">{{ __('app.training_name') }}</label>