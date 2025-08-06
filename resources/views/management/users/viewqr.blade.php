@extends('layouts.app-bo')
@section('title', __('users.users'))
@section('content')     
<div class="main-content container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="row justify-content-center">
                <div class="col-md-10 text-center">
                    <h4 class="mb-4">{{ __('users.qr_code') }}</h4>    
                    <p style="color:black;font-size:20px;">{{ $mdp }}</p>                
                    <div class="qr-container mb-4">
                        
                        <img src="{{ $qrCode }}" alt="QR Code">
                    </div>
                    <p style="color:black;font-size:20px;">{{ $mdp2 }}</p>
                </div>
            </div>
            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('users.downloadQrCode', [$locale, $id]) }}" class="btn btn-primary">
                    {{ __('app.download') }}
                </a>
                <a href="{{ route('admin.dashboard', $locale) }}" class="btn btn-secondary">{{ __('app.back') }}</a>
                
            </div>
        </div>
    </div>
</div>

<style>
    .qr-container {
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        display: inline-block;
    }

    .qr-container img {
        max-width: 100%;
        height: auto;
    }

    .code-info {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
    }
</style>
@endsection