@extends('layouts.afterlogin')
@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <ul class="pagination ">
                    <li class="page-item page-prev">
                        <a href="{{ route('admin.home') }}" class="btn btn-secondary btn-pill w-40"
                            style="background-color: #6F1517">
                            Back
                        </a>
                    </li>
                    <li class="page-item page-next">
                        <a class="page-link" href="#">
                            <div class="page-item-subtitle" id="date"></div>
                            <div class="page-item-title" id="time"></div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        @php
            $premiumPackage = premiumpackage();
        @endphp

        @if ($premiumPackage)
            {{-- Access premium package details --}}
            <p>Plan Name: {{ $premiumPackage->plan_name }}</p>
            <p>Price: ${{ $premiumPackage->price }}</p>
            {{-- and so on... --}}
        @else
            {{-- User is not a premium user --}}
            <p>No premium package found.</p>
        @endif

        <div class="page-body">
            <div class="container-xl">
                <div class="row row-cards">
                    @foreach ($Plans as $Plan)
                        <div class="col-sm-6 col-lg-4">
                            <div class="card card-md">
                                <div class="ribbon ribbon-top ribbon-bookmark bg-green">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-filled" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path
                                            d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="card-body text-center">
                                    <div class="text-uppercase text-secondary font-weight-medium">{{ $Plan->plan_name }}
                                    </div>
                                    <div class="display-5 fw-bold my-3">${{ $Plan->price }}</div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <td>Projects</td>
                                                    <td><strong>{{ $Plan->project_count }}</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Teams</td>
                                                    <td><strong>{{ $Plan->team_count }}</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Users</td>
                                                    <td><strong>{{ $Plan->users_count }}</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Folders</td>
                                                    <td><strong>{{ $Plan->folder_count }}</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>People</td>
                                                    <td><strong>{{ $Plan->people_count }}</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Visitors</td>
                                                    <td><strong>{{ $Plan->visitor_count }}</strong></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <ul class="list-unstyled lh-lg p-5">
                                        <li class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1 text-success"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 12l5 5l10 -10"></path>
                                            </svg>
                                            Project & Team Group Chat (Real time)
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1 text-success"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 12l5 5l10 -10"></path>
                                            </svg>
                                            Project File Transfer
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1 text-success"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 12l5 5l10 -10"></path>
                                            </svg>
                                            Private Message
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1 text-success"
                                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 12l5 5l10 -10"></path>
                                            </svg>
                                            Visitor as a client
                                        </li>
                                    </ul>
                                    <div class="text-center mt-4">
                                        @if (!empty($PremiumUser) && $PremiumUser->buyed_plan_id == $Plan->id)
                                            <a href="#" class="btn btn-primary w-100">Selected Plan</a>
                                        @else
                                            <a href="#" class="btn btn-green w-100">Choose plan</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
@endsection
