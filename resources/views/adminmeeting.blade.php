@extends('layouts.afterlogin')
@section('content')
    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">

            <div class="container-xl">
                <a href="{{ route('admin.home') }}" class="btn btn-secondary btn-pill m-2" style="background-color: #6F1517">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-chevron-left" width="24"
                        height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M15 6l-6 6l6 6" />
                    </svg>Back
                </a>
                <div class="row g-2 align-items-center">
                    <div class="col">
                    </div>
                </div>
            </div>
        </div>
        <div class="page-wrapper">
            <!-- Page header -->
            <div class="page-header d-print-none">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <h2 class="page-title">
                                Meeting
                            </h2>
                        </div>
                        <!-- Page title actions -->
                        <div class="col-auto ms-auto d-print-none">
                            <a href="#" style="background-color: #6F1517" class="btn text-white"
                                data-bs-toggle="modal" data-bs-target="#modal-large">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-due"
                                    width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                    <path d="M16 3v4" />
                                    <path d="M8 3v4" />
                                    <path d="M4 11h16" />
                                    <path d="M12 16m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                </svg>
                                Add New Meeting
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Page body -->
            <div class="page-body">
                <div class="container-xl">
                    <div class="row g-4">
                        <div class="col-md-3">
                            <form action="./" method="get" autocomplete="off" novalidate="" class="sticky-top">
                                <div class="form-label">Filter Meetings</div>
                                <div class="mb-4">
                                    <select class="form-select" id="meetingType" name="meetingType">
                                        <option value="#">Select Meeting</option>
                                        <option value="project">Project Meeting</option>
                                        <option value="team">Team Meeting</option>
                                        <option value="visitor">Visitor/Guest Meeting</option>
                                    </select>
                                </div>
                                <div class="mt-5">
                                    <button class="btn btn-dark w-20">Reset to defaults</button>
                                    <button class="btn btn-rss w-20">Confirm changes</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-9">
                            <div class="row row-cards">
                                <div class="space-y">
                                    @foreach ($Meetings as $Meeting)
                                        <div class="card">
                                            <div class="row g-0">
                                                <div class="col-auto">
                                                    <div class="card-body">
                                                        <div class="avatar avatar-md"
                                                            style="background-image: url(./static/jobs/job-1.jpg)"></div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="card-body ps-0">
                                                        <div class="row">
                                                            <div class="col">
                                                                <h3 class="mb-0"><a
                                                                        href="#">{{ $Meeting->meeting_name }}</a>
                                                                </h3>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md">
                                                                <div
                                                                    class="mt-3 list-inline list-inline-dots mb-0 text-secondary d-sm-block d-none">
                                                                    <div class="list-inline-item">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="icon icon-inline" width="24"
                                                                            height="24" viewBox="0 0 24 24"
                                                                            stroke-width="1.5" stroke="currentColor"
                                                                            fill="none" stroke-linecap="round"
                                                                            stroke-linejoin="round">
                                                                            <path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none" />
                                                                            <path
                                                                                d="M11.795 21h-6.795a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4" />
                                                                            <path d="M18 14v4h4" />
                                                                            <path
                                                                                d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                                            <path d="M15 3v4" />
                                                                            <path d="M7 3v4" />
                                                                            <path d="M3 11h16" />
                                                                        </svg>
                                                                        Start Time :
                                                                        {{ \Carbon\Carbon::parse($Meeting->meeting_start_time)->format('h:i A') }}
                                                                    </div>
                                                                    <div class="list-inline-item">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="icon icon-inline" width="24"
                                                                            height="24" viewBox="0 0 24 24"
                                                                            stroke-width="1.5" stroke="currentColor"
                                                                            fill="none" stroke-linecap="round"
                                                                            stroke-linejoin="round">
                                                                            <path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none" />
                                                                            <path
                                                                                d="M11.795 21h-6.795a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4" />
                                                                            <path d="M18 14v4h4" />
                                                                            <path
                                                                                d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                                            <path d="M15 3v4" />
                                                                            <path d="M7 3v4" />
                                                                            <path d="M3 11h16" />
                                                                        </svg>
                                                                        End Time
                                                                        :{{ \Carbon\Carbon::parse($Meeting->meeting_end_time)->format('h:i A') }}
                                                                    </div>
                                                                    <div class="list-inline-item">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="icon icon-inline" width="24"
                                                                            height="24" viewBox="0 0 24 24"
                                                                            stroke-width="1.5" stroke="currentColor"
                                                                            fill="none" stroke-linecap="round"
                                                                            stroke-linejoin="round">
                                                                            <path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none" />
                                                                            <path
                                                                                d="M11.795 21h-6.795a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4" />
                                                                            <path d="M18 14v4h4" />
                                                                            <path
                                                                                d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                                            <path d="M15 3v4" />
                                                                            <path d="M7 3v4" />
                                                                            <path d="M3 11h16" />
                                                                        </svg>
                                                                        Date
                                                                        :{{ \Carbon\Carbon::parse($Meeting->meeting_date)->format('Y-m-d') }}
                                                                    </div>
                                                                </div>
                                                                <div
                                                                    class="mt-3 list mb-0 text-secondary d-block d-sm-none">
                                                                    <div class="list-item">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="icon icon-inline" width="24"
                                                                            height="24" viewBox="0 0 24 24"
                                                                            stroke-width="1.5" stroke="currentColor"
                                                                            fill="none" stroke-linecap="round"
                                                                            stroke-linejoin="round">
                                                                            <path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none" />
                                                                            <path
                                                                                d="M11.795 21h-6.795a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4" />
                                                                            <path d="M18 14v4h4" />
                                                                            <path
                                                                                d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                                            <path d="M15 3v4" />
                                                                            <path d="M7 3v4" />
                                                                            <path d="M3 11h16" />
                                                                        </svg>
                                                                        Start Time :
                                                                        {{ \Carbon\Carbon::parse($Meeting->meeting_start_time)->format('h:i A') }}
                                                                    </div>
                                                                    <div class="list-item">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="icon icon-inline" width="24"
                                                                            height="24" viewBox="0 0 24 24"
                                                                            stroke-width="1.5" stroke="currentColor"
                                                                            fill="none" stroke-linecap="round"
                                                                            stroke-linejoin="round">
                                                                            <path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none" />
                                                                            <path
                                                                                d="M11.795 21h-6.795a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4" />
                                                                            <path d="M18 14v4h4" />
                                                                            <path
                                                                                d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                                            <path d="M15 3v4" />
                                                                            <path d="M7 3v4" />
                                                                            <path d="M3 11h16" />
                                                                        </svg>
                                                                        End Time :
                                                                        {{ \Carbon\Carbon::parse($Meeting->meeting_end_time)->format('h:i A') }}
                                                                    </div>
                                                                    <div class="list-item">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="icon icon-inline" width="24"
                                                                            height="24" viewBox="0 0 24 24"
                                                                            stroke-width="1.5" stroke="currentColor"
                                                                            fill="none" stroke-linecap="round"
                                                                            stroke-linejoin="round">
                                                                            <path stroke="none" d="M0 0h24v24H0z"
                                                                                fill="none" />
                                                                            <path
                                                                                d="M11.795 21h-6.795a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4" />
                                                                            <path d="M18 14v4h4" />
                                                                            <path
                                                                                d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                                            <path d="M15 3v4" />
                                                                            <path d="M7 3v4" />
                                                                            <path d="M3 11h16" />
                                                                        </svg>
                                                                        Date :
                                                                        {{ \Carbon\Carbon::parse($Meeting->meeting_date)->format('Y-m-d') }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-auto">
                                                                <div class="mt-3 badges">
                                                                    @if (!empty($Meeting->team))
                                                                        <div class="badge badge-outline text-secondary fw-normal badge-pill">{{ $Meeting->team->name }}</div>
                                                                    @endif
                                                                    @if (!empty($Meeting->project))
                                                                        <div class="badge badge-outline text-secondary fw-normal badge-pill">{{ $Meeting->project->name }}</div>
                                                                    @endif
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div>
                                    {{ $Meetings->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal modal-blur fade" id="modal-large" tabindex="-1" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Meetings</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="status"></div>
                        <form method="POST" action="{{ route('admin.meetingpost') }}" class="row g-3" id="meetingForm">
                            @csrf
                            <div class="col-6">
                                <label for="meeting_name" class="form-label required">Meeting Name</label>
                                <input type="text" class="form-control" id="meeting_name" name="meeting_name"
                                    placeholder="Meeting Name">
                                <small class="form-hint">Enter the name of the meeting.</small>
                            </div>
                            <div class="col-6">
                                <label for="meeting_date" class="form-label required">Meeting Date</label>
                                <input type="date" class="form-control" id="meeting_date" name="meeting_date">
                                <small class="form-hint">Select the date of the meeting.</small>
                            </div>
                            <div class="col-6">
                                <label for="meeting_start_time" class="form-label required">Start Time</label>
                                <input type="time" class="form-control" id="meeting_start_time"
                                    name="meeting_start_time">
                                <small class="form-hint">Enter the start time of the meeting.</small>
                            </div>
                            <div class="col-6">
                                <label for="meeting_end_time" class="form-label required">End Time</label>
                                <input type="time" class="form-control" id="meeting_end_time"
                                    name="meeting_end_time">
                                <small class="form-hint">Enter the end time of the meeting.</small>
                            </div>
                            <div class="col-6" id="teamDropdown">
                                <label for="team_id" class="form-label required">Team</label>
                                <select class="form-select" id="team_id" name="team_id">
                                    <option value="">Select Team</option>
                                    @foreach ($Teams as $team)
                                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                                    @endforeach
                                </select>
                                <small class="form-hint">Select the team for the meeting.</small>
                            </div>
                            <div class="col-6" id="projectDropdown">
                                <label for="project_id" class="form-label required">Project</label>
                                <select class="form-select" id="project_id" name="project_id">
                                    <option value="">Select Project</option>
                                    @foreach ($Projects as $project)
                                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                </select>
                                <small class="form-hint">Select the Project for the meeting.</small>
                            </div>
                            <div class="col-12">
                                <button type="button" id="submitBtn" class="btn text-white mb-3"
                                    style="background-color: #6F1517">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script>
            $(document).ready(function() {
                $('#submitBtn').click(function() {
                    $.ajax({
                        url: $('#meetingForm').attr('action'),
                        type: 'POST',
                        data: $('#meetingForm').serialize(),
                        success: function(response) {
                            console.log(response);
                            $('#status').html('<div class="alert alert-success" role="alert">' +
                                response.message + '</div>');
                            $('#meetingForm')[0].reset();
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON.message;
                            console.error(errorMessage);
                            $('#status').html(
                                '<div class="alert alert-danger" role="alert">Error: ' +
                                errorMessage + '</div>');
                        }
                    });
                });
            });
        </script>
    @endsection
