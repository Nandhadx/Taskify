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
</head>
<body>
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
