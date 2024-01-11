<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="{{ env('APP.ENV') }}/dist/css/tabler.min.css?1692870487" rel="stylesheet" />
    <link href="{{ env('APP.ENV') }}/dist/css/tabler-flags.min.css?1692870487" rel="stylesheet" />
    <link href="{{ env('APP.ENV') }}/dist/css/tabler-payments.min.css?1692870487" rel="stylesheet" />
    <link href="{{ env('APP.ENV') }}/dist/css/tabler-vendors.min.css?1692870487" rel="stylesheet" />
    <link href="{{ env('APP.ENV') }}/dist/css/demo.min.css?1692870487" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <style>
        @import url('https://rsms.me/inter/inter.css');

        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }

        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }

        .height-tabs {
            min-height: 100vh;
        }

        .hello {
            position: absolute;
            height: 100px;
            left: 100px;
            width: auto;
            max-height: 250px;
        }
    </style>
</head>

<body>
    <header class="navbar navbar-expand-md d-print-none">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="http://127.0.0.1:8000/dist/TEAMLITY FINAL LOGO-01.png" class="hello" alt="" height="50">
            </a>
            <div class="text-center mx-right">
                Don't have an account yet? <a href="./sign-up.html" tabindex="-1" class="">Sign up</a>
            </div>
        </div>
    </header>
    <script src="./dist/js/demo-theme.min.js?1692870487"></script>
    <div class="page">
        @yield('content')
    </div>
    <script src="{{ env('APP.ENV') }}/dist/libs/apexcharts/dist/apexcharts.min.js?1692870487" defer></script>
    <script src="{{ env('APP.ENV') }}/dist/libs/jsvectormap/dist/js/jsvectormap.min.js?1692870487" defer></script>
    <script src="{{ env('APP.ENV') }}/dist/libs/jsvectormap/dist/maps/world.js?1692870487" defer></script>
    <script src="{{ env('APP.ENV') }}/dist/libs/jsvectormap/dist/maps/world-merc.js?1692870487" defer></script>
    <script src="{{ env('APP.ENV') }}/dist/js/tabler.min.js?1692870487" defer></script>
    <script src="{{ env('APP.ENV') }}/dist/js/demo.min.js?1692870487" defer></script>
</body>

</html>