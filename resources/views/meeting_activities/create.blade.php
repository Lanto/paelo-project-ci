@extends('layouts.app-bo')

@section('title', __('meeting_activities.create'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">{{ __('meeting_activities.create') }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('meeting-activities.store', $locale) }}" method="POST">
                            @include('meeting_activities._form')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

