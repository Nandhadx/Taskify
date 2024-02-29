@php
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->register_code != null) {
            echo '
                    <div id="preloader" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); z-index: 9999;">
                        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                            <svg width="50px" height="50px" viewBox="0 0 50 50" xmlns="http://www.w3.org/2000/svg" stroke="#000">
                                <circle cx="25" cy="25" r="20" fill="none" stroke-width="5" stroke-linecap="round" stroke-dashoffset="0" stroke-dasharray="100, 200">
                                    <animate attributeName="stroke-dashoffset" repeatCount="indefinite" dur="1s" keyTimes="0;1" values="0;256.58892822265625"></animate>
                                </circle>
                            </svg>
                        </div>
                    </div>
                ';
            if ($user->type === 'admin') {
                echo '<script>
                    window.location.href = "' . route('admin.codeverify') . '";
                </script>';
                exit();
            } elseif ($user->type === 'user') {
                echo '<script>
                    window.location.href = "' . route('user.workercodeverify') . '";
                </script>';
                exit();
            } else {
                echo '<script>
                    window.location.href = "' . route('manager.managercodeverify') . '";
                </script>';
                exit();
            }
        }
    }
@endphp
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
</head>

<body>
    <div class="page">
        <header class="navbar navbar-expand-md d-print-none" style="background-color:  !important;">
            <div class="container-xl">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
                    aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
                </button>
                <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                    <a class="navbar-brand" href="#">
                        <img src="<?php echo env('APP_URL'); ?>/dist/TEAMLITY FINAL LOGO-01.png" class="hello"
                            height="100"alt="Logo" style="margin-top: -25px;margin-bottom: -25px;">
                    </a>
                </h1>
                <div class="navbar-nav flex-row order-md-last">
                    <div class="nav-item d-none d-md-flex me-3">
                        <div class="btn-list">
                            <a href="#" class="btn btn-rss btn-pill w-100">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="icon icon-tabler icon-tabler-brand-supabase" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M4 14h8v7l8 -11h-8v-7z" />
                                </svg>
                                Prizing
                            </a>
                        </div>
                    </div>
                    {{-- <div class="d-none d-md-flex">
                        <div class="nav-item dropdown d-none d-md-flex me-3">
                            <a href="#" class="nav-link px-0 " data-bs-toggle="dropdown" tabindex="-1"
                                aria-label="Show notifications">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" />
                                    <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
                                </svg>
                                <span class="badge bg-red"></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Notification</h3>
                                    </div>
                                    <div class="list-group list-group-flush list-group-hoverable">
                                        <div class="list-group-item">
                                            <div class="row align-items-center">
                                                <div class="col-auto"><span
                                                        class="status-dot status-dot-animated bg-red d-block"></span>
                                                </div>
                                                <div class="col text-truncate">
                                                    <a href="#" class="text-body d-block">Example 1</a>
                                                    <div class="d-block text-secondary text-truncate mt-n1">
                                                        Change deprecated html tags to text decoration classes (#29604)
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="list-group-item-actions">
                                                        <!-- Download SVG icon from http://tabler-icons.io/i/star -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path
                                                                d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                            aria-label="Open user menu">
                            <span class="avatar avatar-sm" style="background-image: url({{ isset($user->user_image) ? asset($user->user_image) : env('APP_URL') . '/dist/img/demouser.jpg' }})"></span>
                            <div class="d-none d-xl-block ps-2">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="mt-1 small text-secondary">{{ Auth::user()->Designation }}</div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow"
                            style="background-color: #ffffff;">
                            <a href="{{ route('admin.profile') }}"
                                class="dropdown-item{{ Request::route()->getName() == 'admin.profile' ? ' active' : '' }}">Profile</a>
                            <a href="{{route('admin.saveprojects')}}"
                                class="dropdown-item{{ Request::route()->getName() == 'admin.saveprojects' ? ' active' : '' }}">Save Projects</a>
                            <a href="{{route('admin.meeting')}}"
                                class="dropdown-item{{ Request::route()->getName() == 'admin.meeting' ? ' active' : '' }}">Today Meetings</a>
                                <a href="{{route('admin.visitor')}}"
                                class="dropdown-item{{ Request::route()->getName() == 'admin.visitor' ? ' active' : '' }}">Add Visitor And Guest</a>
                            <div class="dropdown-divider"></div>
                            <a href="{{ route('logoutall') }}"
                                class="dropdown-item{{ Request::route()->getName() == 'logoutall' ? ' active' : '' }}">Logoutall
                                Devices</a>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('Logout') }}</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf</form>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        @yield('content')
    </div>
    <script src="{{ env('APP.ENV') }}/dist/libs/apexcharts/dist/apexcharts.min.js?1692870487" defer></script>
    <script src="{{ env('APP.ENV') }}/dist/libs/jsvectormap/dist/js/jsvectormap.min.js?1692870487" defer></script>
    <script src="{{ env('APP.ENV') }}/dist/libs/jsvectormap/dist/maps/world.js?1692870487" defer></script>
    <script src="{{ env('APP.ENV') }}/dist/libs/jsvectormap/dist/maps/world-merc.js?1692870487" defer></script>
    <script src="{{ env('APP.ENV') }}/dist/js/tabler.min.js?1692870487" defer></script>
    <script src="{{ env('APP.ENV') }}/dist/js/demo.min.js?1692870487" defer></script>
</body>
<script>
    // $(document).ready(function() {
    //     setInterval(checkTokenCount, 5000);
    // });

    // function checkTokenCount() {
    //     $.ajax({
    //         type: "GET",
    //         url: "/get-token-count",
    //         dataType: "json",
    //         success: function(response) {
    //             if (response.count > 1) {
    //                 console.log("Token count is greater than 1.");
    //             } else {
    //                 console.log("Token count is 0. Logging out.");
    //                 $.ajaxSetup({
    //                     headers: {
    //                         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //                     }
    //                 });
    //                 $.ajax({
    //                     type: "POST",
    //                     url: "{{ route('logout') }}",
    //                     success: function() {
    //                         window.location.href = "{{ route('login.admin') }}";
    //                     },
    //                     error: function(error) {
    //                         console.error("Logout failed", error);
    //                     }
    //                 });
    //             }
    //         },
    //         error: function(error) {
    //             console.error("Error fetching token count", error);
    //         }
    //     });
    // }
</script>

</html>
