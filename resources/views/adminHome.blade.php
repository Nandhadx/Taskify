@extends('layouts.afterlogin')
@section('content')
    <style>
        #projectChart {
            max-width: 1000px;
            height: 500px;
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }

        @media only screen and (max-width: 600px) {
            #projectChart {
                width: 100%;
                height: 300px;
            }

            .hide-mobile {
                display: none;
            }
        }

        .loading-screen {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            z-index: 9999;
        }

        .loading-spinner {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            Overview
                        </div>
                        <h2 class="page-title">
                            Horizontal layout
                        </h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="btn-list">
                            <span class="">
                                <div class="input-group mb-2">
                                    <a href="#" class="btn btn-secondary btn-pill w-100" data-bs-toggle="modal"
                                        data-bs-target="#modal-report">
                                        Add Project
                                    </a>
                                </div>
                            </span>
                            <span class="">
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" placeholder="Search for…">
                                    <button class="btn" type="button">Go!</button>
                                </div>
                            </span>
                        </div>
                    </div>
                </div>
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
                                                        <a href="#" class="btn-action adduser"
                                                            data-team-id="{{ $team->id }}"
                                                            data-team-name="{{ $team->name }}">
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
                                        <h3 class="card-title">Projects</h3>
                                    </div>
                                    <div class="card-body hide-mobile border-bottom py-3">
                                        <div class="d-flex">
                                            <div class="ms-2 d-inline-block">
                                                <select class="form-control form-control">
                                                    <option value="">Year</option>
                                                    <option value="1">One</option>
                                                    <option value="2">Two</option>
                                                    <option value="3">Three</option>
                                                </select>
                                            </div>
                                            <div class="ms-2 d-inline-block">
                                                <select class="form-control form-control">
                                                    <option value="">This Month</option>
                                                    <option value="1">One</option>
                                                    <option value="2">Two</option>
                                                    <option value="3">Three</option>
                                                </select>
                                            </div>
                                            <div class="ms-auto text-secondary">
                                                Project Code:
                                                <div class="ms-2 d-inline-block">
                                                    <input type="text" class="form-control form-control-rounded"
                                                        aria-label="Search invoice">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table card-table table-bordered">
                                            <thead>
                                                <th>Project name</th>
                                                <th>Project Code</th>
                                                <th>Project Details</th>
                                                <th>Process</th>
                                                <th>No of People Involed</th>
                                                <th>Start Date & End Date</th>
                                                <th>no.of days take the complete the project</th>
                                                <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($tasks as $task)
                                                    <tr>
                                                        <td><a href="invoice.html" class="text-reset"
                                                                tabindex="-1">{{ $task->name }}</a></td>
                                                        <td><span class="text-secondary">{{ $task->name }}</span></td>
                                                        <td>
                                                            {{ $task->name }}
                                                            <a href="#"
                                                                class="mt-1 btn btn-sm link-success projectdetails"
                                                                data-project-id="{{ $task->id }}"
                                                                data-bs-toggle="modal" data-bs-target="#modal-project">
                                                                See More
                                                            </a>
                                                        </td>
                                                        <td>
                                                            {{ $task->name }}
                                                        </td>
                                                        <td>
                                                            {{ $task->name }}
                                                        </td>
                                                        <td>
                                                            {{ $task->name }}
                                                        </td>
                                                        <td>
                                                            {{ $task->name }}
                                                        </td>
                                                        <td class="text-end">
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>

                                                    </td>
                                                    <td>
                                                        <button class="btn link-success">See More</button>
                                                    </td>
                                                    <td></td>
                                                    <td></td>
                                                    <td class="text-end"></td>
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
                            <select id="projectNameInput" name="project_name" class="form-select">
                                <option value="">Select Projects To Add</option>
                                @foreach ($tasks as $per)
                                    <option value="{{ $per->id }}">{{ $per->name }}</option>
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
                                    <label for="projectName" class="col-3 col-form-label required">Project Name</label>
                                    <div class="col">
                                        <input type="text" pattern="[a-zA-Z]*" id="projectName" name="projectName"
                                            class="form-control step-one-input" placeholder="Enter project name">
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
                                        <small class="form-hint">Hold down the Ctrl key (Windows) or Command key (Mac) to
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
                                    <label for="projectCost" class="col-3 col-form-label required">Project Cost</label>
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
                                <div class="btn btn-warning" onclick="removeWorkerteam()">Remove Worker</div>
                                <div class="btn btn-primary" onclick="addWorkerteam(event)">Add Worker</div>
                            </div>
                            <div id="workerFormsContainer" style="height: 415px; overflow: hidden; overflow-y: scroll;">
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
                                            <small class="form-hint">We'll never share your email with anyone else.</small>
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
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                                            <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                            <path d="M14 4l0 4l-6 0l0 -4" />
                                        </svg>Save Project</button>
                                    <button class="btn btn-success" onclick="startProject()"><svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="icon icon-tabler icon-tabler-player-play-filled" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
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
            $('.projectdetails').on('click', function() {
                var projectId = $(this).data('project-id');

                $.ajax({
                    url: '/admin/get-project-details/' + projectId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#modal-project-title').text('Project Details for ' + data
                            .projectName);
                        var projectDetailsHtml = '<ul>';
                        projectDetailsHtml += '<li><strong>Project Name:</strong> ' + data
                            .projectName + '</li>';
                        projectDetailsHtml += '<li><strong>Project Code:</strong> ' + data
                            .project_code + '</li>';
                        projectDetailsHtml += '<li><strong>Project Location:</strong> ' + data
                            .project_location + '</li>';
                        projectDetailsHtml += '<li><strong>Project Cost:</strong> ' + data
                            .project_cost + '</li>';
                        projectDetailsHtml += '<li><strong>Client Name:</strong> ' + data
                            .client_name + '</li>';
                        projectDetailsHtml += '<li><strong>Due Date:</strong> ' + data
                            .project_due_date + '</li>';
                        projectDetailsHtml += '</ul>';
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
            var modal2 = $('#modal-user-simple');
            var adduserBtns = $('.adduser');
            var userForm = $('#userForm');
            var teamIdInput = $('#teamIdInput');
            var userNameInput = $('#userNameInput');
            var teamnametext = $('#teamnametext');
            adduserBtns.click(function() {
                var teamId = $(this).data('team-id');
                var teamName = $(this).data('team-name');
                teamIdInput.val(teamId);
                teamnametext.text(teamName);
                modal2.modal('show');
            });
            $('#saveprojectBtn2').click(function() {
                var formData2 = new FormData(userForm[0]);
                $.ajax({
                    url: '/admin/newteamuser',
                    method: 'POST',
                    data: formData2,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success', response.message, 'success').then(function() {
                                location.reload();
                            });
                        }
                        modal2.modal('hide');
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
    </script>
@endsection
