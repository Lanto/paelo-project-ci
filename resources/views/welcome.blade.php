<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application de formation</title>

    <link rel="stylesheet" href="{{url('assets/css/bootstrap.css')}}">

    <link rel="stylesheet" href="{{url('assets/vendors/chartjs/Chart.min.css')}}">

    <link rel="stylesheet" href="{{url('assets/vendors/perfect-scrollbar/perfect-scrollbar.css')}}">
    <link rel="stylesheet" href="{{url('assets/css/app.css')}}">
    <link rel="shortcut icon" href="{{url('assets/images/favicon.svg')}}" type="image/x-icon">
</head>
    <body> <header>

                        
                    </header>

    <div id="app">
        <div id="sidebar" class=''>
            <div class="sidebar-wrapper">
            <div class="sidebar-header">
        <img src="assets/images/logo.svg" alt="" srcset="">
    </div>
    @if (Route::has('login'))
                            <nav class="navbar-nav d-flex align-items-center navbar-light ml-auto">
                                @auth
                                <a href="{{ Auth::user()->supervisor == 'Administrator' ? route('admin.dashboard', ['locale' => app()->getLocale()]) : route('dashboard', ['locale' => app()->getLocale()]) }}">
                                            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                                </a>               <!-- Navigation Links -->
                                <div class="hidden space-x-10 sm:-my-px sm:ms-8 sm:flex">
                                    <x-nav-link :href="Auth::user()->supervisor == 'Administrator' ? route('admin.dashboard', ['locale' => app()->getLocale()]) : route('dashboard', ['locale' => app()->getLocale()])" :active="Auth::user()->supervisor == 'Administrator' ? request()->routeIs('admin.dashboard') : request()->routeIs('admin.dashboard') ">
                                        {{ __('Dashboard') }}
                                    </x-nav-link>
                                </div>
                                @else
                                    <a
                                        href="{{ route('login', ['locale' => 'fr']) }}"
                                    >
                                        Log in
                                    </a>

                                    @if (Route::has('register'))
                                        <a
                                            href="{{ route('register') }}"
                                        >
                                            Register
                                        </a>
                                    @endif
                                @endauth
                            </nav>
                        @endif
    </div>
        </div>
        <div id="main">

            <nav class="navbar navbar-header navbar-expand navbar-light">
                <a class="sidebar-toggler" href="#"><span class="navbar-toggler-icon"></span></a>
                <button class="btn navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
             
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav d-flex align-items-center navbar-light ml-auto">

                        <li class="dropdown nav-icon mr-2">
                            <a href="#" data-toggle="dropdown" class="nav-link  dropdown-toggle nav-link-lg nav-link-user">
                                <div class="d-lg-inline-block">
                                    <i data-feather="user"></i>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                            @if (Route::has('login'))
                            <nav class="-mx-6 flex flex-1 justify-end">
                                @auth
                                <x-nav-link :href="Auth::user()->supervisor== 'Administrator' ? route('admin.dashboard', ['locale' => app()->getLocale()]) : route('dashboard', ['locale' => app()->getLocale()])" :active="Auth::user()->supervisor== 'Administrator' ? request()->routeIs('admin.dashboard') : request()->routeIs('admin.dashboard') ">
                                    {{ __('Dashboard') }}
                                </x-nav-link>
                                @else
                                    <a
                                        href="{{ route('login', ['locale' => 'fr']) }}"
                                    >
                                        Log in
                                    </a>

                                    @if (Route::has('register'))
                                        <a
                                            href="{{ route('register') }}"
                                        >
                                            Register
                                        </a>
                                    @endif
                                @endauth
                            </nav>
                        @endif

                            </div>
                        </li>
                        
                    </ul>
                </div>
            </nav>
            
<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">

            <div class="col-12">
                <h1 style="font-family: sans-serif;  font-size: 60px;  color: #000;  font-weight: bold;  text-transform: uppercase;  margin: 0;  text-align: center;">Application de formation<br><p style="font-size: 20px;">Outil de gestion de compétence pour les entreprises</p></h1>


            </div>

        </div>


    </div>
      <!-- ======= Hero Section ======= -->
  <section id="hero" class="hero d-flex align-items-center">

<div class="container">
  <div class="row">
    <div class="col-lg-6 d-flex flex-column justify-content-center">
      <h1>Outil de gestion de compétence pour les entreprises</h1>
      <h2>Il s’agit d’un système de gestion de l’apprentissage.
</h2>

        <div class="text-center">
          <a href="#about" class="btn btn-dark">
            <span>Get Started</span>
            <i class="bi bi-arrow-right"></i>
          </a>
        </div>
    </div>
    <div class="col-lg-6 hero-img" data-aos="zoom-out" data-aos-delay="200">
      <img src="{{url('assets/images/accueil/hero-img.png')}}" class="img-fluid" alt="">
    </div>
  </div>
</div>

</section>
        <div class="row">
        <div class="col-3"></div>
        <div class="col-6">
            <img border="0" width="25%" src="{{url('assets/images/accueil/1.svg')}}">
            <img border="0" width="25%" src="{{url('assets/images/accueil/2.png')}}">
            <img border="0" width="25%" src="https://badges.softwareadvice.com/reviews/e8551318-90f7-4f20-a643-6e3dcc097460">
        </div>
        <div class="col-3"></div>

        </div>
<!-- End Hero -->
    <!-- Basic Card types section end -->
    
    <!-- Card Captions and Overlay section start -->

    <!-- Card Captions and Overlay section end -->
    

</div>

            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-left">
                    © Global Formation Inc. 2024 - Cliquez ici pour consulter notre politique de confidentialité et de protection des renseignements personnels</div>
                </div>
            </footer>
        </div>
    </div>
    <script src="{{url('assets/js/feather-icons/feather.min.js')}}"></script>
    <script src="{{url('assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js')}}"></script>
    <script src="{{url('assets/js/app.js')}}"></script>

    <script src="{{url('assets/vendors/chartjs/Chart.min.js')}}"></script>
    <script src="{{url('assets/vendors/apexcharts/apexcharts.min.js')}}"></script>
    <script src="{{url('assets/js/pages/dashboard.js')}}"></script>

    <script src="{{url('assets/js/main.js')}}"></script>
</body>
</html>