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

        @media (max-width: 768px) {
            .chat {
                margin-left: 0;
                /* Remove left margin */
                width: 100%;
                /* Take full width */
            }

            .btn-group {
                flex-direction: column;
                /* Stack buttons vertically */
            }

            .btn-check {
                padding-left: 0;
                /* Remove left padding */
                margin-bottom: 10px;
                /* Add some space between buttons */
            }
        }
    </style>
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="btn-list">
                            <span class="">
                                <div class="input-group mb-2">
                                    <a href="#" class="btn btn-secondary btn-pill w-100" data-bs-toggle="modal"
                                        data-bs-target="#modal-report" style="background-color: #6F1517">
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
                    <div class="col-sm-3 p-0">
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
                                    <li class="nav-item" role="presentation">
                                        <a href="#tabs-people-7" class="nav-link" data-bs-toggle="tab" aria-selected="false"
                                            role="tab" tabindex="-1">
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
                                            People</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body" style="height: 500px; overflow: hidden; overflow-y: scroll;">
                                <div class="tab-content">
                                    {{-- Folder --}}
                                    <div class="tab-pane" id="tabs-home-7" role="tabpanel">
                                        <a href="#" class="btn mb-2 w-100 text-white" data-bs-toggle="modal"
                                            data-bs-target="#modal-simple" style="background-color: #6F1517">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-folder-plus" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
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
                                                        <a href="#" class="btn-action class=" btn dropdown-toggle
                                                            align-text-top" data-bs-boundary="viewport"
                                                            data-bs-toggle="dropdown""><!-- Download SVG icon from http://tabler-icons.io/i/dots-vertical -->
                                                            <svg xmlns=" http://www.w3.org/2000/svg" class="icon"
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
                                        <a href="#" class="btn btn  mb-2 w-100 text-white" data-bs-toggle="modal"
                                            data-bs-target="#modal-team-simple" style="background-color: #6F1517">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-brand-teams" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M3 7h10v10h-10z" />
                                                <path d="M6 10h4" />
                                                <path d="M8 10v4" />
                                                <path d="M8.104 17c.47 2.274 2.483 4 4.896 4a5 5 0 0 0 5 -5v-7h-5" />
                                                <path d="M18 18a4 4 0 0 0 4 -4v-5h-4" />
                                                <path d="M13.003 8.83a3 3 0 1 0 -1.833 -1.833" />
                                                <path d="M15.83 8.36a2.5 2.5 0 1 0 .594 -4.117" />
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
                                                        <a href="#" class="btn-action class=" btn dropdown-toggle
                                                            align-text-top" data-bs-boundary="viewport"
                                                            data-bs-toggle="dropdown""><!-- Download SVG icon from http://tabler-icons.io/i/dots-vertical -->
                                                            <svg xmlns=" http://www.w3.org/2000/svg" class="icon"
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
                                    {{-- People --}}
                                    <div class="tab-pane" id="tabs-people-7" role="tabpanel">
                                        <a href="#" class="btn btn  mb-2 w-100 text-white" data-bs-toggle="modal"
                                            data-bs-target="#modal-people-simple" style="background-color: #6F1517">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-brand-teams" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M3 7h10v10h-10z" />
                                                <path d="M6 10h4" />
                                                <path d="M8 10v4" />
                                                <path d="M8.104 17c.47 2.274 2.483 4 4.896 4a5 5 0 0 0 5 -5v-7h-5" />
                                                <path d="M18 18a4 4 0 0 0 4 -4v-5h-4" />
                                                <path d="M13.003 8.83a3 3 0 1 0 -1.833 -1.833" />
                                                <path d="M15.83 8.36a2.5 2.5 0 1 0 .594 -4.117" />
                                            </svg> Add People
                                        </a>
                                        @foreach ($peoples as $people)
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title">{{ $people->name }}</h3>
                                                    <div class="card-actions btn-actions">
                                                        {{-- <a href="#" class="btn-action adduser"
                                                            data-team-id="{{ $people->id }}"
                                                            data-team-name="{{ $people->name }}">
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
                                                        </a> --}}
                                                        <a href="#" class="btn-action chatpeople"
                                                            data-people-id="{{ $people->id }}"
                                                            data-people-name="{{ $people->name }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="icon icon-tabler icon-tabler-message"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M8 9h8" />
                                                                <path d="M8 13h6" />
                                                                <path
                                                                    d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12z" />
                                                            </svg>
                                                        </a>


                                                        {{-- <a href="#" class="btn-action btn-action2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                                </path>
                                                                <path d="M6 15l6 -6l6 6"></path>
                                                            </svg>
                                                        </a> --}}
                                                        {{-- <a href="#" class="btn-action class=" btn dropdown-toggle
                                                            align-text-top" data-bs-boundary="viewport"
                                                            data-bs-toggle="dropdown">
                                                            <svg xmlns=" http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                                </path>
                                                                <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path>
                                                                <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path>
                                                                <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"></path>
                                                            </svg>
                                                        </a> --}}
                                                        {{-- <span class="dropdown">
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="#">
                                                                    Action
                                                                </a>
                                                                <a class="dropdown-item" href="#">
                                                                    Another action
                                                                </a>
                                                            </div>
                                                        </span> --}}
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
                            <div class="chat mb-3">
                                <div class="btn-group w-100" role="group">

                                    <input type="radio" class="btn-check btn-primary" name="projectStatus"
                                        id="completedProjects" autocomplete="off">
                                    <label for="completedProjects" style="background-color: #6F1517;"
                                        class="btn btn-primary">{{ $comprojects }} -Completed Projects</label>

                                    <input type="radio" class="btn-check btn-secondary" name="projectStatus"
                                        id="onHoldProjects" autocomplete="off">
                                    <label for="onHoldProjects" class="btn">{{ $ongoings }} -On Hold
                                        Projects</label>

                                    <input type="radio" class="btn-check btn-warning" name="projectStatus"
                                        id="ongoingProjects" autocomplete="off">
                                    <label for="ongoingProjects" style="background-color: #6F1517;"
                                        class="btn btn-warning">{{ $onholds }} -Ongoing Projects</label>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <canvas id="projectChart"></canvas>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card mt-5">
                            <div class="card-header">
                                <h3 class="card-title">Project</h3>
                                <div class="card-actions">
                                    <a href="#" class="btn chat-page text-white" style="background-color: #6F1517">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="icon icon-tabler icon-tabler-messages" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M21 14l-3 -3h-7a1 1 0 0 1 -1 -1v-6a1 1 0 0 1 1 -1h9a1 1 0 0 1 1 1v10" />
                                            <path d="M14 15v2a1 1 0 0 1 -1 1h-7l-3 3v-10a1 1 0 0 1 1 -1h2" />
                                        </svg>
                                        Chat Now
                                    </a>
                                    <a href="{{ route('getfilter') }}" class="btn text-white"
                                        style="background-color: #6F1517">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="icon icon-tabler icon-tabler-clear-all" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 6h12" />
                                            <path d="M6 12h12" />
                                            <path d="M4 18h12" />
                                        </svg>
                                        See All
                                    </a>
                                </div>
                            </div>
                            <div class="table-responsive" id="projectTableContainer">
                            </div>
                            <div class="card-footer d-flex align-items-center" id="paginationContainer">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="renderchatpage"></div>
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
                        <button type="button" class="btn text-white" style="background-color: #6F1517"
                            id="saveFolderBtn">Save Folder</button>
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
                        <button type="button" class="btn text-white" style="background-color: #6F1517"
                            id="saveteamBtn">Save Team</button>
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
                                @foreach ($personproject as $per)
                                    <option value="{{ $per->id }}">{{ $per->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @csrf
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link text-white me-auto" style="background-color: #6F1517"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="button" class="btn text-white" style="background-color: #6F1517"
                            id="saveprojectBtn">Save Team</button>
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
                            <h1 class="d-inline-block ms-3"><span id="currentForm" class="badge">1</span></h1>/<h1
                                class="d-inline-block"><span id="totalForms" class="badge">1</span></h1>
                        </div>
                        <div id="errorContainer2"></div>
                        <div class="mb-3 row">
                            <div class="col">
                                <input type="hidden" id="teamIdInput" name="team_id">
                            </div>
                        </div>
                        <div id="usersContainer">
                            <!-- User fields template -->
                            <div class="user-fields" style="display: block;">
                                <div class="mb-3 row">
                                    <div class="col">
                                        <input type="text" name="workerName[]" class="form-control worker-input"
                                            placeholder="Enter Name">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="col">
                                        <input type="email" name="workerEmail[]" class="form-control worker-input"
                                            placeholder="Enter email">
                                        <small class="form-hint">We'll never share your email with anyone else.</small>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="col">
                                        <input type="text" name="workerDesignation[]"
                                            class="form-control worker-input" placeholder="Enter Designation">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="col">
                                        <input type="number" name="workerPhone[]" class="form-control worker-input"
                                            placeholder="Phone">
                                    </div>
                                </div>
                            </div>
                            <!-- End of user fields template -->
                        </div>
                        <button type="button" class="btn text-white" style="background-color: #6F1517"
                            id="prevFormBtn"><svg xmlns="http://www.w3.org/2000/svg"
                                class="icon icon-tabler icon-tabler-caret-left" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M14 6l-6 6l6 6v-12" />
                            </svg></button>
                        <button type="button" class="btn text-white" style="background-color: #6F1517"
                            id="nextFormBtn"><svg xmlns="http://www.w3.org/2000/svg"
                                class="icon icon-tabler icon-tabler-caret-right" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M10 18l6 -6l-6 -6v12" />
                            </svg></button>
                        @csrf
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link text-white me-auto" style="background-color: #6F1517"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="button" class="btn text-white" style="background-color: #6F1517"
                            id="addUserBtn"><svg xmlns="http://www.w3.org/2000/svg"
                                class="icon icon-tabler icon-tabler-plus" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 5l0 14" />
                                <path d="M5 12l14 0" />
                            </svg></button>
                        <button type="button" class="btn text-white" style="background-color: #6F1517"
                            id="removeUserBtn"><svg xmlns="http://www.w3.org/2000/svg"
                                class="icon icon-tabler icon-tabler-trash" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 7l16 0" />
                                <path d="M10 11l0 6" />
                                <path d="M14 11l0 6" />
                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                            </svg></button>
                        <button type="button" class="btn text-white" style="background-color: #6F1517"
                            id="saveprojectBtn2">Save User as Team</button>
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
                                <div class="btn btn-warning" onclick="removeWorker()">Remove Worker</div>
                                <div class="btn btn-primary" onclick="addWorker(event)">Add Worker</div>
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
    <div class="modal modal-blur fade" id="modal-people-simple" tabindex="-1" style="display: none;"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-project-title">People</h5>
                    <button type="button" class="btn text-white" style="background-color: #6F1517" id="addMoreFields">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-plus"
                            width="100" height="100" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                            <path d="M9 12h6" />
                            <path d="M12 9v6" />
                        </svg>Add People
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="card" id="peopleform">
                    <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                        <div id="peopleFields">
                            <h4>People Details</h4>
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Email" name="emails[]">
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="usernames[]" placeholder="Username">
                            </div>
                        </div>
                        @csrf
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="button" class="btn text-white" style="background-color: #6F1517"
                            id="savepeopleBtn">
                            Save Team
                        </button>
                    </div>
                </form>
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
            var usersContainer = $('#usersContainer');
            var userTemplate = $('.user-fields:first', usersContainer).clone();

            var totalCount = 1;
            var currentForm = 1;

            function updateFormCount() {
                $('#totalForms').text(totalCount);
                $('#currentForm').text(currentForm);
                var removeBtn = $('#removeUserBtn');
                removeBtn.toggle(totalCount > 1);
                $('.user-fields', usersContainer).hide();
                $('.user-fields:nth-child(' + currentForm + ')', usersContainer).show();
            }

            // Initially hide the user template
            userTemplate.hide();

            $('#addUserBtn').on('click', function() {
                // Show the user template and clone it
                userTemplate.show();
                var newUser = userTemplate.clone();
                updateFieldNames(newUser, totalCount);
                usersContainer.append(newUser);
                totalCount++;
                currentForm = totalCount;
                updateFormCount();
            });

            $('#removeUserBtn').on('click', function() {
                var users = $('.user-fields', usersContainer);
                if (users.length > 1) {
                    users.last().remove();
                    totalCount--;
                    currentForm = Math.min(currentForm, totalCount);
                    updateFormCount();
                }
            });

            $('#prevFormBtn').on('click', function() {
                if (currentForm > 1) {
                    currentForm--;
                    updateFormCount();
                }
            });

            $('#nextFormBtn').on('click', function() {
                if (currentForm < totalCount) {
                    currentForm++;
                    updateFormCount();
                }
            });

            function updateFieldNames(clone, index) {
                $('input, select, textarea', clone).each(function() {
                    var name = $(this).attr('name');
                    if (name) {
                        var newName = name.replace(/\[\d+\]/g, '[' + index + ']');
                        $(this).attr('name', newName);
                        $(this).attr('id', newName);
                    }
                });
            }

            var modal2 = $('#modal-user-simple');
            var adduserBtns = $('.adduser');
            var userForm = $('#userForm');
            var teamIdInput = $('#teamIdInput');
            var userNameInput = $('#userNameInput');
            var teamnametext = $('#teamnametext');
            var errorContainer = $('#errorContainer');
            var errorContainer2 = $('#errorContainer2');

            adduserBtns.click(function() {
                var teamId = $(this).data('team-id');
                var teamName = $(this).data('team-name');
                teamIdInput.val(teamId);
                teamnametext.text(teamName);
                modal2.modal('show');
                errorContainer.html('');
                errorContainer2.html('');
            });

            $('#saveprojectBtn2').click(function() {
                var formData2 = new FormData(userForm[0]);

                // Remove the null values from the form data
                for (var pair of formData2.entries()) {
                    if (pair[1] === null) {
                        formData2.delete(pair[0]);
                    }
                }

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
                        if (response.status === 422) {
                            var errors = response.responseJSON.errors;

                            // Display errors using Swal
                            var errorMessage =
                                'Validation failed. Please check the form for errors:\n\n';

                            Swal.fire('Error', errorMessage, 'error');
                        } else {
                            Swal.fire('Error', 'An error occurred.', 'error');
                            console.error('Error:', response);
                        }
                    },
                });
            });
        });



        $(document).ready(function() {
            $('.chat-page').on('click', function() {
                if ($('.renderchatpage').is(':visible')) {
                    hideChatPage();
                } else {
                    loadChatPage();
                }
            });

            function loadChatPage() {
                $.ajax({
                    url: '/admin/chat',
                    method: 'GET',
                    success: function(response) {
                        $('.renderchatpage').html(response).show();
                    },
                    error: function(error) {
                        console.error('Error loading chat page:', error);
                    }
                });
            }

            function hideChatPage() {
                $('.renderchatpage').hide();
            }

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



        $(document).ready(function() {
            loadProjects();

            function loadProjects(page = 1) {
                $.ajax({
                    url: '/admin/projects?page=' + page,
                    method: 'GET',
                    success: function(data) {
                        $('#projectTableContainer').html(data.table);
                        $('#paginationContainer').html(data.pagination);
                    },
                    error: function(error) {
                        console.error('Error loading projects:', error);
                    }
                });
            }

            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                var page = $(this).attr('href').split('page=')[1];
                loadProjects(page);
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            var addMoreFieldsBtn = document.getElementById('addMoreFields');
            if (addMoreFieldsBtn) {
                addMoreFieldsBtn.addEventListener('click', function() {
                    var peopleFields = document.getElementById('peopleFields');
                    var newFields = peopleFields.cloneNode(true);
                    var removeBtn = document.createElement('button');
                    removeBtn.setAttribute('type', 'button');
                    removeBtn.classList.add('btn', 'btn-sm', 'btn-danger', 'mb-3');
                    removeBtn.textContent = 'Remove';
                    removeBtn.style.backgroundColor = '#6F1517'; // Set background color
                    removeBtn.addEventListener('click', function() {
                        newFields.remove();
                    });

                    newFields.appendChild(removeBtn);
                    peopleFields.parentNode.appendChild(newFields);
                });
            }
        });
        $('#savepeopleBtn').on('click', function() {
            var peopledata = $('#peopleform').serialize(); // Serialize the form data

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: 'POST',
                url: '/admin/newpeople',
                data: peopledata, // Send the serialized form data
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
    </script>
    <script>
        var conn = new WebSocket('ws://127.0.0.1:8090/?token={{ auth()->user()->token }}');
        conn.onopen = function(e) {
            console.log("Connection established!");
        };
    </script>
@endsection
