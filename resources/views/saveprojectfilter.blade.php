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
        <div class="row">
            <div class="col-md-12">
                <div class="card card_rounded mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Project</h3>
                        <div class="card-actions">
                            <div class="row g-2">
                            </div>
                        </div>
                        <div class="card-actions">

                            <a href="#" class="btn text-white btn-pill" id="filterBtn"
                                style="background-color: #6F1517;">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="icon icon-tabler icon-tabler-adjustments-horizontal" width="24"
                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M14 6m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                    <path d="M4 6l8 0" />
                                    <path d="M16 6l4 0" />
                                    <path d="M8 12m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                    <path d="M4 12l2 0" />
                                    <path d="M10 12l10 0" />
                                    <path d="M17 18m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                    <path d="M4 18l11 0" />
                                    <path d="M19 18l1 0" />
                                </svg>
                                Filter
                            </a>
                            <a href="{{ route('getfilter') }}" class="btn btn-pill text-white"
                                style="background-color: #6F1517;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-repeat"
                                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M4 12v-3a3 3 0 0 1 3 -3h13m-3 -3l3 3l-3 3" />
                                    <path d="M20 12v3a3 3 0 0 1 -3 3h-13m3 3l-3 -3l3 -3" />
                                </svg>
                                Reset
                            </a>
                            <a href="{{ route('admin.home') }}" class="btn btn-pill text-white"
                                style="background-color: #ffa500;">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="icon icon-tabler icon-tabler-arrow-narrow-left" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l14 0" />
                                    <path d="M5 12l4 4" />
                                    <path d="M5 12l4 -4" />
                                </svg>
                                Back
                            </a>
                        </div>
                    </div>
                    <div class="card-body text-black" id="filterCardBody" style="display: none;">
                        <div class="row row-cards">
                            <div class="col-md-3">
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
                            <div class="col-md-3">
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
                            <div class="col-md-3">
                                <select class="form-select form-control-rounded" id="status" name="status">
                                    <option value="" selected disabled>Status</option>
                                    <option value="1">Completed</option>
                                    <option value="2">Ongoing</option>
                                    <option value="3">Start</option>
                                    <option value="0">Total</option>
                                </select>
                            </div>
                            <div class="col-md-3">

                            </div>
                            <div class="col-md-3">

                            </div>
                            <div class="col-md-3">

                            </div>
                            <div class="col-md-3">

                            </div>
                            <div class="col-md-3">

                            </div>
                            <div class="col-md-4">
                                <div class="row row-cards">
                                    <div class="col-md-2">
                                        <a href="#" id="clearinputs" class="btn btn-pill text-white"
                                            style="background-color: #6F1517">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-recycle" width="24" height="24"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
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
                                                class="icon icon-tabler icon-tabler-adjustments" width="24"
                                                height="24" viewBox="0 0 24 24" stroke-width="1.5"
                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
                    url: '/admin/projectsall?page=' + page,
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
