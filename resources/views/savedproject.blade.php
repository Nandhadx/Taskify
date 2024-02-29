@extends('layouts.afterlogin')
@section('content')
    <style>
        .firstclass {
            display: flex;
            justify-content: space-between;
        }

        .just {
            padding-left: 50px;
        }

        .centwo {
            display: flex;
            justify-content: center;
        }

        .centhre {
            display: flex;
            justify-content: center;
        }
    </style>
    <div class="container">
        <a href="{{ route('admin.home') }}" class="btn btn-secondary btn-pill m-2" style="background-color: #6F1517">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-chevron-left" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>Back
        </a>
        <div class="row">
            <div class="col-md-12">
                <div id="preloader" class="p-5" style="display: none;">
                    <div class='timeline-item'
                        style='background: #fff; border: 1px solid; border-color: #e5e6e9 #dfe0e4 #d0d1d5; padding: 15px; margin: 0 auto; max-width: 1200px;'>
                        <div class='animated-background'
                            style='animation-duration: 1s; animation-fill-mode: forwards; animation-iteration-count: infinite; animation-name: placeHolderShimmer; animation-timing-function: linear; background: #f6f7f8; background: linear-gradient(to right, #eeeeee 8%, #dddddd 18%, #eeeeee 33%); background-size: 800px 104px; height: 140px; position: relative;'>
                            <div class='background-masker title'
                                style='background: #fff; position: absolute; height: 5px; width: 100%; top: 10px;'></div>
                            <div class='background-masker title-w'
                                style='background: #fff; position: absolute; height: 15px; right: 55px; width: 300px;'>
                            </div>
                            <div class='background-masker sub-title-w'
                                style='background: #fff; position: absolute; height: 5px; right: 55px; width: 330px; top: 15px;'>
                            </div>
                            <div class='background-masker row1'
                                style='background: #fff; position: absolute; height: 10px; width: 100%; top: 20px;'></div>
                            <div class='background-masker row2'
                                style='background: #fff; position: absolute; height: 5px; width: 100%; top: 40px;'></div>
                            <div class='background-masker row3'
                                style='background: #fff; position: absolute; height: 5px; width: 100%; top: 60px;'></div>
                            <div class='background-masker row4'
                                style='background: #fff; position: absolute; height: 5px; width: 100%; top: 80px;'></div>
                            <div class='background-masker row5'
                                style='background: #fff; position: absolute; height: 5px; width: 100%; top: 100px;'></div>
                            <div class='background-masker row6'
                                style='background: #fff; position: absolute; height: 5px; width: 100%; top: 120px;'></div>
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
                <div class="p-4" id="projectTableContainer">
                    <div class='timeline-item'
                        style='background: #fff; border: 1px solid; border-color: #e5e6e9 #dfe0e4 #d0d1d5; padding: 15px; margin: 0 auto; max-width: 1200px;'>
                        <div class='animated-background'
                            style='animation-duration: 1s; animation-fill-mode: forwards; animation-iteration-count: infinite; animation-name: placeHolderShimmer; animation-timing-function: linear; background: #f6f7f8; background: linear-gradient(to right, #eeeeee 8%, #dddddd 18%, #eeeeee 33%); background-size: 800px 104px; height: 140px; position: relative;'>
                            <div class='background-masker title'
                                style='background: #fff; position: absolute; height: 5px; width: 100%; top: 10px;'></div>
                            <div class='background-masker title-w'
                                style='background: #fff; position: absolute; height: 15px; right: 55px; width: 300px;'>
                            </div>
                            <div class='background-masker sub-title-w'
                                style='background: #fff; position: absolute; height: 5px; right: 55px; width: 330px; top: 15px;'>
                            </div>
                            <div class='background-masker row1'
                                style='background: #fff; position: absolute; height: 10px; width: 100%; top: 20px;'></div>
                            <div class='background-masker row2'
                                style='background: #fff; position: absolute; height: 5px; width: 100%; top: 40px;'></div>
                            <div class='background-masker row3'
                                style='background: #fff; position: absolute; height: 5px; width: 100%; top: 60px;'></div>
                            <div class='background-masker row4'
                                style='background: #fff; position: absolute; height: 5px; width: 100%; top: 80px;'></div>
                            <div class='background-masker row5'
                                style='background: #fff; position: absolute; height: 5px; width: 100%; top: 100px;'></div>
                            <div class='background-masker row6'
                                style='background: #fff; position: absolute; height: 5px; width: 100%; top: 120px;'></div>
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
    <div class="modal modal-blur fade" id="modal-project" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-project-title">Project Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modal-project-body">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            loadProjects();

            $('#filterBtn').on('click', function() {
                $('#filterCardBody').toggle();
            });

            function loadProjects(page = 1) {
                $('#preloader').show();
                $.ajax({
                    url: '/admin/saveprojectsall?page=' + page,
                    method: 'GET',
                    success: function(data) {
                        $('#projectTableContainer').html(data.table);
                        $('#paginationContainer').html(data.pagination);
                    },
                    error: function(error) {
                        console.error('Error loading projects:', error);
                    },
                    complete: function() {
                        $('#preloader').hide();
                    }
                });
            }

            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                var page = $(this).attr('href').split('page=')[1];
                loadProjects(page);
                $('#filterCardBody').show();
            });

            $('#clearinputs').click(function(e) {
                e.preventDefault();
                $('#year').val('');
                $('#month').val('');
                $('#status').val('');
                loadProjects();
            });

            $('#filterinputs').on('click', function(e) {
                e.preventDefault();
                var year = $('#year').val();
                var month = $('#month').val();
                var status = $('#status').val();

                // Show the preloader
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
                        // Hide the preloader
                        $('#preloader').hide();
                    }
                });
            });
        });
    </script>
@endsection
