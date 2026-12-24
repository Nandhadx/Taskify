@extends('layouts.app')
@section('content')

    <body class=" d-flex flex-column">
        <script src="./dist/js/demo-theme.min.js?1674944402"></script>
        <div class="page page-center">
            <div class="container container-tight py-4">
                <div class="text-center mb-4">
                    <a href="." class="navbar-brand navbar-brand-autodark"><img
                            src="http://127.0.0.1:8000/dist/TEAMLITY FINAL LOGO-01.png" height="100" alt=""></a>
                </div>
                {{-- <form class="card card-md" action="./" method="get" autocomplete="off" novalidate>
                    <div class="card-body">
                        <h2 class="card-title text-center mb-4">Create new account</h2>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" placeholder="Enter name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input type="email" class="form-control" placeholder="Enter email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group input-group-flat">
                                <input type="password" class="form-control" placeholder="Password" autocomplete="off">
                                <span class="input-group-text">
                                    <a href="#" class="link-secondary" title="Show password"
                                        data-bs-toggle="tooltip"><!-- Download SVG icon from http://tabler-icons.io/i/eye -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 12m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                            <path
                                                d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                                        </svg>
                                    </a>
                                </span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-check">
                                <input type="checkbox" class="form-check-input" />
                                <span class="form-check-label">Agree the <a href="./terms-of-service.html"
                                        tabindex="-1">terms and policy</a>.</span>
                            </label>
                        </div>
                        <div class="form-footer">
                            <button type="submit" class="btn btn-primary w-100">Create new account</button>
                        </div>
                    </div>
                </form> --}}
                <form action="{{ route('signup') }}" method="POST" novalidate="">
                    <div class="mb-3">
                        <label class="form-label visually-hidden">Full Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                            placeholder="Full Name" autocomplete="on" style="border: 1px solid black; height: 45px;">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label visually-hidden">Company/Business Name</label>
                        <input type="text" class="form-control @error('company_name') is-invalid @enderror"
                            name="company_name" placeholder="Company/Business Name" autocomplete="on"
                            style="border: 1px solid black; height: 45px;">
                        @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label visually-hidden">Designation</label>
                        <input type="text" class="form-control @error('Designation') is-invalid @enderror"
                            name="Designation" placeholder="Designation (e.g., CEO/Project Manager/Lead)" autocomplete="on"
                            style="border: 1px solid black; height: 45px;">
                        @error('Designation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label visually-hidden">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                            placeholder="Your Email" autocomplete="on" style="border: 1px solid black; height: 45px;">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" checked
                            style="background-color: #6F1517;">
                        <label class="form-check-label" for="flexCheckChecked">
                            <div class="text">
                                <span>Next also means agree to our <a href="your_privacy_policy_url">Privacy Policy</a>
                                    &amp; <a href="your_terms_of_use_url">Terms of Use</a></span>
                            </div>
                        </label>
                    </div>

                    <div class="form-footer mb-3 text-center">
                        <input type="submit" value="Register" class="btn rounded rounded-pill btn-primary w-100"
                            style="height: 50px; background-color: #6F1517;">
                        @csrf
                    </div>
                </form>

                <div class="hr-text">or</div>
                <form action="{{ route('adminsignin') }}" method="post" novalidate="">
                    <div class="mb-3">
                        <input type="email" class="form-control  @error('email') is-invalid @enderror" name="email"
                            placeholder="your@email.com" autocomplete="on" style="border: 1px solid black; height: 45px;">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password"
                            placeholder="Password" autocomplete="current-password"
                            style="border: 1px solid black; height: 45px;">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-footer mb-3">
                        <input type="submit" value="Login" class="rounded rounded-pill btn btn-primary w-100"
                            style="height: 50px; background-color: #6F1517;">
                        @csrf
                    </div>
                </form>

                <div class="btn-list flex-nowrap">
                        <a href="{{ route('login.visitor') }}" class="btn btn-primary w-100 rounded rounded-pill"
                            style="background-color: #6F1517;">
                            Visitor/Guest Login
                        </a>
                        <span class="mx-1 my-2">&amp;</span>
                        <a href="{{ route('workerlogin.user') }}" class="btn btn-primary w-100 rounded rounded-pill"
                            style="background-color: #6F1517;">
                            Workers/People Login
                        </a>
                    </div>
            </div>
        </div>
        </div>
        <!-- Libs JS -->
        <!-- Tabler Core -->
        <script src="./dist/js/tabler.min.js?1674944402" defer></script>
        <script src="./dist/js/demo.min.js?1674944402" defer></script>
    </body>
@endsection
