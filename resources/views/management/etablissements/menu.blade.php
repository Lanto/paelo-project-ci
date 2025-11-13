@extends('layouts.app-bo')

@section('title', __('etablissements.menu_title'))

@section('content')
<style>
    .menu-container {
        padding: 2rem 0;
    }
    .menu-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        transition: transform 0.2s;
    }
    .menu-card:hover {
        transform: translateY(-3px);
    }
    .icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.5rem;
    }
    .icon-wrapper i {
        color: white;
        font-size: 2em;
    }
    .menu-title {
        color: #333;
        text-decoration: none;
        font-size: 1.1rem;
        font-weight: 500;
    }
    .menu-title:hover {
        color: #666;
    }
</style>

<div class="main-content container-fluid">
    <div class="menu-container">
        <div class="row">
            <div class="col-lg-12">
                <a href="{{ route('etablissements.index', ['locale' => app()->getLocale()]) }}" class="text-decoration-none">
                    <div class="menu-card">
                        <div class="icon-wrapper" style="background: rgb(77, 220, 188);">
                            <i class="fas fa-building"></i>
                        </div>
                        <span class="menu-title">{{ __('etablissements.list_establishments') }}</span>
                    </div>
                </a>

                @if(auth()->user()->role_user->role_id != 6)
                    <a href="{{ route('etablissements.create', ['locale' => app()->getLocale()]) }}" class="text-decoration-none">
                        <div class="menu-card">
                            <div class="icon-wrapper" style="background: rgb(254, 227, 50);">
                                <i class="fas fa-plus"></i>
                            </div>
                            <span class="menu-title">{{ __('etablissements.create_establishment') }}</span>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 