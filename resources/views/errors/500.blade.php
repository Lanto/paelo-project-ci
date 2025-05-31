@extends('layouts.app-guest')
@section('title', __('500 - Server Error'))
@section('content')
<div style="text-align: center; padding: 50px;">
    <h1>500 - Server Error</h1>
    <p>Sorry, something went wrong on our end.</p>
    <button onclick="window.history.back()" class="btn btn-secondary">⬅ Back</button>
</div>
@endsection