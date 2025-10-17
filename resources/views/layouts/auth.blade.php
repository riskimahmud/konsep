<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <!-- CSRF Token -->
    <meta name="author" content="Ali Kaharu">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="turbolinks-cache-control" content="no-cache">
    <meta name="turbolinks-visit-control" content="reload">

    <title>{{ Request::path() == "/" ? "" : Str::upper(Request::path()) ." - " }} {{ ApplicationHelper::company_name() }}</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png"
        href="{{ ApplicationHelper::company_photo() == '-' ? asset('/storage/website/alfaicon.svg') : asset('/storage/' . ApplicationHelper::company_photo()) }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/5.5.0/collection/components/icon/icon.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.1.0/css/adminlte.min.css">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/css/particles.css') }}">
</head>

<body class="hold-transition {{ ApplicationHelper::dark_mode() ? 'dark-mode' : '' }}">
    <!-- tsParticles container -->
    {{-- <div id="tsparticles"></div> --}}
    <div class="container-fluid">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6 col-12">
                    <div class="container w-75">
                        <img src="{{ url('/storage/website/auth/auth-' . ApplicationHelper::color() . '.svg') }}"
                            class="w-100">
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="text-center">
                        <a href="/"><img
                                src="{{ ApplicationHelper::company_photo() == '-' ? asset('/storage/website/alfaicon.svg') : asset('/storage/' . ApplicationHelper::company_photo()) }}"
                                class="user-image img-circle elevation-2 " width="80" height="80"
                                alt="{{ ApplicationHelper::company_name() }}">
                        </a>
                        <a href="/">
                            <h4 class="login-box-msg text-{{ ApplicationHelper::color() }}">
                                {{ ApplicationHelper::company_name() }}</h4>
                        </a>
                    </div>
                    <div class="container">
                        @yield('content')
                    </div>

                </div>
            </div>
        </div>
        <!-- /.card-body -->
        <div class="card-footer text-center">
            <strong>Copyright &copy; {{ date('Y') }} <a href="/"
                    class="text-{{ ApplicationHelper::color() }}">{{ ApplicationHelper::company_name() }}</a></strong>
        </div>
        <!-- /.card-footer -->
    </div>
    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.min.js"></script>
    <!-- AdminLTE App -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.1.0/js/adminlte.min.js"></script>
    <!-- Particles -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/tsparticles@1.22.1"></script>
    <script src="{{ asset('js/particles.js') }}"></script> --}}
    @stack('javascripts')
</body>

</html>
