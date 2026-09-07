@extends('work-card.base')

@section('title', __('work_card.parkings.edit'))

@section('work-card-content')
    <div class="row p-3">
        <div class="col-12">
            <h1>{{ __('work_card.parkings.edit') }}</h1>
        </div>
    </div>
    <div class="row px-3 mb-3">
        <div class="col">
            <form action="{{ route('work-card.parkings.update', ['locale' => app()->getLocale(), 'parking' => $parking]) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-8 mb-3">
                        <div class="form-group">
                            <label for="name">{{ __('app.name') }}</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ $parking->name }}"
                                placeholder="{{ __('work_card.parkings.name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 text-end mt-4">
                        <a href="{{ route('work-card.parkings.index', ['locale' => app()->getLocale()]) }}"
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
