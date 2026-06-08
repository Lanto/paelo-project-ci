<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Paelo') }} - @yield('title')</title>
    <link rel="stylesheet" href="{{ url('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="shortcut icon" href="{{url('assets/images/favicon.svg')}}" type="image/x-icon">
    <link rel="stylesheet" href="{{ url('assets/css/app.css') }}">
    <style>
        #particles-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 9;
            pointer-events: none;
            opacity: 0.7;
        }
        #auth .card {
            position: relative;
            z-index: 10;
        }
    </style>
</head>

<body>
    <canvas id="particles-canvas"></canvas>
    <div id="auth">
        <div class="container">
            <div class="row">
                <div class="col-md-5 col-sm-12 mx-auto">
                    <div class="card pt-4">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{url('assets/js/feather-icons/feather.min.js')}}"></script>
    <!-- <script src="{{url('assets/js/app.js')}}"></script> -->
    <script src="{{url('assets/js/main.js')}}"></script>
    <script src="{{ url('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('assets/js/particles-network.js') }}"></script>
    @stack('scripts')
</body>

</html>