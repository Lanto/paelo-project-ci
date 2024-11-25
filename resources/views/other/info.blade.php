@extends('layouts.app-bo')
@section('title', __('other.info'))
@section('content')

<div class="main-content container-fluid">
    <div class="site-about">
        <div class="card">
            <p class="text-center" style="margin-bottom:0"> <a class="text" href="#">{{ __('info.access_guides') }}</a> </p>
        </div>

        <div class="row">
            <div class="col-lg-5 card">
                <div class="i-container" style="background: rgb(77, 220, 188);">
                    <i data-feather="list"></i>
                </div>
                <h1 class="titre">{{ __('info.about_title') }}</h1>

                <p class="text2">{{ __('info.description') }}</p>
                <br>
                <h4 class="text2"><b>{{ __('info.version_title') }}</b> </h4>
                <h4 class="text2">{{ __('info.version_code') }}</h4>
            </div>
            <div class="col-lg-2"></div>
            <div class="col-lg-5 card">
                <div class="i-container" style="background: rgb(77, 220, 188);">
                    <i data-feather="phone"></i>
                </div>
                <h1 class="titre">{{ __('info.contact_title') }}</h1>
                <p class="text2">{{ __('info.contact_description') }}</p><br>

                <h3>{{ __('info.support') }}</h3>
                <ul style="list-style:none">
                <li class="text2"><i data-feather="chevron-right"></i>&nbsp;{{ __('info.phone') }} : 1-819-378-4747</li>
<li class="text2"><i data-feather="chevron-right"></i>&nbsp;{{ __('info.email') }} : <a href="mailto:support@paelo.ca">support@paelo.ca</a> </li>
<li class="text2"><i data-feather="chevron-right"></i>&nbsp;{{ __('info.website') }} : 
    <a href="{{ App::getLocale() === 'fr' ? 'https://www.paelo.ca/fr' : 'https://www.paelo.ca/en' }}" target="new">
        {{ App::getLocale() === 'fr' ? 'www.paelo.ca/fr' : 'www.paelo.ca/en' }}
    </a>
</li>
                </ul>
            </div>

            <br>
            <div class="card">
                <p class="text-center text"> {{ __('info.thank_you') }} </p>
            </div>

            <br>
            <div class="text-center">
            </div>
        </div>
    </div>
</div>
@endsection
