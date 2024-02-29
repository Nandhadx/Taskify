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
                                    <!-- Visitor Add Form -->
                                    <form id="addVisitorForm" action="{{ route('visitor.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" class="form-control" id="name" name="name" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="designation" class="form-label">Designation</label>
                                            <input type="text" class="form-control" id="designation" name="designation" value="Visitor">
                                        </div>
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Phone</label>
                                            <input type="tel" class="form-control" id="phone" name="phone">
                                        </div>
                                        <button type="submit" class="btn btn-pill" style="background-color: #6F1517; color:#ffffff">Add Visitor</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col d-flex flex-column ">
                            <!-- Table of Visitors -->
                            <table id="visitorsTable" class="table">
                                <thead>
                                    <tr>
                                        <th>User Image</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Designation</th>
                                        <th>Phone</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be dynamically populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#addVisitorForm').submit(function(e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(response) {
                $('#name').val('');
                $('#email').val('');
                $('#designation').val('');
                $('#phone').val('');
                var userImage = response.user_image ? response.user_image : '{{ env("APP_URL") }}/dist/img/demouser.jpg';
                $('#visitorsTable tbody').append('<tr><td><img src="' + userImage + '" alt="User Image"style="width: 50px;border-radius: 10px;"></td><td>' + response.name + '</td><td>' + response.email + '</td><td>' + response.designation + '</td><td>' + response.phone + '</td><td><button class="btn btn-danger btn-sm deleteVisitorBtn" data-id="' + response.id + '">Delete</button></td></tr>');
            },
            error: function(xhr, status, error) {
                var err = JSON.parse(xhr.responseText);
                alert(err.errors.email[0]);
            }
        });
    });

    // Function to load visitors data initially
    function loadVisitors() {
        $.ajax({
            type: 'GET',
            url: '{{ route("visitor.index") }}',
            success: function(response) {
                // Populate the table with visitors data
                response.forEach(function(visitor) {
                    var userImage = visitor.user_image ? visitor.user_image : '{{ env("APP_URL") }}/dist/img/demouser.jpg';
                    $('#visitorsTable tbody').append('<tr><td><img src="' + userImage + '" alt="User Image"style="width: 50px;border-radius: 10px;"></td><td>' + visitor.name + '</td><td>' + visitor.email + '</td><td>' + visitor.Designation + '</td><td>' + visitor.phone + '</td><td><button class="btn btn-danger btn-sm deleteVisitorBtn" data-id="' + visitor.id + '">Delete</button></td></tr>');
                });
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

            // Delete visitor
            $(document).on('click', '.deleteVisitorBtn', function() {
                var visitorId = $(this).data('id');
                var row = $(this).closest('tr');

                $.ajax({
                    type: 'get',
                    url: '/admin/visitors/' + visitorId,
                    success: function(response) {
                        row.remove();
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });

            loadVisitors();
        });
    </script>

@endsection
