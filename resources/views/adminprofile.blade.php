@extends('layouts.afterlogin')
@section('content')
    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">

            <div class="container-xl">
                <a href="{{ route('admin.home') }}" class="btn btn-secondary btn-pill m-2" style="background-color: #6F1517">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-chevron-left" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>Back
                </a>
                <div class="row g-2 align-items-center">
                    <div class="col">
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container-xl">
                <div class="card card_rounded">
                    <div class="row g-0">
                        <div class="col-3 d-none d-md-block border-end card_rounded">
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title">Basic info</div>
                                    <div class="mb-3 d-flex align-items-start">
                                        <div>
                                            @if ($user->user_image)
                                                <img src="{{ asset($user->user_image) }}" alt="User Image" style="border-radius: 10px">
                                            @else
                                                <img src="{{ env('APP_URL') }}/dist/img/demouser.jpg" alt="User Image">
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mb-3 d-flex align-items-start">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="icon icon-tabler icon-tabler-user me-2" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        </svg>
                                        <div>
                                            <div>Username:</div>
                                            <strong>{{ $user->name }}</strong>
                                        </div>
                                    </div>

                                    <div class="mb-3 d-flex align-items-start">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="icon icon-tabler icon-tabler-mail me-2" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                                            <path d="M3 7l9 6l9 -6" />
                                        </svg>
                                        <div>
                                            <div>Email:</div>
                                            <strong>{{ $user->email }}</strong>
                                        </div>
                                    </div>

                                    <div class="mb-3 d-flex align-items-start">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="icon icon-tabler icon-tabler-phone me-2" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                                        </svg>
                                        <div>
                                            <div>Phone:</div>
                                            <strong>{{ $user->phone }}</strong>
                                        </div>
                                    </div>

                                    <div class="mb-3 d-flex align-items-start">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="icon icon-tabler icon-tabler-circles me-2" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                            <path d="M6.5 17m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                            <path d="M17.5 17m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                        </svg>
                                        <div>
                                            <div>Role:</div>
                                            <strong>{{ $user->Designation }}</strong>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-start">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="icon icon-tabler icon-tabler-calendar-due me-2" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                            <path d="M16 3v4" />
                                            <path d="M8 3v4" />
                                            <path d="M4 11h16" />
                                            <path d="M12 16m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                        </svg>
                                        <div>
                                            <div>Joint Date:</div>
                                            <strong>{{ $user->created_at->format('d-m-Y') }}</strong>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                        <div class="col d-flex flex-column ">
                            <form method="POST" action="{{ route('admin.profile.post') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="row g-3 m-1">
                                        <div class="col-md">
                                            <div class="form-label">Username</div>
                                            <input type="text" class="form-control" name="name"
                                                value="{{ $user->name }}">
                                        </div>
                                        <div class="col-md">
                                            <div class="form-label">Email</div>
                                            <input type="text" class="form-control" name="email"
                                                value="{{ $user->email }}">
                                        </div>
                                        <div class="col-md">
                                            <div class="form-label">Phone</div>
                                            <input type="text" class="form-control" name="phone"
                                                value="{{ $user->phone }}">
                                        </div>
                                    </div>
                                    <div class="row g-3 m-1">
                                        <div class="col-md">
                                            <div class="form-label">Designation</div>
                                            <input type="text" class="form-control" name="Designation"
                                                value="{{ $user->Designation }}">
                                        </div>
                                        <div class="col-md">
                                            <div class="form-label">User Profile</div>
                                            <input type="file" class="form-control" name="user_image">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent mt-auto">
                                    <div class="btn-list justify-content-end">
                                        <a href="#" class="btn">Cancel</a>
                                        <button type="submit" class="btn" style="background-color: #6F1517; color:white;">Submit</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
