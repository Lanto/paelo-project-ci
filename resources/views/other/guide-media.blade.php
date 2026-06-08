@extends('layouts.app-bo')
@section('title', __('other.guides') . ' - ' . $guide->label)
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                @if ($type == 'file')
                    @if ($extension == 'pdf')
                        <iframe width="100%" style="height:75vh;" frameborder="0" title="{{ $name }}"
                            src="{{ $path }}"
                            allowfullscreen>
                        </iframe>
                    @else
                        <iframe width="100%" style="height:75vh;" frameborder="0" title="{{ $name }}"
                            src="https://view.officeapps.live.com/op/embed.aspx?src={{ $path }}"
                            allowfullscreen>
                        </iframe>
                    @endif
                @elseif ($type == 'video')
                    <video
                        src="{{ $path }}"
                        title="{{ $name }}"
                        autoplay controls disablePictureInPicture
                        oncontextmenu="return false;"
                        controlslist="nodownload"
                        style="width:75%;height:auto;margin:auto;display:block;">
                        {{ __('message.your_browser_does_not_support_the_video_tag') }}
                    </video>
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