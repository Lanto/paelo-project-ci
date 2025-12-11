@extends('layouts.app-bo')
@section('title', __('other.guides'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                @if ($type == 'media')
                    <iframe width="100%" height="600px" frameborder="0" title="{{ $name }}"
                        src="https://view.officeapps.live.com/op/embed.aspx?src={{ $path }}"
                        allowfullscreen>
                    </iframe>
                @else
                    <div class="m-5 text-center">
                        <h1 class="m-5">
                            {{ __('message.file_not_found') }}
                        </h1>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection