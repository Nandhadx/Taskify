@if ($tasks->isEmpty())

    <div class="table-responsive mt-5" id="pcompleted" style="background-color: #fff;">
        <table class="table mb-4 table-bordered" style="width: 100%; height: 200px;">
            <thead>
                <tr>
                    <th class="text-white" style="width: 10%; height: 50px; background-color: #6F1517;">Project name</th>
                    <th class="text-white" style="width: 10%; height: 50px; background-color: #6F1517;">Project Code</th>
                    <th class="text-white" style="width: 20%; height: 50px; background-color: #6F1517;">Project Details
                    </th>
                    <th class="text-white" style="width: 10%; height: 50px; background-color: #6F1517;">Process</th>
                    <th class="text-white" style="width: 10%; height: 50px; background-color: #6F1517;">No of People
                        Involved</th>
                    <th class="text-white" style="width: 15%; height: 50px; background-color: #6F1517;">Start Date & End
                        Date</th>
                    <th class="text-white" style="width: 10%; height: 50px; background-color: #6F1517;">No. of days to
                        complete the project</th>
                    <th class="text-white" style="width: 15%; height: 50px; background-color: #6F1517;">Status</th>
                </tr>
            </thead>
            <tbody class="text-dark">
                <td colspan="10">
                    <div class="text-center mt-5">
                        <p class="mt-3">No records found.</p>
                    </div>
                </td>
            </tbody>
        </table>
    </div>
@else
    @foreach ($tasks as $task)
        @php
            $admin = Auth::user();
            $projectWorker = new \App\Models\ProjectWorker();
            $workersdata = $projectWorker->workers($task->id, $admin->id);
        @endphp
        <style>
            .table-bordered {
                border: 1px solid #dee2e6;
            }

            .table-bordered th,
            .table-bordered td {
                border: 1px solid #dee2e6;
            }

            .table-bordered thead th,
            .table-bordered thead td {
                border-bottom-width: 2px;
            }
        </style>
        <div class="table-responsive mt-5" id="pcompleted" style="background-color: #fff;">
            <table class="table mb-4 table-bordered" style="width: 100%; height: 200px;">
                <thead>
                    <tr>
                        <th class="text-white" style="width: 10%; height: 50px; background-color: #6F1517;">Project name
                        </th>
                        <th class="text-white" style="width: 10%; height: 50px; background-color: #6F1517;">Project Code
                        </th>
                        <th class="text-white" style="width: 20%; height: 50px; background-color: #6F1517;">Project
                            Details
                        </th>
                        <th class="text-white" style="width: 10%; height: 50px; background-color: #6F1517;">Process</th>
                        <th class="text-white" style="width: 10%; height: 50px; background-color: #6F1517;">No of People
                            Involved</th>
                        <th class="text-white" style="width: 15%; height: 50px; background-color: #6F1517;">Start Date &
                            End
                            Date</th>
                        <th class="text-white" style="width: 10%; height: 50px; background-color: #6F1517;">No. of days
                            to
                            complete the project</th>
                        <th class="text-white" style="width: 15%; height: 50px; background-color: #6F1517;">Status</th>
                    </tr>
                </thead>
                <tbody class="text-white">
                    <tr>
                        <td style="width: 10%; height: 50px;"><a href="invoice.html" class="text-dark "
                                tabindex="-1">{{ $task->name }}</a></td>
                        <td style="width: 10%; height: 50px;"><span class="text-dark">{{ $task->project_code }}</span>
                        </td>
                        <td style="width: 20%; height: 50px;" class="text-dark">
                            {{ $task->project_details }}
                            <a href="#" class="mt-1 btn btn-sm link-success projectdetails"
                                data-project-id="{{ $task->id }}" data-bs-toggle="modal"
                                data-bs-target="#modal-project">
                                See More
                            </a>
                            <div class="list-group list-group-flush"
                                style="height: 150px; overflow: hidden; overflow-y: scroll;">
                                @php
                                    $files = \App\Models\Projectfiles::getAttachmentsByAdminAndProject($admin->id, $task->id);
                                @endphp
                                @foreach ($files as $file)
                                    <a href="/storage/project_attachments/{{ $file['project_attachment'] }}"
                                        class="list-group-item list-group-item-action text-dark">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="icon icon-tabler icon-tabler-pinned-filled" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M16 3a1 1 0 0 1 .117 1.993l-.117 .007v4.764l1.894 3.789a1 1 0 0 1 .1 .331l.006 .116v2a1 1 0 0 1 -.883 .993l-.117 .007h-4v4a1 1 0 0 1 -1.993 .117l-.007 -.117v-4h-4a1 1 0 0 1 -.993 -.883l-.007 -.117v-2a1 1 0 0 1 .06 -.34l.046 -.107l1.894 -3.791v-4.762a1 1 0 0 1 -.117 -1.993l.117 -.007h8z"
                                                stroke-width="0" fill="currentColor" />
                                        </svg> File {{ $loop->iteration }}
                                    </a>
                                @endforeach
                            </div>
                            <div>
                            </div>
                        </td>
                        <td style="width: 10%; height: 50px;">{{ $task->status }}<a
                                href="{{ route('admin.groupchat', ['id' => $task->id]) }}"
                                class="btn btn-pill btn-sm text-white" style="background-color: #6F1517">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-messages"
                                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M21 14l-3 -3h-7a1 1 0 0 1 -1 -1v-6a1 1 0 0 1 1 -1h9a1 1 0 0 1 1 1v10" />
                                    <path d="M14 15v2a1 1 0 0 1 -1 1h-7l-3 3v-10a1 1 0 0 1 1 -1h2" />
                                </svg>
                                Chat Now
                            </a></td>
                        <td style="width: 10%; height: 50px;">
                            <div class="list-group list-group-flush">
                                @foreach ($workersdata as $worker)
                                    <div class="list-group-item">
                                        <div class="row align-items-center">
                                            <div class="col text-dark">
                                                <a href="#"
                                                    class="text-dark d-block">{{ \App\Models\User::getUserNameById($worker['user_id']) }}</a>
                                                <div class="d-block text-secondary text-truncate mt-n1">
                                                    <span
                                                        class="badge @if ($worker['Accept'] == 1) bg-lime text-lime-fg @elseif ($worker['Accept'] == 2) bg-yellow text-yellow-fg @else bg-red text-red-fg @endif">
                                                        @if ($worker['Accept'] == 1)
                                                            Accept
                                                        @elseif ($worker['Accept'] == 2)
                                                            Pending
                                                        @else
                                                            Rejected
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </td>
                        <td style="width: 15%; height: 50px;">
                            <p class="text-dark"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="icon icon-tabler icon-tabler-calendar-event" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                    <path d="M16 3l0 4" />
                                    <path d="M8 3l0 4" />
                                    <path d="M4 11l16 0" />
                                    <path d="M8 15h2v2h-2z" />
                                </svg> Start Date :</p>
                            <p class="text-dark">
                                {{ \Carbon\Carbon::parse($task->project_start_date)->format('M j, Y') }}
                            </p>
                            <p class="text-dark"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="icon icon-tabler icon-tabler-calendar-event" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                    <path d="M16 3l0 4" />
                                    <path d="M8 3l0 4" />
                                    <path d="M4 11l16 0" />
                                    <path d="M8 15h2v2h-2z" />
                                </svg> End Date :</p>
                            <p>{{ \Carbon\Carbon::parse($task->project_due_date)->format('M j, Y') }}</p>
                        </td>
                        <td class="text-dark" style="width: 10%; height: 50px;">
                            @php
                                $startDate = \Carbon\Carbon::parse($task->project_start_date);
                                $endDate = \Carbon\Carbon::parse($task->project_due_date);
                                $difference = $startDate->diffInDays($endDate);
                            @endphp
                            {{ $difference }} days <svg xmlns="http://www.w3.org/2000/svg"
                                class="icon icon-tabler icon-tabler-brand-days-counter" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M20.779 10.007a9 9 0 1 0 -10.77 10.772" />
                                <path d="M13 21h8v-7" />
                                <path d="M12 8v4l3 3" />
                            </svg>
                        </td>
                        <td
                            style="width: 15%; height: 50px; text-align: center;
                    @if ($task->status == 0) background-color: #ff0000; @elseif ($task->status == 1) background-color: #00ff00; @else background-color: #0000ff; @endif">
                            @if ($task->status == 0)
                                On Hold
                            @elseif ($task->status == 1)
                                OnGoing
                            @else
                                Completed
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endforeach
@endif
<div class="modal modal-blur fade" id="modal-chat" tabindex="-1" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body renderchatpage p-0 m-0">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Save changes</button>
            </div>
        </div>
    </div>
</div>
<script>
    $('.projectdetails').on('click', function() {
        var projectId = $(this).data('project-id');
        $.ajax({
            url: '/admin/get-project-details/' + projectId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                $('#modal-project-title').text('Project Details for ' + data.projectName);

                var projectDetailsHtml = '<div class="list-group list-group-flush">';
                projectDetailsHtml +=
                    '<a href="#" class="list-group-item list-group-item-action">' +
                    'Project Name: ' + data.projectName + '</a>';
                projectDetailsHtml +=
                    '<a href="#" class="list-group-item list-group-item-action">' +
                    'Project Code: ' + data.project_code + '</a>';
                projectDetailsHtml +=
                    '<a href="#" class="list-group-item list-group-item-action">' +
                    'Project Location: ' + data.project_location + '</a>';
                projectDetailsHtml +=
                    '<a href="#" class="list-group-item list-group-item-action">' +
                    'Project Cost: ' + data.project_cost + '</a>';
                projectDetailsHtml +=
                    '<a href="#" class="list-group-item list-group-item-action">' +
                    'Client Name: ' + data.client_name + '</a>';
                projectDetailsHtml +=
                    '<a href="#" class="list-group-item list-group-item-action">' +
                    'Due Date: ' + data.project_due_date + '</a>';

                projectDetailsHtml += '</div>';
                $('#modal-project-body').html(projectDetailsHtml);
                $('#modal-project').modal('show');
            },
            error: function(error) {
                console.error('Error fetching project details:', error);
            }
        });
    });
</script>
