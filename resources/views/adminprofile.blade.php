@extends('layouts.afterlogin')
@section('content')
    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">
                            My Profile
                        </h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="row g-0">
                        <div class="col-3 d-none d-md-block border-end">
                            <div class="card-body">
                                <h4 class="subheader">My profile {{ $user }}</h4>
                                <div class="list-group list-group-transparent">
                                    <a href="./settings.html"
                                        class="list-group-item list-group-item-action d-flex align-items-center active">My
                                        Account</a>
                                </div>
                            </div>
                        </div>
                        <div class="col d-flex flex-column">
                            <div class="card-body">
                                <div class="row g-3 m-1">
                                    <div class="col-md">
                                        <div class="form-label">Username</div>
                                        <input type="text" class="form-control" value="{{ $user->name }}">
                                    </div>
                                    <div class="col-md">
                                        <div class="form-label">Email</div>
                                        <input type="text" class="form-control" value="{{ $user->email }}">
                                    </div>
                                    <div class="col-md">
                                        <div class="form-label">Phone</div>
                                        <input type="text" class="form-control" value="{{ $user->phone }}">
                                    </div>
                                </div>
                                <div class="row g-3 m-1">
                                    <div class="col-md">
                                        <div class="form-label">Designation</div>
                                        <input type="text" class="form-control" value="{{ $user->Designation }}">
                                    </div>
                                    <div class="col-md">
                                        <div class="form-label">Premium Status</div>
                                        <input type="text"
                                            class="form-control {{ $user->is_premium ? 'bg-success text-white' : 'bg-danger text-white' }}"
                                            value="{{ $user->is_premium }}" disabled>
                                    </div>

                                    <div class="col-md">
                                        <div class="form-label">Type</div>
                                        <input type="text"
                                            class="form-control text-white subheader @if ($user->type == 'user') bg-danger @elseif($user->type == 'admin') bg-success @else bg-info @endif" value="{{ $user->type }}" disabled>
                                    </div>

                                </div>
                                <div class="card-footer bg-transparent mt-auto">
                                    <div class="btn-list justify-content-end">
                                        <a href="#" class="btn">
                                            Cancel
                                        </a>
                                        <a href="#" class="btn btn-primary">
                                            Submit
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
