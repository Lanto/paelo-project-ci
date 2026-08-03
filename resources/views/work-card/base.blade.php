@extends('layouts.app-bo')

@section('title', __('work_card.title'))

@section('content')
<div class="card mx-2 mx-md-4 my-4">
    <div class="card-body">
        @yield('work-card-content')
    </div>
</div>
@endsection
