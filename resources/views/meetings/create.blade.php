@extends('layouts.app-bo')

@section('title', __('meetings.create'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">{{ __('meetings.create') }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('meetings.store', $locale) }}" method="POST">
                            @include('meetings._form')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

