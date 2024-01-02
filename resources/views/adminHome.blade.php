@extends('layouts.afterlogin')
@section('content')
    <style>
        #projectChart {
            max-width: 1000px;
            height: 500px;
        }

        @media only screen and (max-width: 600px) {
            #projectChart {
                width: 100%;
                height: 300px;
            }
        }

        .scrollhidden::-webkit-scrollbar {
            display: none;
        }

        .scrollhidden {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <!-- Page pre-title -->
                        <div class="page-pretitle">
                            Overview
                        </div>
                        <h2 class="page-title">
                            Horizontal layout
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <span class="d-none d-sm-inline">
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" placeholder="Search for…">
                                    <button class="btn" type="button">Go!</button>
                                </div>
                            </span>
                            <span class="d-none d-sm-inline">
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" placeholder="Search for…">
                                    <button class="btn" type="button">Go!</button>
                                </div>
                            </span>
                            <span class="d-none d-sm-inline">
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" placeholder="Search for…">
                                    <button class="btn" type="button">Go!</button>
                                </div>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container">
                <div class="row">
                    <div class="col-sm-3" style="background-color: white;">
                        <div class="card">
                            <div class="card-header">
                                <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a href="#tabs-home-7" class="nav-link" data-bs-toggle="tab" aria-selected="false"
                                            role="tab" tabindex="-1">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-folders" width="24" height="24"
                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M9 4h3l2 2h5a2 2 0 0 1 2 2v7a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-9a2 2 0 0 1 2 -2" />
                                                <path d="M17 17v2a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-9a2 2 0 0 1 2 -2h2" />
                                            </svg>
                                            Folder</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a href="#tabs-profile-7" class="nav-link" data-bs-toggle="tab"
                                            aria-selected="false" role="tab" tabindex="-1">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-brand-teams" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M3 7h10v10h-10z" />
                                                <path d="M6 10h4" />
                                                <path d="M8 10v4" />
                                                <path d="M8.104 17c.47 2.274 2.483 4 4.896 4a5 5 0 0 0 5 -5v-7h-5" />
                                                <path d="M18 18a4 4 0 0 0 4 -4v-5h-4" />
                                                <path d="M13.003 8.83a3 3 0 1 0 -1.833 -1.833" />
                                                <path d="M15.83 8.36a2.5 2.5 0 1 0 .594 -4.117" />
                                            </svg>
                                            Team</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body scrollhidden"
                                style="min-height: 300px;overflow: hidden;overflow-y: scroll;height: 700px;">
                                <div class="tab-content">
                                    {{-- Folder --}}
                                    <div class="tab-pane" id="tabs-home-7" role="tabpanel">
                                        <a href="#" class="btn btn-success mb-2 w-100" data-bs-toggle="modal"
                                            data-bs-target="#modal-simple">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-folder-plus" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M12 19h-7a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2h4l3 3h7a2 2 0 0 1 2 2v3.5" />
                                                <path d="M16 19h6" />
                                                <path d="M19 16v6" />
                                            </svg> New Folder
                                        </a>
                                        @foreach ($folders as $folder)
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">{{ $folder->name }}</h3>
                                                    <div class="card-actions btn-actions">
                                                        <a href="#" class="btn-action addproject"
                                                            data-folder-id="{{ $folder->id }}"
                                                            data-folder-name="{{ $folder->name }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="icon icon-tabler icon-tabler-file-stack"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                                <path d="M5 12v-7a2 2 0 0 1 2 -2h7l5 5v4" />
                                                                <path d="M5 21h14" />
                                                                <path d="M5 18h14" />
                                                                <path d="M5 15h14" />
                                                            </svg>
                                                        </a>
                                                        <a href="#"
                                                            class="btn-action btn-action2"><!-- Download SVG icon from http://tabler-icons.io/i/chevron-up -->
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                                </path>
                                                                <path d="M6 15l6 -6l6 6"></path>
                                                            </svg>
                                                        </a>
                                                        <a href="#" class="btn-action class="btn dropdown-toggle
                                                            align-text-top" data-bs-boundary="viewport"
                                                            data-bs-toggle="dropdown""><!-- Download SVG icon from http://tabler-icons.io/i/dots-vertical -->
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                                </path>
                                                                <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path>
                                                                <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path>
                                                                <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path>
                                                            </svg>
                                                        </a>
                                                        <span class="dropdown">
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="#">
                                                                    Action
                                                                </a>
                                                                <a class="dropdown-item" href="#">
                                                                    Another action
                                                                </a>
                                                            </div>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div style="display: none;" class="silder-body card-body p-0">
                                                    <div class="list-group list-group-flush list-group-hoverable">
                                                        @php
                                                            $projects = \App\Models\Project::getProjectsByFolderAndUser($folder->id, Auth::user()->id);
                                                        @endphp
                                                        @foreach ($projects as $project)
                                                            <div class="list-group-item">
                                                                <div class="row align-items-center">
                                                                    <div class="col-auto"><span
                                                                            class="badge bg-red"></span>
                                                                    </div>
                                                                    <div class="col-auto">
                                                                        <a href="#">
                                                                            <span class="avatar"
                                                                                style="background-image: url(./static/avatars/000m.jpg)"></span>
                                                                        </a>
                                                                    </div>
                                                                    <div class="col text-truncate">
                                                                        <a href="#"
                                                                            class="text-reset d-block">{{ $project->name }}</a>
                                                                        <div
                                                                            class="d-block text-secondary text-truncate mt-n1">
                                                                            Change deprecated html tags to text decoration
                                                                            classes
                                                                            (#29604)
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-auto">
                                                                        <a href="#"
                                                                            class="list-group-item-actions"><!-- Download SVG icon from http://tabler-icons.io/i/star -->
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                class="icon" width="24"
                                                                                height="24" viewBox="0 0 24 24"
                                                                                stroke-width="2" stroke="currentColor"
                                                                                fill="none" stroke-linecap="round"
                                                                                stroke-linejoin="round">
                                                                                <path stroke="none" d="M0 0h24v24H0z"
                                                                                    fill="none"></path>
                                                                                <path
                                                                                    d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0">
                                                                                </path>
                                                                                <path
                                                                                    d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0">
                                                                                </path>
                                                                                <path
                                                                                    d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0">
                                                                                </path>
                                                                            </svg>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    {{-- Team --}}
                                    <div class="tab-pane" id="tabs-profile-7" role="tabpanel">
                                        <a href="#" class="btn btn btn-success mb-2 w-100" data-bs-toggle="modal"
                                            data-bs-target="#modal-team-simple">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-user-plus" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                                <path d="M16 19h6" />
                                                <path d="M19 16v6" />
                                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4" />
                                            </svg> Add Team
                                        </a>
                                        @foreach ($teams as $team)
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">{{ $team->name }}</h3>
                                                    <div class="card-actions btn-actions">
                                                        <a href="#"
                                                            class="btn-action "><!-- Download SVG icon from http://tabler-icons.io/i/refresh -->
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="icon icon-tabler icon-tabler-file-stack"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                                <path d="M5 12v-7a2 2 0 0 1 2 -2h7l5 5v4" />
                                                                <path d="M5 21h14" />
                                                                <path d="M5 18h14" />
                                                                <path d="M5 15h14" />
                                                            </svg>
                                                        </a>
                                                        <a href="#"
                                                            class="btn-action btn-action2"><!-- Download SVG icon from http://tabler-icons.io/i/chevron-up -->
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                                </path>
                                                                <path d="M6 15l6 -6l6 6"></path>
                                                            </svg>
                                                        </a>
                                                        <a href="#" class="btn-action class="btn dropdown-toggle
                                                            align-text-top" data-bs-boundary="viewport"
                                                            data-bs-toggle="dropdown""><!-- Download SVG icon from http://tabler-icons.io/i/dots-vertical -->
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                                </path>
                                                                <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path>
                                                                <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path>
                                                                <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path>
                                                            </svg>
                                                        </a>
                                                        <span class="dropdown">
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="#">
                                                                    Action
                                                                </a>
                                                                <a class="dropdown-item" href="#">
                                                                    Another action
                                                                </a>
                                                            </div>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div style="display: none;" class="silder-body card-body p-0">
                                                    <div class="list-group list-group-flush list-group-hoverable">
                                                        @php
                                                            $teamusers = \App\Models\TeamUser::getteam($team->id, Auth::user()->id);
                                                        @endphp
                                                        @foreach ($teamusers as $userteam)
                                                            <div class="list-group-item">
                                                                <div class="row align-items-center">
                                                                    <div class="col-auto"><span
                                                                            class="badge bg-red"></span>
                                                                    </div>
                                                                    <div class="col-auto">
                                                                        <a href="#">
                                                                            <span class="avatar"
                                                                                style="background-image: url(./static/avatars/000m.jpg)"></span>
                                                                        </a>
                                                                    </div>
                                                                    <div class="col text-truncate">
                                                                        @php
                                                                            $userName = \App\Models\User::getUserNameById($userteam->user_id);
                                                                        @endphp
                                                                        @if ($userName)
                                                                            <a href="#"
                                                                                class="text-reset d-block">{{ $userName }}</a>
                                                                        @else
                                                                            <p>User not found</p>
                                                                        @endif
                                                                        <div
                                                                            class="d-block text-secondary text-truncate mt-n1">
                                                                            Change deprecated html tags to text decoration
                                                                            classes
                                                                            (#29604)
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-auto">
                                                                        <a href="#"
                                                                            class="list-group-item-actions"><!-- Download SVG icon from http://tabler-icons.io/i/star -->
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                class="icon" width="24"
                                                                                height="24" viewBox="0 0 24 24"
                                                                                stroke-width="2" stroke="currentColor"
                                                                                fill="none" stroke-linecap="round"
                                                                                stroke-linejoin="round">
                                                                                <path stroke="none" d="M0 0h24v24H0z"
                                                                                    fill="none"></path>
                                                                                <path
                                                                                    d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0">
                                                                                </path>
                                                                                <path
                                                                                    d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0">
                                                                                </path>
                                                                                <path
                                                                                    d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0">
                                                                                </path>
                                                                            </svg>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <canvas id="projectChart"></canvas>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Invoices</h3>
                                    </div>
                                    <div class="card-body border-bottom py-3">
                                        <div class="d-flex">
                                            <div class="text-secondary">
                                                Show
                                                <div class="mx-2 d-inline-block">
                                                    <input type="text" class="form-control form-control-sm"
                                                        value="8" size="3" aria-label="Invoices count">
                                                </div>
                                                entries
                                            </div>
                                            <div class="ms-auto text-secondary">
                                                Search:
                                                <div class="ms-2 d-inline-block">
                                                    <input type="text" class="form-control form-control-sm"
                                                        aria-label="Search invoice">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table card-table table-vcenter text-nowrap datatable">
                                            <thead>
                                                <tr>
                                                    <th class="w-1"><input class="form-check-input m-0 align-middle"
                                                            type="checkbox" aria-label="Select all invoices"></th>
                                                    <th class="w-1">No.
                                                        <!-- Download SVG icon from http://tabler-icons.io/i/chevron-up -->
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="icon icon-sm icon-thick" width="24" height="24"
                                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                            fill="none" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                            <path d="M6 15l6 -6l6 6"></path>
                                                        </svg>
                                                    </th>
                                                    <th>Invoice Subject</th>
                                                    <th>Client</th>
                                                    <th>VAT No.</th>
                                                    <th>Created</th>
                                                    <th>Status</th>
                                                    <th>Price</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><input class="form-check-input m-0 align-middle" type="checkbox"
                                                            aria-label="Select invoice"></td>
                                                    <td><span class="text-secondary">001401</span></td>
                                                    <td><a href="invoice.html" class="text-reset" tabindex="-1">Design
                                                            Works</a></td>
                                                    <td>
                                                        <span class="flag flag-xs flag-country-us me-2"></span>
                                                        Carlson Limited
                                                    </td>
                                                    <td>
<<<<<<< Updated upstream
                                                        87956621
                                                    </td>
                                                    <td>
                                                        15 Dec 2017
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success me-1"></span> Paid
                                                    </td>
                                                    <td>$887</td>
                                                    <td class="text-end">
                                                        <span class="dropdown">
                                                            <button class="btn dropdown-toggle align-text-top"
                                                                data-bs-boundary="viewport" data-bs-toggle="dropdown"
                                                                aria-expanded="false">Actions</button>
                                                            <div class="dropdown-menu dropdown-menu-end" style="">
                                                                <a class="dropdown-item" href="#">
                                                                    Action
                                                                </a>
                                                                <a class="dropdown-item" href="#">
                                                                    Another action
                                                                </a>
                                                            </div>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><input class="form-check-input m-0 align-middle" type="checkbox"
                                                            aria-label="Select invoice"></td>
                                                    <td><span class="text-secondary">001402</span></td>
                                                    <td><a href="invoice.html" class="text-reset" tabindex="-1">UX
                                                            Wireframes</a></td>
                                                    <td>
                                                        <span class="flag flag-xs flag-country-gb me-2"></span>
                                                        Adobe
                                                    </td>
                                                    <td>
                                                        87956421
                                                    </td>
                                                    <td>
                                                        12 Apr 2017
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning me-1"></span> Pending
                                                    </td>
                                                    <td>$1200</td>
                                                    <td class="text-end">
                                                        <span class="dropdown">
                                                            <button class="btn dropdown-toggle align-text-top"
                                                                data-bs-boundary="viewport"
                                                                data-bs-toggle="dropdown">Actions</button>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="#">
                                                                    Action
                                                                </a>
                                                                <a class="dropdown-item" href="#">
                                                                    Another action
                                                                </a>
                                                            </div>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><input class="form-check-input m-0 align-middle" type="checkbox"
                                                            aria-label="Select invoice"></td>
                                                    <td><span class="text-secondary">001403</span></td>
                                                    <td><a href="invoice.html" class="text-reset" tabindex="-1">New
                                                            Dashboard</a></td>
                                                    <td>
                                                        <span class="flag flag-xs flag-country-de me-2"></span>
                                                        Bluewolf
                                                    </td>
                                                    <td>
                                                        87952621
                                                    </td>
                                                    <td>
                                                        23 Oct 2017
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning me-1"></span> Pending
                                                    </td>
                                                    <td>$534</td>
                                                    <td class="text-end">
                                                        <span class="dropdown">
                                                            <button class="btn dropdown-toggle align-text-top"
                                                                data-bs-boundary="viewport"
                                                                data-bs-toggle="dropdown">Actions</button>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="#">
                                                                    Action
                                                                </a>
                                                                <a class="dropdown-item" href="#">
                                                                    Another action
                                                                </a>
                                                            </div>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><input class="form-check-input m-0 align-middle" type="checkbox"
                                                            aria-label="Select invoice"></td>
                                                    <td><span class="text-secondary">001404</span></td>
                                                    <td><a href="invoice.html" class="text-reset" tabindex="-1">Landing
                                                            Page</a></td>
                                                    <td>
                                                        <span class="flag flag-xs flag-country-br me-2"></span>
                                                        Salesforce
                                                    </td>
                                                    <td>
                                                        87953421
                                                    </td>
                                                    <td>
                                                        2 Sep 2017
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary me-1"></span> Due in 2 Weeks
                                                    </td>
                                                    <td>$1500</td>
                                                    <td class="text-end">
                                                        <span class="dropdown">
                                                            <button class="btn dropdown-toggle align-text-top"
                                                                data-bs-boundary="viewport"
                                                                data-bs-toggle="dropdown">Actions</button>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="#">
                                                                    Action
                                                                </a>
                                                                <a class="dropdown-item" href="#">
                                                                    Another action
                                                                </a>
                                                            </div>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><input class="form-check-input m-0 align-middle" type="checkbox"
                                                            aria-label="Select invoice"></td>
                                                    <td><span class="text-secondary">001405</span></td>
                                                    <td><a href="invoice.html" class="text-reset"
                                                            tabindex="-1">Marketing Templates</a></td>
                                                    <td>
                                                        <span class="flag flag-xs flag-country-pl me-2"></span>
                                                        Printic
                                                    </td>
                                                    <td>
                                                        87956621
                                                    </td>
                                                    <td>
                                                        29 Jan 2018
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger me-1"></span> Paid Today
                                                    </td>
                                                    <td>$648</td>
                                                    <td class="text-end">
                                                        <span class="dropdown">
                                                            <button class="btn dropdown-toggle align-text-top"
                                                                data-bs-boundary="viewport"
                                                                data-bs-toggle="dropdown">Actions</button>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="#">
                                                                    Action
                                                                </a>
                                                                <a class="dropdown-item" href="#">
                                                                    Another action
                                                                </a>
                                                            </div>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><input class="form-check-input m-0 align-middle" type="checkbox"
                                                            aria-label="Select invoice"></td>
                                                    <td><span class="text-secondary">001406</span></td>
                                                    <td><a href="invoice.html" class="text-reset" tabindex="-1">Sales
                                                            Presentation</a></td>
                                                    <td>
                                                        <span class="flag flag-xs flag-country-br me-2"></span>
                                                        Tabdaq
                                                    </td>
                                                    <td>
                                                        87956621
                                                    </td>
                                                    <td>
                                                        4 Feb 2018
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary me-1"></span> Due in 3 Weeks
                                                    </td>
                                                    <td>$300</td>
                                                    <td class="text-end">
                                                        <span class="dropdown">
                                                            <button class="btn dropdown-toggle align-text-top"
                                                                data-bs-boundary="viewport"
                                                                data-bs-toggle="dropdown">Actions</button>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="#">
                                                                    Action
                                                                </a>
                                                                <a class="dropdown-item" href="#">
                                                                    Another action
                                                                </a>
                                                            </div>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><input class="form-check-input m-0 align-middle" type="checkbox"
                                                            aria-label="Select invoice"></td>
                                                    <td><span class="text-secondary">001407</span></td>
                                                    <td><a href="invoice.html" class="text-reset" tabindex="-1">Logo
                                                            &amp; Print</a></td>
                                                    <td>
                                                        <span class="flag flag-xs flag-country-us me-2"></span>
                                                        Apple
                                                    </td>
                                                    <td>
                                                        87956621
                                                    </td>
                                                    <td>
                                                        22 Mar 2018
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success me-1"></span> Paid Today
                                                    </td>
                                                    <td>$2500</td>
                                                    <td class="text-end">
                                                        <span class="dropdown">
                                                            <button class="btn dropdown-toggle align-text-top"
                                                                data-bs-boundary="viewport"
                                                                data-bs-toggle="dropdown">Actions</button>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="#">
                                                                    Action
                                                                </a>
                                                                <a class="dropdown-item" href="#">
                                                                    Another action
                                                                </a>
                                                            </div>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><input class="form-check-input m-0 align-middle" type="checkbox"
                                                            aria-label="Select invoice"></td>
                                                    <td><span class="text-secondary">001408</span></td>
                                                    <td><a href="invoice.html" class="text-reset"
                                                            tabindex="-1">Icons</a></td>
                                                    <td>
                                                        <span class="flag flag-xs flag-country-pl me-2"></span>
                                                        Tookapic
                                                    </td>
                                                    <td>
                                                        87956621
                                                    </td>
                                                    <td>
                                                        13 May 2018
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success me-1"></span> Paid Today
                                                    </td>
                                                    <td>$940</td>
                                                    <td class="text-end">
                                                        <span class="dropdown">
                                                            <button class="btn dropdown-toggle align-text-top"
                                                                data-bs-boundary="viewport"
                                                                data-bs-toggle="dropdown">Actions</button>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="#">
                                                                    Action
                                                                </a>
                                                                <a class="dropdown-item" href="#">
                                                                    Another action
                                                                </a>
                                                            </div>
                                                        </span>
=======
                                                        <button class="btn link-success" onclick="toggleView()">See
                                                            More</button>
>>>>>>> Stashed changes
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="card-footer d-flex align-items-center">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="targetDiv"></div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        var data = {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                    label: 'Completed Projects',
                    data: [5, 8, 12, 10, 15, 20, 18, 22, 25, 30, 28, 35],
                    backgroundColor: 'rgba(75, 192, 192, 0.6)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                },
                {
                    label: 'On Hold Projects',
                    data: [2, 3, 5, 4, 6, 8, 7, 9, 10, 12, 11, 14],
                    backgroundColor: 'rgba(255, 99, 132, 0.6)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Ongoing Projects',
                    data: [8, 10, 15, 12, 18, 20, 17, 22, 24, 28, 26, 30],
                    backgroundColor: 'rgba(255, 206, 86, 0.6)',
                    borderColor: 'rgba(255, 206, 86, 1)',
                    borderWidth: 1
                }
            ]
        };
        var options = {
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            responsive: true,
            maintainAspectRatio: false
        };
        var ctx = document.getElementById('projectChart').getContext('2d');
        var myBarChart = new Chart(ctx, {
            type: 'bar',
            data: data,
            options: options
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".btn-action2").click(function() {
                $(this).closest('.card').find('.silder-body').slideToggle();
            });
        });
    </script>
    <div class="modal modal-blur fade" id="modal-simple" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            @if (Auth::user()->is_premium == 1 || $foldersCount < $default->folder_count)
                <form class="card" id="folderForm">
                    <div class="modal-content">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Folder</label>
                                <input type="text" class="form-control" id="folderName" placeholder="Folder Name">
                            </div>
                            @csrf
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="button" class="btn btn-danger" id="saveFolderBtn">Save Folder</button>
                        </div>
                    </div>
                </form>
            @else
                <div class="empty"style="background: #0000006b;">
                    <div class="empty-header"><svg xmlns="http://www.w3.org/2000/svg"
                            class="icon icon-tabler icon-tabler-lock" width="24" height="24" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z"></path>
                            <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0"></path>
                            <path d="M8 11v-4a4 4 0 1 1 8 0v4"></path>
                        </svg></div>
                    <p class="empty-title text-white">Oops… You just found an premium feture</p>
                    <p class="empty-subtitle text-white">
                        "To unlock premium features, users can easily elevate their experience by making a purchase,
                        granting them access to a host of exclusive benefits and enhanced functionalities."
                    </p>
                    <div class="empty-action">
                        <a href="./." class="btn btn-primary">
                            <!-- Download SVG icon from http://tabler-icons.io/i/arrow-left -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M5 12l14 0"></path>
                                <path d="M5 12l6 6"></path>
                                <path d="M5 12l6 -6"></path>
                            </svg>
                            Take me home
                        </a>
                        <a href="./." class="btn btn-primary">
                            <!-- Download SVG icon from http://tabler-icons.io/i/arrow-left -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M5 12l14 0"></path>
                                <path d="M5 12l6 6"></path>
                                <path d="M5 12l6 -6"></path>
                            </svg>
                            Upgrate
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="modal modal-blur fade" id="modal-team-simple" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            @if (Auth::user()->is_premium == 1 || $teamCount < $default->team_count)
                <form class="card" id="teamForm">
                    <div class="modal-content">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Team</label>
                                <input type="text" class="form-control" id="teamName" placeholder="team Name">
                            </div>
                            @csrf
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="button" class="btn btn-danger" id="saveteamBtn">Save Team</button>
                        </div>
                    </div>
                </form>
            @else
                <div class="empty"style="background: #0000006b;">
                    <div class="empty-header"><svg xmlns="http://www.w3.org/2000/svg"
                            class="icon icon-tabler icon-tabler-lock" width="24" height="24" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z"></path>
                            <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0"></path>
                            <path d="M8 11v-4a4 4 0 1 1 8 0v4"></path>
                        </svg></div>
                    <p class="empty-title text-white">Oops… You just found an premium feture</p>
                    <p class="empty-subtitle text-white">
                        "To unlock premium features, users can easily elevate their experience by making a purchase,
                        granting them access to a host of exclusive benefits and enhanced functionalities."
                    </p>
                    <div class="empty-action">
                        <a href="./." class="btn btn-primary">
                            <!-- Download SVG icon from http://tabler-icons.io/i/arrow-left -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M5 12l14 0"></path>
                                <path d="M5 12l6 6"></path>
                                <path d="M5 12l6 -6"></path>
                            </svg>
                            Take me home
                        </a>
                        <a href="./." class="btn btn-primary">
                            <!-- Download SVG icon from http://tabler-icons.io/i/arrow-left -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M5 12l14 0"></path>
                                <path d="M5 12l6 6"></path>
                                <path d="M5 12l6 -6"></path>
                            </svg>
                            Upgrate
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="modal modal-blur fade" id="modal-project-simple" tabindex="-1" style="display: none;"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form class="card" id="projectForm">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Project Name <br>(<span id="foldernametext"></span>)</label>
                            <input type="hidden" id="folderIdInput" name="folder_id">
                            <select id="projectNameInput" name="project_name" class="form-select">
                                <option value="">Select User To Add</option>
                                @foreach ($tasks as $create)
                                    <option value="{{ $create->id }}">{{ $create->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @csrf
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="button" class="btn btn-danger" id="saveprojectBtn">Save Team</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<<<<<<< Updated upstream
    <script>
        $(document).ready(function() {
=======
    <div class="modal modal-blur fade" id="modal-user-simple" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form class="card" id="userForm">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">User Name <br>(<span id="teamnametext"></span>)</label>
                            <input type="hidden" id="teamIdInput" name="team_id">
                            <select id="userNameInput" name="user_id" class="form-select">
                                <option value="">Select User To Add</option>
                                @foreach ($users as $person)
                                    <option value="{{ $person->id }}">{{ $person->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @csrf
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="button" class="btn btn-danger" id="saveprojectBtn2">Save User as Team</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="modal modal-blur fade" id="modal-report" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            @if (Auth::user()->is_premium == 1 || $projectCount < $default->project_count)
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">New Project</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="projectformadmin" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div id="step1" class="form-step active">
                                <div class="row">
                                    <div class="col-6">
                                        <h5 class="modal-title">Project Details</h5>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <div class="form-label">To Folder</div>
                                            <select name="folder_id" class="form-select">
                                                <option value="">Select Folder</option>
                                                @foreach ($folders as $folder)
                                                    <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div id="dynamicFields" style="height: 500px; overflow: hidden; overflow-y: scroll;">
                                    <div class="mb-3 row">
                                        <label for="projectName" class="col-3 col-form-label required">Project
                                            Name</label>
                                        <div class="col">
                                            <input type="text" pattern="[a-zA-Z]*" id="projectName"
                                                name="projectName" class="form-control step-one-input"
                                                placeholder="Enter project name">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="projectDetails" class="col-3 col-form-label required">Project
                                            Details</label>
                                        <div class="col">
                                            <textarea id="projectDetails" name="projectDetails" class="form-control step-one-input"
                                                placeholder="Enter project details"></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="projectAttachment"
                                            class="col-3 col-form-label form-label required ">Project
                                            Attachment</label>
                                        <div class="col">
                                            <input type="file" id="projectAttachment" name="projectAttachment[]"
                                                class="step-one-input form-control-file form-control" multiple
                                                onchange="displaySelectedFiles()">
                                            <small class="form-hint">Hold down the Ctrl key (Windows) or Command key (Mac)
                                                to
                                                select multiple files.</small>
                                        </div>
                                    </div>
                                    <div id="selectedFilesContainer" class="mb-3 row">
                                        <label class="col-3 col-form-label">Selected Files</label>
                                        <div class="col">
                                            <div class="list-group list-group-flush" id="selectedFilesList"></div>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="projectCost" class="col-3 col-form-label required">Project
                                            Cost</label>
                                        <div class="col">
                                            <input type="number" id="projectCost" name="projectCost"
                                                class="form-control step-one-input" placeholder="Enter project cost"
                                                pattern="\d+(\.\d{1,2})?">
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label for="clientName" class="col-3 col-form-label required">Client Name</label>
                                        <div class="col">
                                            <input type="text" id="clientName" name="clientName"
                                                class="form-control step-one-input" placeholder="Enter client name">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="projectLocation" class="col-3 col-form-label required">Project
                                            Location</label>
                                        <div class="col">
                                            <input type="text" id="projectLocation" name="projectLocation"
                                                class="form-control step-one-input" placeholder="Enter project location">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <label for="projectDueDate" class="col-3 col-form-label required">Project Due
                                            Date</label>
                                        <div class="col">
                                            <input type="date" id="projectDueDate" name="projectDueDate"
                                                class="form-control step-one-input">
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <div class="col">
                                            <div class="btn btn-primary" onclick="addMoreOption()">Add More</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                                        Cancel
                                    </a>
                                    <div class="btn btn-success step-one-next">Next</div>
                                </div>
                            </div>
                            <div id="step2" class="form-step">
                                <h5 class="modal-title">Workers Details</h5>
                                <div class="modal-body">
                                    <div class="btn btn-warning" onclick="removeWorker()">Remove Worker</div>
                                    @if (Auth::user()->is_premium == 1 || $workersCount < $default->users_count)
                                        <div class="btn btn-primary" onclick="addWorker(event)">Add Worker</div>
                                    @else
                                        <div class="btn btn-primary" disabled>Add Worker</div>
                                    @endif
                                </div>
                                <div id="workerFormsContainer"
                                    style="height: 415px; overflow: hidden; overflow-y: scroll;">
                                    <div class="worker-form">
                                        <div class="mb-3 row">
                                            <label for="workerName" class="col-3 col-form-label required">Name</label>
                                            <div class="col">
                                                <input type="text" id="workerName" name="workerName[]"
                                                    class="form-control worker-input" placeholder="Enter Name">
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="workerEmail" class="col-3 col-form-label required">Email
                                                address</label>
                                            <div class="col">
                                                <input type="email" id="workerEmail" name="workerEmail[]"
                                                    class="form-control worker-input" placeholder="Enter email">
                                                <small class="form-hint">We'll never share your email with anyone
                                                    else.</small>
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="workerDesignation"
                                                class="col-3 col-form-label required">Designation</label>
                                            <div class="col">
                                                <input type="text" id="workerDesignation" name="workerDesignation[]"
                                                    class="form-control worker-input" placeholder="Enter Designation">
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="workerPhone" class="col-3 col-form-label required">Phone</label>
                                            <div class="col">
                                                <input type="number" id="workerPhone" name="workerPhone[]"
                                                    class="form-control worker-input" placeholder="Phone">
                                            </div>
                                        </div>
                                        <hr>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                                        Cancel
                                    </a>
                                    <div class="btn btn-warning" onclick="prevStep()">Previous</div>
                                    <button class="btn btn-success worker-next">Next</button>
                                </div>
                            </div>
                            <div id="step3" class="form-step">
                                <div id="preloader" class="loading-screen">
                                    <div class="loading-spinner"></div>
                                </div>
                                <div class="empty">
                                    <p class="empty-title">You Want To ?</p>
                                    <div class="empty-action">
                                        <button class="btn btn-primary" onclick="submitForm()" id="projectaddadmin"><svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-device-floppy" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                                                <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                <path d="M14 4l0 4l-6 0l0 -4" />
                                            </svg>Save Project</button>
                                        <button class="btn btn-success" onclick="startProject()"><svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-player-play-filled" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M6 4v16a1 1 0 0 0 1.524 .852l13 -8a1 1 0 0 0 0 -1.704l-13 -8a1 1 0 0 0 -1.524 .852z"
                                                    stroke-width="0" fill="currentColor" />
                                            </svg>Start Project</button>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                                        Cancel
                                    </a>
                                    <button class="btn btn-warning" onclick="prevStep()">Previous</button>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            @else
                <div class="empty"style="background: #0000006b;">
                    <div class="empty-header"><svg xmlns="http://www.w3.org/2000/svg"
                            class="icon icon-tabler icon-tabler-lock" width="24" height="24" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z"></path>
                            <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0"></path>
                            <path d="M8 11v-4a4 4 0 1 1 8 0v4"></path>
                        </svg></div>
                    <p class="empty-title text-white">Oops… You just found an premium feture</p>
                    <p class="empty-subtitle text-white">
                        "To unlock premium features, users can easily elevate their experience by making a purchase,
                        granting them access to a host of exclusive benefits and enhanced functionalities."
                    </p>
                    <div class="empty-action">
                        <a href="./." class="btn btn-primary">
                            <!-- Download SVG icon from http://tabler-icons.io/i/arrow-left -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M5 12l14 0"></path>
                                <path d="M5 12l6 6"></path>
                                <path d="M5 12l6 -6"></path>
                            </svg>
                            Take me home
                        </a>
                        <a href="./." class="btn btn-primary">
                            <!-- Download SVG icon from http://tabler-icons.io/i/arrow-left -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M5 12l14 0"></path>
                                <path d="M5 12l6 6"></path>
                                <path d="M5 12l6 -6"></path>
                            </svg>
                            Upgrate
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
    {{-- project model --}}
    <div class="modal modal-blur fade" id="modal-project" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-project-title">Project Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modal-project-body">
                    <!-- Project details content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // $('.projectdetails').on('click', function() {
            //     var projectId = $(this).data('project-id');

            //     $.ajax({
            //         url: '/admin/get-project-details/' + projectId,
            //         type: 'GET',
            //         dataType: 'json',
            //         success: function(data) {
            //             $('#modal-project-title').text('Project Details for ' + data
            //                 .projectName);
            //             var projectDetailsHtml = '<ul>';
            //             projectDetailsHtml += '<li><strong>Project Name:</strong> ' + data
            //                 .projectName + '</li>';
            //             projectDetailsHtml += '<li><strong>Project Code:</strong> ' + data
            //                 .project_code + '</li>';
            //             projectDetailsHtml += '<li><strong>Project Location:</strong> ' + data
            //                 .project_location + '</li>';
            //             projectDetailsHtml += '<li><strong>Project Cost:</strong> ' + data
            //                 .project_cost + '</li>';
            //             projectDetailsHtml += '<li><strong>Client Name:</strong> ' + data
            //                 .client_name + '</li>';
            //             projectDetailsHtml += '<li><strong>Due Date:</strong> ' + data
            //                 .project_due_date + '</li>';
            //             projectDetailsHtml += '</ul>';
            //             $('#modal-project-body').html(projectDetailsHtml);
            //             $('#modal-project').modal('show');
            //         },
            //         error: function(error) {
            //             console.error('Error fetching project details:', error);
            //         }
            //     });
            // });
            $('.projectdetails').on('click', function() {
                var projectId = $(this).data('project-id');

                $.ajax({
                    url: '/admin/get-project-details/' + projectId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#modal-project-title').text('Project Details for ' + data
                            .projectName);
                        var projectDetailsHtml = '<div class="list-group list-group-flush">';
                        projectDetailsHtml +=
                            '<a href="#" class="list-group-item list-group-item-action active" aria-current="true">';
                        projectDetailsHtml += 'Project Name: ' + data.projectName;
                        projectDetailsHtml += '</a>';
                        projectDetailsHtml +=
                            '<a href="#" class="list-group-item list-group-item-action">';
                        projectDetailsHtml += 'Project Code: ' + data.project_code;
                        projectDetailsHtml += '</a>';
                        projectDetailsHtml +=
                            '<a href="#" class="list-group-item list-group-item-action">';
                        projectDetailsHtml += 'Project Location: ' + data.project_location;
                        projectDetailsHtml += '</a>';
                        projectDetailsHtml +=
                            '<a href="#" class="list-group-item list-group-item-action">';
                        projectDetailsHtml += 'Project Cost: ' + data.project_cost;
                        projectDetailsHtml += '</a>';
                        projectDetailsHtml +=
                            '<a href="#" class="list-group-item list-group-item-action">';
                        projectDetailsHtml += 'Client Name: ' + data.client_name;
                        projectDetailsHtml += '</a>';
                        projectDetailsHtml +=
                            '<a href="#" class="list-group-item list-group-item-action">';
                        projectDetailsHtml += 'Due Date: ' + data.project_due_date;
                        projectDetailsHtml += '</a>';
                        projectDetailsHtml += '</div>';

                        $('#modal-project-body').html(projectDetailsHtml);
                        $('#modal-project').modal('show');
                    },
                    error: function(error) {
                        console.error('Error fetching project details:', error);
                    }
                });
            });
        });

        function submitForm() {
            event.preventDefault();
            $('#preloader').show();
            var formData = new FormData($('#projectformadmin')[0]);
            var clonedWorkers = $('.worker-form:visible').map(function() {
                return {
                    name: $(this).find('[name="workerName[]"]').val(),
                    email: $(this).find('[name="workerEmail[]"]').val(),
                    designation: $(this).find('[name="workerDesignation[]"]').val(),
                    phone: $(this).find('[name="workerPhone[]"]').val(),
                };
            }).get();
            formData.append('status', 0);
            $.ajax({
                type: 'POST',
                url: '/admin/projectsave',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#preloader').hide();
                    if (response.success) {
                        Swal.fire({
                            title: 'Success',
                            text: response.message,
                            icon: 'success',
                        }).then(function() {
                            location.reload();
                        });
                    } else {
                        var errorMessage = response.message ||
                            'Form submission failed. Please fix the errors and try again.';
                        Swal.fire({
                            title: 'Error',
                            text: errorMessage,
                            icon: 'error',
                        });
                    }
                },
                error: function(error) {
                    $('#preloader').hide();
                    Swal.fire({
                        title: 'Error',
                        text: 'Form submission failed. Please try again.',
                        icon: 'error',
                    });
                    console.error(error);
                },
            });
        }

        function startProject() {
            event.preventDefault();
            $('#preloader').show();
            var formData = new FormData($('#projectformadmin')[0]);
            var clonedWorkers = $('.worker-form:visible').map(function() {
                return {
                    name: $(this).find('[name="workerName[]"]').val(),
                    email: $(this).find('[name="workerEmail[]"]').val(),
                    designation: $(this).find('[name="workerDesignation[]"]').val(),
                    phone: $(this).find('[name="workerPhone[]"]').val(),
                };
            }).get();
            formData.append('status', 1);
            $.ajax({
                type: 'POST',
                url: '/admin/projectsave',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#preloader').hide();
                    if (response.success) {
                        Swal.fire({
                            title: 'Success',
                            text: response.message,
                            icon: 'success',
                        }).then(function() {
                            location.reload();
                        });
                    } else {
                        var errorMessage = response.message ||
                            'Form submission failed. Please fix the errors and try again.';
                        Swal.fire({
                            title: 'Error',
                            text: errorMessage,
                            icon: 'error',
                        });
                    }
                },
                error: function(error) {
                    $('#preloader').hide();
                    Swal.fire({
                        title: 'Error',
                        text: 'Form submission failed. Please try again.',
                        icon: 'error',
                    });
                    console.error(error);
                },
            });
        }

        function addWorker() {
            var clonedForm = document.querySelector('.worker-form').cloneNode(true);
            clonedForm.classList.remove('worker-form');
            clonedForm.style.display = 'block';
            if (!projectWorkerForms[projectName]) {
                projectWorkerForms[projectName] = [];
            }
            projectWorkerForms[projectName].push(clonedForm);
            document.getElementById('workerFormsContainer').appendChild(clonedForm);
            updateRemoveButtonVisibility();
        }

        function removeWorker() {
            const forms = projectWorkerForms[projectName];
            if (forms && forms.length > 0) {
                const removedForm = forms.pop();
                removedForm.remove();
                updateRemoveButtonVisibility();
            }
        }

        function updateRemoveButtonVisibility() {
            const forms = projectWorkerForms[projectName];
            const removeButton = document.querySelector('.btn-warning[onclick="removeWorker()"]');

            if (forms && forms.length > 0) {
                removeButton.removeAttribute('disabled');
            } else {
                removeButton.setAttribute('disabled', 'disabled');
            }
        }
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.step-one-next').addEventListener('click', function(event) {
                event.preventDefault();
                const inputFields = document.querySelectorAll('.step-one-input');
                let isValid = true;
                inputFields.forEach(input => {
                    const value = input.value.trim();
                    if (!value) {
                        showErrorMessage(input, 'This field is required.');
                        isValid = false;
                    } else {
                        hideErrorMessage(input);
                    }
                });
                if (isValid) {
                    const errorMessages = document.querySelectorAll('.text-danger');
                    if (errorMessages.length === 0) {
                        nextStep();
                    }
                }
            });

            function showErrorMessage(input, message) {
                const errorContainer = document.createElement('div');
                errorContainer.classList.add('text-danger', 'mt-1');
                errorContainer.textContent = message;
                const existingError = input.parentElement.querySelector('.text-danger');
                if (existingError) {
                    existingError.textContent = message;
                } else {
                    input.parentElement.appendChild(errorContainer);
                }
            }

            function hideErrorMessage(input) {
                const existingError = input.parentElement.querySelector('.text-danger');
                if (existingError) {
                    existingError.remove();
                }
            }
        });
        const workerNextButtons = document.querySelectorAll('.worker-next');
        workerNextButtons.forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault();
                const workerForm = button.closest('.form-step');
                const workerInputFields = workerForm.querySelectorAll('.worker-input');
                let isValidWorker = true;

                workerInputFields.forEach(input => {
                    const value = input.value.trim();
                    if (!value) {
                        showErrorMessage(input, 'This field is required.');
                        isValidWorker = false;
                    } else {
                        hideErrorMessage(input);
                    }
                });
                if (isValidWorker) {
                    const errorMessages = workerForm.querySelectorAll('.text-danger');
                    if (errorMessages.length === 0) {

                        nextStep();
                    }
                }
            });
        });

        function showErrorMessage(input, message) {
            const errorContainer = document.createElement('div');
            errorContainer.classList.add('text-danger', 'mt-1');
            errorContainer.textContent = message;
            const existingError = input.parentElement.querySelector('.text-danger');
            if (existingError) {
                existingError.textContent = message;
            } else {
                input.parentElement.appendChild(errorContainer);
            }
        }

        function hideErrorMessage(input) {
            const existingError = input.parentElement.querySelector('.text-danger');
            if (existingError) {
                existingError.remove();
            }
        }

        let projectWorkerForms = {};
        const projectName = 'project1';

        function displaySelectedFiles() {
            var fileInput = document.getElementById('projectAttachment');
            var selectedFilesContainer = document.getElementById('selectedFilesList');
            selectedFilesContainer.innerHTML = '';

            for (var i = 0; i < fileInput.files.length; i++) {
                var listItem = document.createElement('div');
                listItem.classList.add('list-group-item', 'list-group-item-action', 'd-flex', 'justify-content-between',
                    'align-items-center');

                var fileNameDiv = document.createElement('div');
                fileNameDiv.textContent = fileInput.files[i].name;
                listItem.appendChild(fileNameDiv);

                var deleteButton = document.createElement('button');
                deleteButton.classList.add('btn', 'btn-danger', 'btn-sm');
                deleteButton.innerHTML = '&times;';
                deleteButton.onclick = function(index) {
                    return function() {
                        removeFile(index);
                    };
                }(i);

                listItem.appendChild(deleteButton);
                selectedFilesContainer.appendChild(listItem);
            }
        }

        function removeFile(index) {
            var fileInput = document.getElementById('projectAttachment');
            fileInput.value = '';
            displaySelectedFiles();
        }

        function addMoreOption() {
            var newOptionDiv = document.createElement('div');
            newOptionDiv.classList.add('mb-3', 'row', 'position-relative');
            var labelDiv = document.createElement('label');
            labelDiv.classList.add('col-3', 'col-form-label', 'required');
            labelDiv.textContent = 'New Field';
            var inputDiv = document.createElement('div');
            inputDiv.classList.add('col');
            var inputField = document.createElement('input');
            inputField.setAttribute('type', 'text');
            inputField.setAttribute('name', 'newfield[]');
            inputField.classList.add('form-control');
            inputField.setAttribute('placeholder', 'Enter new field');
            inputDiv.appendChild(inputField);
            var deleteButton = document.createElement('button');
            deleteButton.classList.add('btn', 'btn-danger', 'btn-sm');
            deleteButton.style.width = '50px';
            deleteButton.innerHTML =
                '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-minus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l6 0" /></svg>'; // Font Awesome trash icon
            deleteButton.onclick = function() {
                newOptionDiv.remove();
            };
            newOptionDiv.appendChild(labelDiv);
            newOptionDiv.appendChild(inputDiv);
            newOptionDiv.appendChild(deleteButton);
            document.querySelector('#dynamicFields').appendChild(newOptionDiv);
        }
        let currentStep = 1;

        function showStep(stepNumber) {
            document.querySelectorAll('.form-step').forEach(step => {
                step.classList.remove('active');
            });
            document.getElementById(`step${stepNumber}`).classList.add('active');
        }

        function nextStep() {
            if (currentStep < 3) {
                currentStep++;
                showStep(currentStep);
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        }
        $(document).ready(function() {
>>>>>>> Stashed changes
            $('#saveFolderBtn').on('click', function() {
                var folderName = $('#folderName').val();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'POST',
                    url: '/admin/newfolder',
                    data: {
                        folderName: folderName
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success', response.message, 'success').then(function() {
                                location.reload();
                            });
                        }
                        $('#modal-small').modal('hide');
                    },
                    error: function(response) {
                        Swal.fire('Error', response.responseJSON.message, 'error');
                        console.error('Error:', response);
                    }
                });
            });
            $('#saveteamBtn').on('click', function() {
                var teamName = $('#teamName').val();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: 'POST',
                    url: '/admin/newteam',
                    data: {
                        teamName: teamName
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success', response.message, 'success').then(function() {
                                location.reload();
                            });
                        }
                        $('#modal-small').modal('hide');
                    },
                    error: function(response) {
                        Swal.fire('Error', response.responseJSON.message, 'error');
                        console.error('Error:', response);
                    }
                });
            });
            var modal = $('#modal-project-simple');
            var addProjectBtns = $('.addproject');
            var projectForm = $('#projectForm');
            var folderIdInput = $('#folderIdInput');
            var projectNameInput = $('#projectNameInput');
            var foldernametext = $('#foldernametext');
            addProjectBtns.click(function() {
                var folderId = $(this).data('folder-id');
                var folderName = $(this).data('folder-name');
                folderIdInput.val(folderId);
                foldernametext.text(folderName);
                modal.modal('show');
            });
            $('#saveprojectBtn').click(function() {
                var formData = new FormData(projectForm[0]);
                $.ajax({
                    url: '/admin/newproject',
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success', response.message, 'success').then(function() {
                                location.reload();
                            });
                        }
                        modal.modal('hide');
                    },
                    error: function(response) {
                        Swal.fire('Error', response.responseJSON.message, 'error');
                        console.error('Error:', response);
                    }
                });
            });
        });
    </script>
<<<<<<< Updated upstream
=======
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var firstTab = document.querySelector('.nav-link[data-bs-toggle="tab"]');
            firstTab.classList.add('show', 'active');
            var firstTabContent = document.querySelector(firstTab.getAttribute('href'));
            firstTabContent.classList.add('show', 'active');
        });
        $(document).ready(function() {
            $(".btn-action2").click(function() {
                $(this).closest('.card').find('.silder-body').slideToggle();
            });
        });
        var isViewLoaded = false;
        function toggleView() {
            if (isViewLoaded) {
                $('#targetDiv').empty();
                isViewLoaded = false;
            } else {
                $.ajax({
                    url: '/admin/chat/',
                    type: 'GET',
                    dataType: 'html',
                    success: function(data) {
                        $('#targetDiv').html(data);
                        isViewLoaded = true;
                    },
                    error: function(error) {
                        console.error('Error fetching another view:', error);
                    }
                });
            }
        }
    </script>
    <script>
        $(document).ready(function () {
        // Function to get and display messages
        function getMessages() {
            $.get('/admin/chat/messages', function (data) {
                var messages = data.messages;
                var chatMessages = $('#chat-messages');
                chatMessages.empty(); // Clear existing messages

                // Loop through messages and append to the chat
                $.each(messages, function (index, message) {
                    chatMessages.append(`
                        <div class="chat-item">
                            <div class="row align-items-end">
                                <div class="col-auto">
                                    <span class="avatar" style="background-image: url(${message.user.avatar})"></span>
                                </div>
                                <div class="col col-lg-6">
                                    <div class="chat-bubble">
                                        <div class="chat-bubble-title">
                                            <div class="row">
                                                <div class="col chat-bubble-author">${message.user.name}</div>
                                                <div class="col-auto chat-bubble-date">${message.created_at}</div>
                                            </div>
                                        </div>
                                        <div class="chat-bubble-body">
                                            <p>${message.content}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `);
                });
            });
        }

        // Function to send a message
        function sendMessage(message) {
            // Get the CSRF token from the meta tag
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            // Include the CSRF token in the request data
            $.post('/admin/chat/send-message', { message: message, _token: csrfToken }, function (data) {
                if (data.status === 'success') {
                    // Clear the input field after sending the message
                    $('#message-content').val('');
                    // Refresh the messages
                    getMessages();
                } else {
                    console.error('Failed to send message');
                }
            });
        }

        // Form submission to send a message
        $('#chat-form').submit(function (e) {
            e.preventDefault();
            var message = $('#message-content').val();
            if (message.trim() !== '') {
                sendMessage(message);
            }
        });

        // Set an interval to periodically update messages (every 5 seconds, for example)
        setInterval(getMessages, 5000);

        // Initial load of messages
        getMessages();
    });
      </script>
>>>>>>> Stashed changes
@endsection
