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
    <table class="table mb-4 table-bordered" style="width: 100%; height: 300px;">
        <thead class="">
            <tr>
                <th class="text-dark" style="width: 10%; height: 50px;">Project name</th>
                <th class="text-dark" style="width: 10%; height: 50px;">Project Code</th>
                <th class="text-dark" style="width: 20%; height: 50px;">Project Details</th>
                <th class="text-dark" style="width: 10%; height: 50px;">Process</th>
                <th class="text-dark" style="width: 10%; height: 50px;">No of People Involved</th>
                <th class="text-dark" style="width: 15%; height: 50px;">Start Date & End Date</th>
                <th class="text-dark" style="width: 10%; height: 50px;">No. of days to complete the project</th>
                <th class="text-dark" style="width: 15%; height: 50px;">Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="width: 10%; height: 50px;"><a href="invoice.html" class="text-reset"
                        tabindex="-1">{{ $task->name }}</a></td>
                <td style="width: 10%; height: 50px;"><span class="text-secondary">{{ $task->project_code }}</span></td>
                <td style="width: 20%; height: 50px;">
                    {{ $task->project_details }}
                    <a href="#" class="mt-1 btn btn-sm link-success projectdetails"
                        data-project-id="{{ $task->id }}" data-bs-toggle="modal" data-bs-target="#modal-project">
                        See More
                    </a>
                </td>
                <td style="width: 10%; height: 50px;">{{ $task->status }}</td>

                <td style="width: 10%; height: 50px;">{{ $workersdata }}</td>
                <td style="width: 15%; height: 50px;"></td>
                <td style="width: 10%; height: 50px;"></td>
                <td style="width: 15%; height: 50px;" class="text-end">{{ $task->status }}</td>
            </tr>
        </tbody>

    </table>
@endforeach

<script>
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
</script>
