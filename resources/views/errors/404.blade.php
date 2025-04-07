@extends('layouts.app-guest')
@section('title', '404 - Not Found')
@section('content')
  <div style="text-align: center; padding: 60px;">
    <h1>404 - Not found</h1>
    <p>Page not found.</p>
    <button onclick="window.history.back()" class="btn btn-secondary">⬅ Back</button>
  </div>
@endsection