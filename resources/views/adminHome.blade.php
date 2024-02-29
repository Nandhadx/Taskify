@extends('layouts.afterlogin')
@section('content')
    @php
        $user = Auth::user();
        $allCount = \App\Models\Help::AllCount($user);
        $package = \App\Models\Help::premiumpackage($user);
        $ispremium = \App\Models\Help::isPremiumUser($user);
    @endphp
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <ul class="pagination ">
                    <li class="page-item page-prev">
                        <a href="#" class="btn btn-secondary btn-pill w-40" data-bs-toggle="modal"
                            data-bs-target="#modal-report" style="background-color: #6F1517">
                            Add Project
                        </a>
                    </li>
                    <li class="page-item page-next">
                        <a class="page-link" href="#">
                            <div class="page-item-subtitle" id="date">next</div>
                            <div class="page-item-title" id="time"></div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="page-body">
            <div class="container-xl">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="card card_rounded">
                            <div class="card-header mt-4">
                                <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a href="#tabs-home-7" class="nav-link card_rounded-top" data-bs-toggle="tab"
                                            aria-selected="false" role="tab" tabindex="-1">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-folders" width="24" height="24"
                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M9 4h3l2 2h5a2 2 0 0 1 2 2v7a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-9a2 2 0 0 1 2 -2" />
                                                <path d="M17 17v2a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-9a2 2 0 0 1 2 -2h2" />
                                            </svg>Folder</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a href="#tabs-profile-7" class="nav-link card_rounded-top" data-bs-toggle="tab"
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
                                            </svg>Team</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a href="#tabs-people-7" class="nav-link card_rounded-top" data-bs-toggle="tab"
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
                                            </svg>People</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body" style="height: 500px; overflow: hidden; overflow-y: scroll;">
                                <div class="tab-content">
                                    {{-- Folder --}}
                                    <div class="tab-pane" id="tabs-home-7" role="tabpanel">
                                        <a href="#" class="btn mb-2 w-100  btn-pill text-white" data-bs-toggle="modal"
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
                                            <div class="card m-2 card_rounded">
                                                <div class="card-header">
                                                    <a href="#" class="btn-action class=" btn dropdown-toggle
                                                        align-text-top" data-bs-boundary="viewport"
                                                        data-bs-toggle="dropdown">
                                                        <svg xmlns=" http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                            </path>
                                                            <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0">
                                                            </path>
                                                            <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0">
                                                            </path>
                                                            <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                    <span class="dropdown">
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item delete_folder" href="#"
                                                                data-folder-id="{{ $folder->id }}"
                                                                data-folder-name="{{ $folder->name }}">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    class="icon icon dropdown-item-icon" width="24"
                                                                    height="24" viewBox="0 0 24 24" stroke-width="1.5"
                                                                    stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
                                                                    <path d="M4 7l16 0" />
                                                                    <path d="M10 11l0 6" />
                                                                    <path d="M14 11l0 6" />
                                                                    <path
                                                                        d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                </svg>
                                                                Delete Folder
                                                            </a>
                                                            <a class="dropdown-item edit_folder" href="#"
                                                                data-folder-id="{{ $folder->id }}"
                                                                data-folder-name="{{ $folder->name }}">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    class="icon dropdown-item-icon" width="24"
                                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                                    stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                                    </path>
                                                                    <path
                                                                        d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1">
                                                                    </path>
                                                                    <path
                                                                        d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z">
                                                                    </path>
                                                                    <path d="M16 5l3 3"></path>
                                                                </svg>
                                                                Edit Folder
                                                            </a>
                                                        </div>
                                                    </span>
                                                    <h3 class="card-title card_title_small">{{ $folder->name }}</h3>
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
                                                        <a href="#" class="btn-action btn-action2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                                </path>
                                                                <path d="M6 15l6 -6l6 6"></path>
                                                            </svg>
                                                        </a>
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
                                                                    <div class="col-auto">
                                                                        @if ($project->status == 1)
                                                                            <span class="badge bg-orange"></span>
                                                                        @elseif($project->status == 2)
                                                                            <span class="badge bg-success"></span>
                                                                        @elseif($project->status == 0)
                                                                            <span class="badge bg-red"></span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col text-truncate">
                                                                        <a href="{{ route('admin.project.view', ['id' => $project->id]) }}"
                                                                            class="text-reset d-block">{{ $project->name }}</a>
                                                                        <div
                                                                            class="d-block text-secondary text-truncate mt-n1">
                                                                            {{ $project->project_details }}
                                                                        </div>
                                                                        <div
                                                                            class="d-block text-secondary text-truncate mt-n1">
                                                                            {{ $project->project_code }}
                                                                        </div>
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
                                        <a href="#" class="btn btn  mb-2 w-100 btn-pill text-white"
                                            data-bs-toggle="modal" data-bs-target="#modal-team-simple"
                                            style="background-color: #6F1517">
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
                                            <div class="card m-2 card_rounded">
                                                <div class="card-header">
                                                    <a href="#" class="btn-action class=" btn dropdown-toggle
                                                        align-text-top" data-bs-boundary="viewport"
                                                        data-bs-toggle="dropdown">
                                                        <svg xmlns=" http://www.w3.org/2000/svg" class="icon"
                                                            width="24" height="24" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                            </path>
                                                            <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0">
                                                            </path>
                                                            <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0">
                                                            </path>
                                                            <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0">
                                                            </path>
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
                                                    <h3 class="card-title card_title_small">{{ $team->name }}</h3>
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
                                                                                style="background-image: url(<?php echo env('APP_URL'); ?>/dist/img/demouser.jpg)"></span>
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
                                                                    </div>
                                                                    <div class="col-auto">
                                                                        <a href="#" class="list-group-item-actions">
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
                                        <a href="#" class="btn btn  mb-2 w-100 btn-pill text-white"
                                            data-bs-toggle="modal" data-bs-target="#modal-people-simple"
                                            style="background-color: #6F1517">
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
                                            <div class="card m-2 card_rounded">
                                                <div class="card-header">
                                                    <span class="avatar me-3"
                                                        style="background-image: url(<?php echo env('APP_URL'); ?>/dist/img/demouser.jpg)"></span>
                                                    <h3 class="card-title card_title_small">{{ $people->name }}</h3>
                                                    <div class="card-actions btn-actions">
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
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="row">
                            <div class="col-lg-7">
                                <div class="row row-deck row-cards">
                                    <div class="col-sm-6 col-lg-6">
                                        <div class="card card_rounded" id="ongoing-projects-card">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="subheader">OnHold Projects</div>
                                                </div>
                                                <div class="h1 mb-3" id="ongoing-projects-count"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-lg-6">
                                        <div class="card card_rounded" id="upcoming-projects-card">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="subheader">Ongoing Projects</div>
                                                </div>
                                                <div class="h1 mb-3" id="upcoming-projects-count"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row row-deck row-cards mt-1">
                                    <div class="col-sm-6 col-lg-6">
                                        <div class="card card_rounded" id="completed-projects-card">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="subheader">Completed Project</div>
                                                </div>
                                                <div class="h1 mb-3" id="completed-projects-count"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-lg-6">
                                        <div class="card card_rounded" id="total-projects-card">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="subheader">Total Projects</div>
                                                </div>
                                                <div class="h1 mb-3" id="total-projects-count"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <canvas id="monthlyProjectsChart" width="400" height="400"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-md-8">
                        <div class="row row-cards">
                            <div class="col-md-4">
                                <select class="form-select form-control-rounded" id="year" name="year">
                                    <option value="" selected disabled>Year</option>
                                    <!-- Generate options for years dynamically -->
                                    <?php
                                    for ($year = date('Y'); $year >= 2000; $year--) {
                                        echo "<option value='$year'>$year</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select class="form-select form-control-rounded" id="month" name="month">
                                    <option value="" selected disabled>Month</option>
                                    <!-- Generate options for months dynamically -->
                                    <?php
                                    for ($month = 1; $month <= 12; $month++) {
                                        echo "<option value='$month'>" . date('F', mktime(0, 0, 0, $month, 1)) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select class="form-select form-control-rounded" id="status" name="status">
                                    <option value="" selected disabled>Status</option>
                                    <option value="1">Completed</option>
                                    <option value="2">Ongoing</option>
                                    <option value="3">Start</option>
                                    <option value="0">Total</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="row row-cards">
                            <div class="col-md-2">
                                <a href="#" id="clearinputs" class="btn btn-pill text-white"
                                    style="background-color: #6F1517">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-recycle"
                                        width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5"
                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M12 17l-2 2l2 2" />
                                        <path d="M10 19h9a2 2 0 0 0 1.75 -2.75l-.55 -1" />
                                        <path d="M8.536 11l-.732 -2.732l-2.732 .732" />
                                        <path d="M7.804 8.268l-4.5 7.794a2 2 0 0 0 1.506 2.89l1.141 .024" />
                                        <path d="M15.464 11l2.732 .732l.732 -2.732" />
                                        <path d="M18.196 11.732l-4.5 -7.794a2 2 0 0 0 -3.256 -.14l-.591 .976" />
                                    </svg>
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="#" id="filterinputs" class="btn btn-pill text-white w-100"
                                    style="background-color: #6F1517">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="icon icon-tabler icon-tabler-adjustments" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M4 10a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                        <path d="M6 4v4" />
                                        <path d="M6 12v8" />
                                        <path d="M10 16a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                        <path d="M12 4v10" />
                                        <path d="M12 18v2" />
                                        <path d="M16 7a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                        <path d="M18 4v1" />
                                        <path d="M18 9v11" />
                                    </svg>
                                    Filter
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('getfilter') }}" class="btn btn-pill text-white"
                                    style="background-color: #6F1517">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clear-all"
                                        width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M8 6h12" />
                                        <path d="M6 12h12" />
                                        <path d="M4 18h12" />
                                    </svg>
                                    See All
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div id="preloader" class="p-5" style="display: none;">
                            <div class='timeline-item'
                                style='background: #fff; border: 1px solid; border-color: #e5e6e9 #dfe0e4 #d0d1d5; padding: 15px; margin: 0 auto; max-width: 1200px;'>
                                <div class='animated-background'
                                    style='animation-duration: 1s; animation-fill-mode: forwards; animation-iteration-count: infinite; animation-name: placeHolderShimmer; animation-timing-function: linear; background: #f6f7f8; background: linear-gradient(to right, #eeeeee 8%, #dddddd 18%, #eeeeee 33%); background-size: 800px 104px; height: 140px; position: relative;'>
                                    <div class='background-masker title'
                                        style='background: #fff; position: absolute; height: 5px; width: 100%; top: 10px;'>
                                    </div>
                                    <div class='background-masker title-w'
                                        style='background: #fff; position: absolute; height: 15px; right: 55px; width: 300px;'>
                                    </div>
                                    <div class='background-masker sub-title-w'
                                        style='background: #fff; position: absolute; height: 5px; right: 55px; width: 330px; top: 15px;'>
                                    </div>
                                    <div class='background-masker row1'
                                        style='background: #fff; position: absolute; height: 10px; width: 100%; top: 20px;'>
                                    </div>
                                    <div class='background-masker row2'
                                        style='background: #fff; position: absolute; height: 5px; width: 100%; top: 40px;'>
                                    </div>
                                    <div class='background-masker row3'
                                        style='background: #fff; position: absolute; height: 5px; width: 100%; top: 60px;'>
                                    </div>
                                    <div class='background-masker row4'
                                        style='background: #fff; position: absolute; height: 5px; width: 100%; top: 80px;'>
                                    </div>
                                    <div class='background-masker row5'
                                        style='background: #fff; position: absolute; height: 5px; width: 100%; top: 100px;'>
                                    </div>
                                    <div class='background-masker row6'
                                        style='background: #fff; position: absolute; height: 5px; width: 100%; top: 120px;'>
                                    </div>
                                    <div class='background-masker col1'
                                        style='background: #fff; position: absolute; width: 5px; height: 110px; top: 30px; left: 40px;'>
                                    </div>
                                    <div class='background-masker col2'
                                        style='background: #fff; position: absolute; width: 5px; height: 110px; top: 30px; left: 140px;'>
                                    </div>
                                    <div class='background-masker col3'
                                        style='background: #fff; position: absolute; width: 5px; height: 110px; top: 30px; left: 240px;'>
                                    </div>
                                    <div class='background-masker col4'
                                        style='background: #fff; position: absolute; width: 5px; height: 110px; top: 30px; left: 340px;'>
                                    </div>
                                    <div class='background-masker col5'
                                        style='background: #fff; position: absolute; width: 5px; height: 110px; top: 30px; left: 440px;'>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive" id="projectTableContainer">
                            <div class='timeline-item m-5'
                                style='background: #fff; border: 1px solid; border-color: #e5e6e9 #dfe0e4 #d0d1d5; padding: 15px; margin: 0 auto; max-width: 1200px;'>
                                <div class='animated-background'
                                    style='animation-duration: 1s; animation-fill-mode: forwards; animation-iteration-count: infinite; animation-name: placeHolderShimmer; animation-timing-function: linear; background: #f6f7f8; background: linear-gradient(to right, #eeeeee 8%, #dddddd 18%, #eeeeee 33%); background-size: 800px 104px; height: 140px; position: relative;'>
                                    <div class='background-masker title'
                                        style='background: #fff; position: absolute; height: 5px; width: 100%; top: 10px;'>
                                    </div>
                                    <div class='background-masker title-w'
                                        style='background: #fff; position: absolute; height: 15px; right: 55px; width: 300px;'>
                                    </div>
                                    <div class='background-masker sub-title-w'
                                        style='background: #fff; position: absolute; height: 5px; right: 55px; width: 330px; top: 15px;'>
                                    </div>
                                    <div class='background-masker row1'
                                        style='background: #fff; position: absolute; height: 10px; width: 100%; top: 20px;'>
                                    </div>
                                    <div class='background-masker row2'
                                        style='background: #fff; position: absolute; height: 5px; width: 100%; top: 40px;'>
                                    </div>
                                    <div class='background-masker row3'
                                        style='background: #fff; position: absolute; height: 5px; width: 100%; top: 60px;'>
                                    </div>
                                    <div class='background-masker row4'
                                        style='background: #fff; position: absolute; height: 5px; width: 100%; top: 80px;'>
                                    </div>
                                    <div class='background-masker row5'
                                        style='background: #fff; position: absolute; height: 5px; width: 100%; top: 100px;'>
                                    </div>
                                    <div class='background-masker row6'
                                        style='background: #fff; position: absolute; height: 5px; width: 100%; top: 120px;'>
                                    </div>
                                    <div class='background-masker col1'
                                        style='background: #fff; position: absolute; width: 5px; height: 110px; top: 30px; left: 40px;'>
                                    </div>
                                    <div class='background-masker col2'
                                        style='background: #fff; position: absolute; width: 5px; height: 110px; top: 30px; left: 140px;'>
                                    </div>
                                    <div class='background-masker col3'
                                        style='background: #fff; position: absolute; width: 5px; height: 110px; top: 30px; left: 240px;'>
                                    </div>
                                    <div class='background-masker col4'
                                        style='background: #fff; position: absolute; width: 5px; height: 110px; top: 30px; left: 340px;'>
                                    </div>
                                    <div class='background-masker col5'
                                        style='background: #fff; position: absolute; width: 5px; height: 110px; top: 30px; left: 440px;'>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex align-items-center" id="paginationContainer">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Start  Models --}}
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
    @php
    var_dump($allCount['projectCount']);
    var_dump($package);
    @endphp
    <div class="modal modal-blur fade" id="modal-report" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            @if ($ispremium && $package && $allCount['projectCount'] <= $package->project_count)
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
                                    <div class="btn btn-primary add-worker-button">Add Worker</div>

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
            <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Update a Plan</h3>
                </div>
                <div class="card-body">This is a wider card with supporting text below as a natural lead-in to additional content. This card has even longer content than the first to show that equal height action.</div>
                <div class="card-footer">
                  Last updated 3 mins ago
                </div>
              </div>
            @endif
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
                    <button type="button" class="btn text-white" style="background-color: #6F1517"
                        id="addMoreFields">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-plus"
                            width="100" height="100" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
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
                                <input type="text" class="form-control" name="usernames[]"
                                    placeholder="Username">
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
    <div class="modal modal-blur fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
            <div class="modal-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-status bg-danger"></div>
                <div class="modal-body text-center py-4">
                    <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24"
                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M12 9v4"></path>
                        <path
                            d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z">
                        </path>
                        <path d="M12 16h.01"></path>
                    </svg>
                    <h3>Are you sure?</h3>
                    <div class="text-secondary">Do you really want to remove 84 files? What you've done cannot be undone.
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="w-100">
                        <div class="row">
                            <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                                    Cancel
                                </a></div>
                            <div class="col"><a href="#" class="btn btn-danger w-100"
                                    data-bs-dismiss="modal">
                                    Delete
                                </a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Folder Modal -->
    <div class="modal fade" id="editFolderModal" tabindex="-1" role="dialog"
        aria-labelledby="editFolderModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editFolderModalLabel">Edit Folder</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editFolderForm">
                    <div class="modal-body">
                        <input type="hidden" id="folder_id" name="folder_id">
                        <div class="form-group">
                            <label for="folder_name">Folder Name</label>
                            <input type="text" class="form-control" id="folder_name" name="folder_name">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
        $(document).on('click', '.add-worker-button', function(event) {
            event.preventDefault();
            addWorker();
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

        let projectWorkerForms = {};

        function addWorker() {
            var clonedForm = document.querySelector('.worker-form').cloneNode(true);
            clonedForm.classList.remove('worker-form');
            clonedForm.style.display = 'block';
            var newID = 'worker-form-' + Math.random().toString(36).substr(2, 9);
            clonedForm.id = newID;
            if (!projectWorkerForms[projectName]) {
                projectWorkerForms[projectName] = [];
            }
            projectWorkerForms[projectName].push(newID);
            document.getElementById('workerFormsContainer').appendChild(clonedForm);
            updateRemoveButtonVisibility();
        }

        function removeWorker() {
            const forms = projectWorkerForms[projectName];
            if (forms && forms.length > 0) {
                const removedFormID = forms.pop();
                const removedForm = document.getElementById(removedFormID);
                if (removedForm) {
                    removedForm.remove();
                }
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
            const stepOneNextButton = document.querySelector('.step-one-next');
            const workerNextButtons = document.querySelectorAll('.worker-next');

            stepOneNextButton.addEventListener('click', function(event) {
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
                    nextStep();
                }
            });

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
                        nextStep();
                    }
                });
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
                if (currentStep === 1) {
                    submitForm();
                }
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
            $('#clearinputs').click(function(e) {
                e.preventDefault();
                $('#year').val('');
                $('#month').val('');
                $('#status').val('');
                loadProjects();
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
                    removeBtn.style.backgroundColor = '#6F1517';
                    removeBtn.addEventListener('click', function() {
                        newFields.remove();
                    });

                    newFields.appendChild(removeBtn);
                    peopleFields.parentNode.appendChild(newFields);
                });
            }
        });
        $('#savepeopleBtn').on('click', function() {
            var peopledata = $('#peopleform').serialize();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: 'POST',
                url: '/admin/newpeople',
                data: peopledata,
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

        function loadChartData() {
            $('.preloader-wrapper').show();
            $.ajax({
                url: '/admin/monthly-completed-projects',
                type: 'GET',
                success: function(data) {
                    $('.preloader-wrapper').hide();
                    renderChart(data);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        function renderChart(data) {
            var ctx = document.getElementById('monthlyProjectsChart').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.months,
                    datasets: [{
                        label: 'Completed Projects',
                        data: data.completedProjects,
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        $(document).ready(function() {
            loadChartData();
        });

        function updateDateTime() {
            var currentTime = new Date();
            var date = currentTime.toLocaleDateString(undefined, {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            var time = currentTime.toLocaleTimeString(undefined, {
                hour: 'numeric',
                minute: 'numeric',
                second: 'numeric'
            });
            document.getElementById("date").textContent = date;
            document.getElementById("time").textContent = time;
        }
        setInterval(updateDateTime, 1000);
        updateDateTime();

        $(document).ready(function() {

            $('#ongoing-projects-count, #upcoming-projects-count, #completed-projects-count, #total-projects-count')
                .html(
                    '<div class="progress" style="display: inline-block; width: 100px;"><div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%; background-color: #6F1517!important;"></div></div>'
                );
            $.ajax({
                url: "/admin/project-counts",
                type: 'GET',
                success: function(response) {
                    $('#ongoing-projects-count').text(response.ongoing_projects_count);
                    $('#upcoming-projects-count').text(response.upcoming_projects_count);
                    $('#completed-projects-count').text(response.completed_projects_count);
                    $('#total-projects-count').text(response.total_projects_count);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
            $('#filterinputs').on('click', function(e) {
                e.preventDefault();
                var year = $('#year').val();
                var month = $('#month').val();
                var status = $('#status').val();
                $('#preloader').show();

                $.ajax({
                    url: '{{ route('admin.getProjectsfilter') }}',
                    method: 'GET',
                    data: {
                        year: year,
                        month: month,
                        status: status
                    },
                    success: function(response) {
                        $('#projectTableContainer').html(response.table);
                        $('#paginationContainer').html(response.pagination);
                    },
                    error: function(error) {
                        console.error('Error filtering data:', error);
                    },
                    complete: function() {
                        $('#preloader').hide();
                    }
                });
            });
        });
        $('.delete_folder').click(function(e) {
            e.preventDefault();
            var folderId = $(this).data('folder-id');
            var folderName = $(this).data('folder-name');
            var confirmModal = $('#confirmDeleteModal');
            confirmModal.modal('show');
            confirmModal.find('.modal-body').html(
                '<svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M12 9v4"></path><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"></path><path d="M12 16h.01"></path></svg><h3>Are you sure?</h3><div class="text-secondary">Do you really want to remove the folder "' +
                folderName + '"? What you\'ve done cannot be undone.</div>');
            confirmModal.find('.btn-danger').click(function() {
                $.ajax({
                    url: '/admin/delete-folder/' + folderId,
                    type: 'get',
                    success: function(response) {
                        $('.delete_folder[data-folder-id="' + folderId + '"]').closest('.card')
                            .remove();
                        confirmModal.modal('hide');
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
        $('.edit_folder').click(function(e) {
            e.preventDefault();
            var folderId = $(this).data('folder-id');
            var folderName = $(this).data('folder-name');
            $('#editFolderModal').modal('show');
            $('#editFolderModal').find('#folder_id').val(folderId);
            $('#editFolderModal').find('#folder_name').val(folderName);
        });

        $('#editFolderForm').submit(function(e) {
            e.preventDefault();
            var folderId = $('#folder_id').val();
            var folderName = $('#folder_name').val();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '/admin/update-folder/' + folderId,
                type: 'post',
                data: {
                    name: folderName
                },
                success: function(response) {
                    $('.edit_folder[data-folder-id="' + folderId + '"]').data('folder-name',
                        folderName);
                    $('.edit_folder[data-folder-id="' + folderId + '"]').attr('data-folder-name',
                        folderName);
                    $('#editFolderModal').modal('hide');
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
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
