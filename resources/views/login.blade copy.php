@extends('layouts.app')
@section('content')
    <div class="container container-tight my-5 px-lg-15">
        <h2 class="h3 text-center mb-3" style="">Create a free new account</h2>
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
                <input type="text" class="form-control @error('company_name') is-invalid @enderror" name="company_name"
                    placeholder="Company/Business Name" autocomplete="on" style="border: 1px solid black; height: 45px;">
                @error('company_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label visually-hidden">Designation</label>
                <input type="text" class="form-control @error('Designation') is-invalid @enderror" name="Designation"
                    placeholder="Designation (e.g., CEO/Project Manager/Lead)" autocomplete="on"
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
                        <span>Next also means agree to our <a href="your_privacy_policy_url">Privacy Policy</a> &amp; <a
                                href="your_terms_of_use_url">Terms of Use</a></span>
                    </div>
                </label>
            </div>

            <div class="form-footer mb-3 text-center">
                <input type="submit" value="Next" class="btn btn-primary w-100"
                    style="height: 50px; background-color: #6F1517;">
                @csrf
            </div>
        </form>

        <div class="hr-text">or</div>
    </div>


    <div class="container container-tight my-0 px-lg-15">
        <h2 class="h3 text-center mb-3" style="font-size: 27px;">
            Log in
        </h2>
        <form action="{{ route('adminsignin') }}" method="post" novalidate="">
            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                    placeholder="your@email.com" autocomplete="on" style="border: 1px solid black; height: 45px;">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-footer mb-3">
                <input type="submit" value="Next" class="btn btn-primary w-100"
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
                Workers/Team/People Login
            </a>
        </div>
    </div>
@endsection
