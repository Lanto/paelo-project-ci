@extends('layouts.app') <!-- Assurez-vous d'utiliser le bon layout -->

@section('content')
<div class="container">
    <h1 class="mb-4">Videos de la catégorie : {{ $category->name }}</h1>
    <div class="row g-4">
        @foreach($libraryvideo as $libraryvideos)
            <div class="col-sm-6 col-xxl-4">
                <div class="card overflow-hidden rounded-2 border shadow-sm">
                    <img src="{{ asset('storage/' . $libraryvideos->image) }}" alt="{{ __('menus.libraryvideos') }}" class="img-fluid card-img-top">
                    <div class="card-body">
                        <h6 class="fw-semibold fs-5 mb-2 text-primary">Department: {{ $libraryvideos->department->name }}</h6>
                        <h6 class="fw-semibold fs-5 mb-2 text-secondary">Post: {{ $libraryvideos->work->name }}</h6>
                        <video controls controlslist="nodownload" disablePictureInPicture oncontextmenu="return false;" class="w-100 mt-2">
                            <source src="{{ asset('storage/' . $libraryvideos->video) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
