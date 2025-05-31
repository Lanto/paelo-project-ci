<div class="row">
    <div class="col-md-12">
        <div class="form-floating mb-3">
            <select class="form-select" id="type" name="type" aria-label="{{ __('app.type') }}" required>
                <option value="">{{ __('app.select') }} ...</option>
                @foreach ($training_cost_types as $training_cost_type)
                <option value="{{ $training_cost_type->id }}">{{ $training_cost_type->name }}</option>
                @endforeach
            </select>
            <label for="type">{{ __('app.type') }}</label>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-floating mb-3">
            <input type="number" class="form-control" id="cost" name="cost" placeholder="{{ __('app.cost') }}" required/>
            <label for="cost">{{ __('app.cost') }}</label>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-floating mb-3">
            <input type="date" class="form-control" id="date" name="date" placeholder="{{ __('app.date') }}" required/>
            <label for="date">{{ __('app.date') }}</label>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-floating mb-3">
            <textarea class="form-control" id="notes" name="notes" placeholder="{{ __('app.notes') }}" style="height: 80px;" required></textarea>
            <label for="notes">{{ __('app.notes') }}</label>
        </div>
    </div>
</div>