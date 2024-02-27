@extends('layouts.app')
@section('content')
<div class="container container-tight my-5 px-lg-15 rounded">
    <form class="code" action="{{route('user.workercodeverifypost')}}" method="POST" autocomplete="off" novalidate="">
        <p class="my-4 text-center" style="font-size: 27px;">
            Welcome, {{$user->name}}. Please check your email and enter the verification code.
        </p>
        <div class="my-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="row g-3">
                            @csrf
                            <div class="col-3">
                                <input type="text" name="code1" class="form-control form-control-lg text-center py-3 code-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-code-input="" placeholder="1">
                            </div>
                            <div class="col-3">
                                <input type="text" name="code2" class="form-control form-control-lg text-center py-3 code-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-code-input="" placeholder="2">
                            </div>
                            <div class="col-3">
                                <input type="text" name="code3" class="form-control form-control-lg text-center py-3 code-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-code-input="" placeholder="3">
                            </div>
                            <div class="col-3">
                                <input type="text" name="code4" class="form-control form-control-lg text-center py-3 code-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" data-code-input="" placeholder="4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-footer mt-3">
                <input type="submit" class="btn btn-primary w-100" id="submitBtn" style="height: 50px; background-color: #6F1517;" value="Next" disabled>
            </div>
        </div>
        <div class="my-4 text-center">
            <p class="mb-4" style="font-size: 27px;">Didn't get the verification code?</p>
            <div class="text-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M7 7l5 5l-5 5"></path>
                    <path d="M13 7l5 5l-5 5"></path>
                </svg>
                <a href="#">Refresh your email</a>
            </div>
            <div class="text-secondary mt-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <path d="M7 7l5 5l-5 5"></path>
                    <path d="M13 7l5 5l-5 5"></path>
                </svg>
                <a href="#">Check your email spelling</a>
            </div>
        </div>
        <div class="text-center fw-bold mt-3">
            <a href="#">Back</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.code-input');
        const submitBtn = document.getElementById('submitBtn');

        inputs.forEach(function(input, index) {
            input.addEventListener('input', function() {
                if (this.value.length === 1) {
                    if (index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    } else {
                        submitBtn.removeAttribute('disabled');
                    }
                }
            });

            input.addEventListener('keydown', function(event) {
                if (event.key === 'Backspace' && index > 0 && this.value.length === 0) {
                    inputs[index - 1].focus();
                }
            });
        });
    });
</script>
@endsection
