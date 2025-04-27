@extends('layouts.app-guest')
@section('title', '403 - Forbidden')
@section('content')
  <div style="text-align: center; padding: 60px;">
    <h1>403 - Forbidden</h1>
    <p>You do not have permission to view this page.</p>
    <button onclick="window.history.back()" class="btn btn-secondary">⬅ Back</button>
  </div>
@endsection