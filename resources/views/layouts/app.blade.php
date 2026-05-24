<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>@yield('title', 'Sitani')</title>

    {{-- Font Awesome --}}
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}"
        rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900"
        rel="stylesheet">

    {{-- SB Admin CSS --}}
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}"
        rel="stylesheet">

    <style>
        html,
        body {
            height: 100%;
        }

        #wrapper {
            min-height: 100vh;
        }

        #content-wrapper {
            width: 100%;
            overflow-x: hidden;
            background-color: #f8f9fc;
        }

        #content {
            flex: 1 0 auto;
        }

        .sidebar {
            z-index: 1;
        }

        .topbar {
            z-index: 2;
        }
    </style>

</head>

<body id="page-top">

    {{-- Page Wrapper --}}
    <div id="wrapper">

        {{-- Sidebar --}}
        @include('layouts.sidebar')

        {{-- Content Wrapper --}}
        <div id="content-wrapper"
            class="d-flex flex-column">

            {{-- Main Content --}}
            <div id="content">

                {{-- Topbar --}}
                @include('layouts.topbar')

                {{-- Page Content --}}
                <div class="container-fluid">

                    @yield('content')

                </div>

            </div>

            {{-- Footer --}}
            @include('layouts.footer')

        </div>

    </div>

    {{-- Scroll To Top --}}
    <a class="scroll-to-top rounded"
        href="#page-top">

        <i class="fas fa-angle-up"></i>

    </a>

    {{-- JQuery --}}
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>

    {{-- Bootstrap --}}
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    {{-- JQuery Easing --}}
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    {{-- SB Admin --}}
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

    {{-- FIX Overlay Gelap --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.body.classList.remove('modal-open');

            document.body.style.overflow = 'auto';

            const backdrops = document.querySelectorAll('.modal-backdrop');

            backdrops.forEach(function(backdrop) {
                backdrop.remove();
            });

        });
    </script>

</body>

</html>