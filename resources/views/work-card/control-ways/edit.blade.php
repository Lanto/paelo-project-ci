@extends('work-card.base')

@section('title', __('work_card.control-ways.edit'))

@section('work-card-content')
    <div class="row p-3">
        <div class="col-12">
            <h1>{{ __('work_card.control-ways.edit') }}</h1>
        </div>
    </div>
    <div class="row px-3 mb-3">
        <div class="col">
            <form action="{{ route('work-card.control-ways.update', ['locale' => app()->getLocale(), 'controlWay' => $controlWay]) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-8 mb-3">
                        <div class="form-group">
                            <label for="name">{{ __('app.name') }}</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ $controlWay->name }}"
                                placeholder="{{ __('work_card.control-ways.name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 text-end mt-4">
                        <a href="{{ route('work-card.control-ways.index', ['locale' => app()->getLocale()]) }}"
                            class="btn btn-secondary">
                            <iconify-icon icon="tabler:arrow-left"></iconify-icon> <span
                                class="ms-2">{{ __('app.back') }}</span>
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <iconify-icon icon="tabler:device-floppy"></iconify-icon> <span
                                class="ms-2">{{ __('app.save') }}</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
