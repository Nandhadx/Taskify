@extends('layouts.app')
@section('content')
<div class="container container-tight my-8 px-lg-15">
    <h2 class="h3 text-center mb-3" style="font-size: 27px;">
        Workers Login
    </h2>
    <form action="{{route('workersignin')}}" method="post" novalidate="">
        <div class="mb-3">
            <label class="form-label"></label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="your@email.com" autocomplete="on" style="border: 1px solid black; height: 45px;">
            @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-footer mb-3">
            <input type="submit" value="Next" class="btn btn-primary w-100" style="height: 50px; background-color: #6F1517;">
            @csrf
        </div>
    </form>
@endsection
