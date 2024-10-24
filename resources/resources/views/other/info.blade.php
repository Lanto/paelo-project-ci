@extends('layouts.app-bo')
@section('title', __('other.info'))
@section('content')

<div class="main-content container-fluid">
    <div class="site-about">
        <div class="card">
            <p class="text-center" style="margin-bottom:0"> <a class="text" href="#">Click here to access our guides</a> </p>
        </div>

        <div class="row">
            <div class="col-lg-5 card">
                <div class="i-container" style="background: rgb(77, 220, 188);">
                    <i data-feather="list"></i>
                </div>
                <h1 class="titre">About</h1>

                <p class="text2">This is a learning management system. <br> It manages on the job professional training, procedures and regular health and safety training. </p>
                <br>
                <h4 class="text2"><b>Version Paélo</b> </h4>
                <h4 class="text2">PA-2023-11:</h4>
            </div>
            <div class="col-lg-2"></div>
            <div class="col-lg-5 card">
                <div class="i-container" style="background: rgb(77, 220, 188);">
                    <i data-feather="phone"></i>
                </div>
                <h1 class="titre">Contact</h1>
                <p class="text2">If you have any questions regarding this application please contact us.</p><br>

                <h3>Support | PAELO Inc.:</h3>
                <ul style="list-style:none">
                    <li class="text2"><i data-feather="chevron-right"></i>&nbsp;Téléphone : 1-819-378-4747</li>
                    <li class="text2"><i data-feather="chevron-right"></i>&nbsp;E-mail : <a href="mailto: https://www.paelo.ca">support@paelo.ca</a> </li>
                    <li class="text2"><i data-feather="chevron-right"></i>&nbsp;Site web: <a href="https://www.paelo.ca" target="new">www.paelo.ca</a></li>
                </ul>
            </div>

            <br>
            <div class="card">
                <p class="text-center text"> 🌝 Thank you 🌝 </p>
            </div>

            <br>
            <div class="text-center">
            </div>
        </div>
    </div>
</div>
@endsection