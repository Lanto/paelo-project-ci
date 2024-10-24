@extends('layouts.app-bo')
@section('title', $form->name)
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header text-bg-primary">
                <div class="row">
                    <div class="col-md-9">
                        <h4 class="mb-0 text-white">{{ $form->name }}</h4>
                    </div>
                    <div class="col-md-3 text-end gap-6">
                        <a href="{{ route('training.index', [$locale]) . '#' . $category->code }}" class="btn btn-secondary align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @foreach ($form_fields as $i => $form_field)
                    @include('lib.form-field')
                @endforeach
            </div>
        </div>
    </section>
</div>

@endsection