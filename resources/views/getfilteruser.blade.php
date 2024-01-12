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
                <div class="card mt-3" style="border-color:#6F1517">
                    <div class="card-header">
                        <h3 class="card-title">Project</h3>
                        <div class="card-actions">
                            <a href="#" class="btn text-white" id="filterBtn" style="background-color: #6F1517;">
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
                            <a href="{{ route('getfilter') }}" class="btn chat-page text-white"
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
                        </div>
                    </div>
                    <div class="card-body text-black" id="filterCardBody" style="display: none;">
                        <form action="">
                            <div class="firstclass row mb-5">
                                <div class="col-4">
                                    <div class="mb-2">
                                        <div class="mb-3">
                                            <a href="#" class="btn text-white w-50 rounded rounded-pill"
                                                style="background-color: #6F1517;">
                                                Back
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="mb-2">

                                    </div>
                                </div>
                                <div class="col-4 just">
                                    <div class="mb-2">
                                        <div class="input-icon">
                                            <span class="input-icon-addon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path>
                                                    <path d="M21 21l-6 -6"></path>
                                                </svg>
                                            </span>
                                            <input type="text" value="" class="form-control" placeholder="Search…"
                                                aria-label="Search in website">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="cenone row mb-3">
                                <div class="col-3">
                                    <div class="mb-2">
                                        <label class="form-check">
                                            <input type="checkbox" class="form-check-input" id=""
                                                style="background-color: #6F1517;">
                                            <span class="form-check-label">All</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="mb-2">
                                        <label class="form-check">
                                            <input type="checkbox" class="form-check-input" id="pcom"
                                                style="background-color: #6F1517;">
                                            <span class="form-check-label">Project Completed</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="mb-2">
                                        <label class="form-check">
                                            <input type="checkbox" class="form-check-input" id="phold"
                                                style="background-color: #6F1517;">
                                            <span class="form-check-label">Project Hold</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="mb-2">
                                        <label class="form-check">
                                            <input type="checkbox" class="form-check-input" id="pgoing"
                                                style="background-color: #6F1517;">
                                            <span class="form-check-label">Project Going on</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="centwo row mb-8">
                                <div class="col-2">
                                    <div class="mb-3">
                                        <td>
                                            <select class="form-select">
                                                <option value="EQUALS" selected="">Today</option>
                                                <option value="NOT_EQUALS">Not equals</option>
                                                <option value="HAS_KEY">Has key</option>
                                                <option value="NOT_HAS_KEY">Not has key</option>
                                                <option value="HAS_VALUE">Has value</option>
                                                <option value="NOT_HAS_VALUE">Not has value</option>
                                                <option value="IS_EMPTY">Is empty</option>
                                                <option value="NOT_EMPTY">Is not empty</option>
                                                <option value="GREATER_THAN">Greater than</option>
                                                <option value="LESS_THAN">Less than</option>
                                            </select>
                                        </td>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="mb-3">
                                        <td>
                                            <select class="form-select">
                                                <option value="EQUALS" selected="">This Week</option>
                                                <option value="NOT_EQUALS">Not equals</option>
                                                <option value="HAS_KEY">Has key</option>
                                                <option value="NOT_HAS_KEY">Not has key</option>
                                                <option value="HAS_VALUE">Has value</option>
                                                <option value="NOT_HAS_VALUE">Not has value</option>
                                                <option value="IS_EMPTY">Is empty</option>
                                                <option value="NOT_EMPTY">Is not empty</option>
                                                <option value="GREATER_THAN">Greater than</option>
                                                <option value="LESS_THAN">Less than</option>
                                            </select>
                                        </td>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="mb-3">
                                        <td>
                                            <select class="form-select">
                                                <option value="EQUALS" selected="">This Month</option>
                                                <option value="NOT_EQUALS">Not equals</option>
                                                <option value="HAS_KEY">Has key</option>
                                                <option value="NOT_HAS_KEY">Not has key</option>
                                                <option value="HAS_VALUE">Has value</option>
                                                <option value="NOT_HAS_VALUE">Not has value</option>
                                                <option value="IS_EMPTY">Is empty</option>
                                                <option value="NOT_EMPTY">Is not empty</option>
                                                <option value="GREATER_THAN">Greater than</option>
                                                <option value="LESS_THAN">Less than</option>
                                            </select>
                                        </td>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="mb-3">
                                        <select class="form-select">
                                            <option value="EQUALS" selected="">Folder</option>
                                            <option value="NOT_EQUALS">Not equals</option>
                                            <option value="HAS_KEY">Has key</option>
                                            <option value="NOT_HAS_KEY">Not has key</option>
                                            <option value="HAS_VALUE">Has value</option>
                                            <option value="NOT_HAS_VALUE">Not has value</option>
                                            <option value="IS_EMPTY">Is empty</option>
                                            <option value="NOT_EMPTY">Is not empty</option>
                                            <option value="GREATER_THAN">Greater than</option>
                                            <option value="LESS_THAN">Less than</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="mb-3">
                                        <select class="form-select">
                                            <option value="EQUALS" selected="">Team</option>
                                            <option value="NOT_EQUALS">Not equals</option>
                                            <option value="HAS_KEY">Has key</option>
                                            <option value="NOT_HAS_KEY">Not has key</option>
                                            <option value="HAS_VALUE">Has value</option>
                                            <option value="NOT_HAS_VALUE">Not has value</option>
                                            <option value="IS_EMPTY">Is empty</option>
                                            <option value="NOT_EMPTY">Is not empty</option>
                                            <option value="GREATER_THAN">Greater than</option>
                                            <option value="LESS_THAN">Less than</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="centhre row mb-3">
                                <div class="col-3">
                                    <div class="form-label">From Select</div>
                                    <input type="Date" class="form-control" placeholder="Project Code">
                                </div>
                                <div class="col-3">
                                    <div class="form-label">To Select</div>
                                    <input type="Date" class="form-control" placeholder="Project Code">
                                </div>
                            </div>
                            <div class="centhre row">
                                <div class="last col-2 justify-content-md-center">
                                    <div class="mb-3">
                                        <a href="#" class="btn text-white w-100 rounded rounded-pill"
                                            style="background-color: #6F1517;">
                                            Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="p-4" id="projectTableContainer">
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
            $('#pcom, #phold, #pgoing').on('click', function() {
                var completed = $(this).prop('checked');
                loadProjects(1, completed);

                $('#filterCardBody').hide();
            });

            function loadProjects(page = 1) {
                $.ajax({
                    url: 'projectsalluser?page=' + page,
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
                $('#filterCardBody').show();
            });
        });

        // $(document).ready(function() {
        //     loadProjects();
        //     $('.form-check-input').on('click', function() {
        //         var checkboxId = $(this).attr('id');
        //         if (checkboxId === 'pcom' && $('#phold').prop('checked')) {
        //             $('#phold').prop('checked', false);
        //         }
        //         if (checkboxId === 'pgoing' && $('#phold').prop('checked')) {
        //             $('#phold').prop('checked', false);
        //         }
        //         if (checkboxId === 'phold' && $('#pcom').prop('checked')) {
        //             $('#pcom').prop('checked', false);
        //         }
        //         loadProjects(1);
        //     });

        //     // function loadProjects(page = 1) {
        //     //     var completed = $('#pcom').prop('checked') ? 'completed' : '';
        //     //     var hold = $('#phold').prop('checked') ? 'hold' : '';
        //     //     var going = $('#pgoing').prop('checked') ? 'going' : '';
        //     //     $.ajax({
        //     //         url: '/admin/projectcomplete?page=' + page,
        //     //         method: 'GET',
        //     //         data: {
        //     //             completed: completed,
        //     //             hold: hold,
        //     //             going: going
        //     //         },
        //     //         success: function(data) {
        //     //             $('#projectTableContainer').html(data.table);
        //     //             $('#paginationContainer').html(data.pagination);
        //     //         },
        //     //         error: function(error) {
        //     //             console.error('Error loading projects:', error);
        //     //         }
        //     //     });
        //     // }
        //     $(document).on('click', '.pagination a', function(e) {
        //         e.preventDefault();
        //         var page = $(this).attr('href').split('page=')[1];
        //         loadProjects(page);
        //     });
        // });
    </script>
@endsection
