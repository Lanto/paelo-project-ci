@extends('layouts.app-guest')
@section('title', __('405 - Method Not Allowed'))
@section('content')
<div style="text-align: center; padding: 50px;">
    <h1>405 - Method Not Allowed</h1>
    <p>You tried to access this page using the wrong method.</p>
    <button onclick="window.history.back()" class="btn btn-secondary">⬅ Back</button>
</div>
@endsection