@extends('layouts.app-bo')

@section('title', __('meeting_themes.edit'))

@section('content')
<div class="main-content container-fluid">
    <section class="section">
        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0">{{ __('meeting_themes.edit') }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('meeting-themes.update', [$locale, $theme]) }}" method="POST">
                            @include('meeting_themes._form', ['theme' => $theme])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

