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
                            <div class="card-body">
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
                    <div class="col-sm-9">
                        <div class="row">
                            <div class="col-md-12">
                                <canvas id="projectChart"></canvas>
                            </div>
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
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="card-footer d-flex align-items-center">
                                        <p class="m-0 text-secondary">Showing <span>1</span> to <span>8</span> of
                                            <span>16</span> entries
                                        </p>
                                        <ul class="pagination m-0 ms-auto">
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                                                    <!-- Download SVG icon from http://tabler-icons.io/i/chevron-left -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                        height="24" viewBox="0 0 24 24" stroke-width="2"
                                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                        <path d="M15 6l-6 6l6 6"></path>
                                                    </svg>
                                                    prev
                                                </a>
                                            </li>
                                            <li class="page-item"><a class="page-link" href="#">1</a></li>
                                            <li class="page-item active"><a class="page-link" href="#">2</a></li>
                                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                                            <li class="page-item"><a class="page-link" href="#">4</a></li>
                                            <li class="page-item"><a class="page-link" href="#">5</a></li>
                                            <li class="page-item">
                                                <a class="page-link" href="#">
                                                    next
                                                    <!-- Download SVG icon from http://tabler-icons.io/i/chevron-right -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                        height="24" viewBox="0 0 24 24" stroke-width="2"
                                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                        <path d="M9 6l6 6l-6 6"></path>
                                                    </svg>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
        </div>
    </div>
    <div class="modal modal-blur fade" id="modal-team-simple" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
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
                            <input type="text" id="projectNameInput" name="project_name" placeholder="Project Name">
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
    <script>
        $(document).ready(function() {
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
@endsection
