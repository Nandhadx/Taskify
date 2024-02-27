@extends('layouts.afterlogin')
@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container">
                <a href="{{ route('admin.home') }}" class="btn btn-secondary btn-pill m-2" style="background-color: #6F1517">
                    Home
                </a>
                <div class="row">
                    <div class="col-sm-4 col-lg-3">
                        <div class="card card_rounded">
                            <div class="card-header"><b>Connected Team</b></div>
                            <div class="card-body" id="user_list">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 col-lg-9">
                        <div class="card card_rounded">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col col-md-6" id="chat_header"><b>Chat Area</b></div>
                                    <div class="col col-md-6" id="close_chat_area"></div>
                                </div>
                            </div>
                            <div class="card-body" id="chat_area">

                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    #chat_area {
                        min-height: 500px;
                        ;
                    }

                    #chat_history {
                        min-height: 500px;
                        max-height: 500px;
                        overflow-y: scroll;
                        margin-bottom: 16px;
                        background-color: #ffffff;
                        padding: 16px;
                    }

                    #user_list {
                        min-height: 200px;
                        max-height: 500px;
                        overflow-y: scroll;
                    }
                </style>
            </div>
        </div>
    </div>
    <script>
        var isFirstUserSelected = false;
        var conn = new WebSocket('ws://127.0.0.1:8090/?token={{ auth()->user()->token }}');
        var from_user_id = "{{ Auth::user()->id }}";
        var to_user_id = "";
        var projectid = "{{ $team_id }}";
        conn.onopen = function(e) {
            console.log("Connection established!");
            load_connected_chat_user(from_user_id, projectid);
            if (!isFirstUserSelected) {
                setTimeout(function() {
                    var firstUser = document.querySelector('#user_list a.list-group-item');
                    if (firstUser) {
                        var userId = firstUser.dataset.userId;
                        var userName = firstUser.textContent.trim();
                        make_chat_area(projectid, userName);
                        load_chat_data(from_user_id, projectid);
                    }
                    isFirstUserSelected = true;
                }, 1000);
            }
        };
        conn.onmessage = function(e) {
            var data = JSON.parse(e.data);
            if (data.image_link) {
                document.getElementById('message_area').innerHTML =
                    `<img src="{{ asset('images/`+data.image_link+`') }}" class="img-thumbnail img-fluid" />`;
            }
            if (data.status) {
                var online_status_icon = document.getElementsByClassName('online_status_icon');

                for (var count = 0; count < online_status_icon.length; count++) {
                    if (online_status_icon[count].id == 'status_' + data.id) {
                        if (data.status == 'Online') {
                            online_status_icon[count].classList.add('text-success');

                            online_status_icon[count].classList.remove('text-danger');

                            document.getElementById('last_seen_' + data.id + '').innerHTML = 'Online';
                        } else {
                            online_status_icon[count].classList.add('text-danger');

                            online_status_icon[count].classList.remove('text-success');

                            document.getElementById('last_seen_' + data.id + '').innerHTML = data.last_seen;
                        }
                    }
                }
            }
            if (data.response_connected_chat_user_team) {
                console.log(data.data);
                var html = '<div class="list-group card_rounded" style="background-color:#ededed">';
                html +=
                    `
                <a href="#" class="list-group-item d-flex justify-content-between align-items-start" onclick="make_chat_area(` +
                    data.data.id + `, '` + data.data.name + `'); load_chat_data(` + from_user_id +
                    `, ` + data.data.id + `); ">
                    <div class="ms-2 me-auto">
                        <div style="font-weight: bold;">` + data.data.name +
                    `</div>`; // Team name as a profile name with bold font
                html += `<div class="team-users" style="margin-top: 5px;">`; // Add margin-top for spacing
                for (var i = 0; i < data.data.teamusers.length; i++) {
                    html += `
                        <div style="margin-left: 10px;"> <!-- Add margin-left for indentation -->
                            ` + "@" + data.data.teamusers[i] + ` <!-- Prepend "@" to each user name -->
                        </div>`;
                }
                html += `</div>`;
                html += `</div>`;
                html += `</a></div>`;

                document.getElementById('user_list').innerHTML = html;
                check_unread_message();
            }

            if (data.message) {
                var html = '';

                if (data.from_user_id == from_user_id) {

                    var icon_style = '';

                    if (data.message_status == 'Not Send') {
                        icon_style = '<span id="chat_status_' + data.chat_message_id +
                            '" class="float-end"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg></span>';
                    }
                    if (data.message_status == 'Send') {
                        icon_style = '<span id="chat_status_' + data.chat_message_id +
                            '" class="float-end"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-check-filled" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 3.34a10 10 0 1 1 -14.995 8.984l-.005 -.324l.005 -.324a10 10 0 0 1 14.995 -8.336zm-1.293 5.953a1 1 0 0 0 -1.32 -.083l-.094 .083l-3.293 3.292l-1.293 -1.292l-.094 -.083a1 1 0 0 0 -1.403 1.403l.083 .094l2 2l.094 .083a1 1 0 0 0 1.226 0l.094 -.083l4 -4l.083 -.094a1 1 0 0 0 -.083 -1.32z" stroke-width="0" fill="currentColor" /></svg></span>';
                    }

                    if (data.message_status == 'Read') {
                        icon_style = '<span class="text-primary float-end" id="chat_status_' + data
                            .chat_message_id +
                            '"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-check-filled" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 3.34a10 10 0 1 1 -14.995 8.984l-.005 -.324l.005 -.324a10 10 0 0 1 14.995 -8.336zm-1.293 5.953a1 1 0 0 0 -1.32 -.083l-.094 .083l-3.293 3.292l-1.293 -1.292l-.094 -.083a1 1 0 0 0 -1.403 1.403l.083 .094l2 2l.094 .083a1 1 0 0 0 1.226 0l.094 -.083l4 -4l.083 -.094a1 1 0 0 0 -.083 -1.32z" stroke-width="0" fill="currentColor" /></svg></span>';
                    }

                    html += `
                    <div class="row">
                        <div class="col col-3">&nbsp;</div>
                        <div class="col col-9 alert alert-success text-dark shadow-sm">
                            ` + data.message + icon_style + `
                        </div>
                    </div>
                    `;
                } else {
                    if (to_user_id != '') {
                        html += `
                        <div class="row">
                            <div class="col col-9 alert alert-light text-dark shadow-sm">
                            ` + data.message + `
                            </div>
                        </div>
                        `;
                        update_message_status(data.chat_message_id, from_user_id, to_user_id, 'Read');
                    } else {
                        var count_unread_message_element = document.getElementById('user_unread_message_' + data
                            .from_user_id + '');
                        if (count_unread_message_element) {
                            var count_unread_message = count_unread_message_element.textContent;
                            if (count_unread_message == '') {
                                count_unread_message = parseInt(0) + 1;
                            } else {
                                count_unread_message = parseInt(count_unread_message) + 1;
                            }
                            count_unread_message_element.innerHTML =
                                '<span class="badge badge-outline text-green">' +
                                count_unread_message + '</span>';

                            update_message_status(data.chat_message_id, data.from_user_id, data.to_user_id, 'Send');
                        }
                    }

                }

                if (html != '') {
                    var previous_chat_element = document.querySelector('#chat_history');

                    var chat_history_element = document.querySelector('#chat_history');

                    chat_history_element.innerHTML = previous_chat_element.innerHTML + html;
                    scroll_top();
                }

            }
            if (data.chat_history) {
                var html = '';
                for (var count = 0; count < data.chat_history.length; count++) {
                    var chat = data.chat_history[count];
                    if (chat.from_user_id == from_user_id) {
                        var iconStyle = '';
                        if (chat.message_status == 'Not Send') {
                            iconStyle = getIcon('icon-tabler-circle-check', 'float-end');
                        } else if (chat.message_status == 'Send') {
                            iconStyle = getIcon('icon-tabler-circle-check-filled', 'float-end');
                        } else if (chat.message_status == 'Read') {
                            iconStyle = getIcon('icon-tabler-circle-check-filled', 'text-primary float-end');
                        }

                        var userImage = chat.user.user_image || '<?php echo env('APP_URL'); ?>/dist/img/demouser.jpg';
                        html += `
                            <div class="row">
                                <div class="col col-4">&nbsp;</div>
                                <div class="col col-8">
                                    <div class="message-container mt-2" style="display: flex; align-items: center; padding: 10px; border-bottom: 0px solid #ccc; background: #ebebeb;color:black;border-radius: 20px;">
                                        <img src="${userImage}" alt="Profile Photo" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 10px;">
                                        <div style="flex: 1;">
                                            <div style="font-weight: bold; margin-bottom: 5px;">${chat.user.name}</div>
                                            <div style="margin-bottom: 5px;">${chat.chat_message}${iconStyle}</div>
                                            <div style="font-size: 12px; color: ${chat.user.user_status === 'Online' ? 'green' : 'red'};"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    } else {
                        if (chat.message_status != 'Read') {
                            updateMessageStatus(chat.id, chat.from_user_id, chat.to_user_id, 'Read');
                        }
                        var userImage2 = chat.user.user_image || '<?php echo env('APP_URL'); ?>/dist/img/demouser.jpg';
                        html += `
                            <div class="row">
                                <div class="col col-8">
                                    <div class="message-container mt-2" style="display: flex; align-items: center; padding: 10px; border-bottom: 0px solid #ccc;background:#6f1517;color:white;border-radius: 20px;">
                                        <img src="${userImage2}" alt="Profile Photo" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 10px;">
                                        <div style="flex: 1;">
                                            <div style="font-weight: bold; margin-bottom: 5px;">${chat.user.name}</div>
                                            <div style="margin-bottom: 5px;">${chat.chat_message}</div>
                                            <div style="font-size: 12px; color: ${chat.user.user_status === 'Online' ? 'green' : 'red'};"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        var countUnreadMessageElement = document.getElementById('user_unread_message_' + chat
                            .from_user_id);
                        if (countUnreadMessageElement) {
                            countUnreadMessageElement.innerHTML = '';
                        }
                    }
                }
                document.querySelector('#chat_history').innerHTML = html;
                scroll_top();
            }

            function getIcon(iconName, additionalClass) {
                return `<span class="${additionalClass}"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler ${iconName}" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 3.34a10 10 0 1 1 -14.995 8.984l-.005 -.324l.005 -.324a10 10 0 0 1 14.995 -8.336zm-1.293 5.953a1 1 0 0 0 -1.32 -.083l-.094 .083l-3.293 3.292l-1.293 -1.292l-.094 -.083a1 1 0 0 0 -1.403 1.403l.083 .094l2 2l.094 .083a1 1 0 0 0 1.226 0l.094 -.083l4 -4l.083 -.094a1 1 0 0 0 -.083 -1.32z" stroke-width="0" fill="currentColor" /></svg></span>`;
            }
            if (data.update_message_status) {
                var chat_status_element = document.querySelector('#chat_status_' + data.chat_message_id + '');

                if (chat_status_element) {
                    if (data.update_message_status == 'Read') {
                        chat_status_element.innerHTML =
                            '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg>';
                    }
                    if (data.update_message_status == 'Send') {
                        chat_status_element.innerHTML =
                            '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-check-filled" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 3.34a10 10 0 1 1 -14.995 8.984l-.005 -.324l.005 -.324a10 10 0 0 1 14.995 -8.336zm-1.293 5.953a1 1 0 0 0 -1.32 -.083l-.094 .083l-3.293 3.292l-1.293 -1.292l-.094 -.083a1 1 0 0 0 -1.403 1.403l.083 .094l2 2l.094 .083a1 1 0 0 0 1.226 0l.094 -.083l4 -4l.083 -.094a1 1 0 0 0 -.083 -1.32z" stroke-width="0" fill="currentColor" /></svg>';
                    }
                }

                if (data.unread_msg) {
                    var count_unread_message_element = document.getElementById('user_unread_message_' + data
                        .from_user_id + '');

                    if (count_unread_message_element) {
                        var count_unread_message = count_unread_message_element.textContent;

                        if (count_unread_message == '') {
                            count_unread_message = parseInt(0) + 1;
                        } else {
                            count_unread_message = parseInt(count_unread_message) + 1;
                        }

                        count_unread_message_element.innerHTML = '<span class="badge bg-danger rounded-pill">' +
                            count_unread_message + '</span>';
                    }
                }
            }
        };

        function scroll_top() {
            document.querySelector('#chat_history').scrollTop = document.querySelector('#chat_history')
                .scrollHeight;
        }

        function load_connected_chat_user(from_user_id, projectid) {
            var data = {
                from_user_id: from_user_id,
                projectid: projectid,
                type: 'request_connected_chat_user_team'
            };
            conn.send(JSON.stringify(data));
        }

        function make_chat_area(user_id, to_user_name) {
            var html = `
            <div id="chat_history"></div>
            <div class="container">
                <div class="input-group mb-3">
                    <div id="message_area" class="form-control col-sm-9" contenteditable style="min-height:50px; border:1px solid #ccc; border-radius:5px;"></div>

                    <label for="browse_image" class="btn  btn-sm m-1 p-1 btn-info" style="border-radius:5px;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-upload" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" /><path d="M7 9l5 -5l5 5" /><path d="M12 4l0 12" /></svg>Upload
                        <input type="file" id="browse_image" onchange="upload_image()" hidden />
                    </label>
                    <button type="button" class="btn btn-sm  m-1 p-1 btn-success" id="send_button" onclick="send_chat_message()" style="border-radius:5px;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-send-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle;"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4.698 4.034l16.302 7.966l-16.302 7.966a.503 .503 0 0 1 -.546 -.124a.555 .555 0 0 1 -.12 -.568l2.468 -7.274l-2.468 -7.274a.555 .555 0 0 1 .12 -.568a.503 .503 0 0 1 .546 -.124z" /><path d="M6.5 12h14.5" /></svg>Send
                    </button>
                </div>
            </div>
            `;

            document.getElementById('chat_area').innerHTML = html;

            document.getElementById('chat_header').innerHTML = 'Chat with <b>' + to_user_name + '</b>';

            document.getElementById('close_chat_area').innerHTML =
                '<button type="button" id="close_chat" class="btn btn-lg  text-danger btn-sm float-end" onclick="close_chat();"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-square-rounded-x-filled" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 2l.324 .001l.318 .004l.616 .017l.299 .013l.579 .034l.553 .046c4.785 .464 6.732 2.411 7.196 7.196l.046 .553l.034 .579c.005 .098 .01 .198 .013 .299l.017 .616l.005 .642l-.005 .642l-.017 .616l-.013 .299l-.034 .579l-.046 .553c-.464 4.785 -2.411 6.732 -7.196 7.196l-.553 .046l-.579 .034c-.098 .005 -.198 .01 -.299 .013l-.616 .017l-.642 .005l-.642 -.005l-.616 -.017l-.299 -.013l-.579 -.034l-.553 -.046c-4.785 -.464 -6.732 -2.411 -7.196 -7.196l-.046 -.553l-.034 -.579a28.058 28.058 0 0 1 -.013 -.299l-.017 -.616c-.003 -.21 -.005 -.424 -.005 -.642l.001 -.324l.004 -.318l.017 -.616l.013 -.299l.034 -.579l.046 -.553c.464 -4.785 2.411 -6.732 7.196 -7.196l.553 -.046l.579 -.034c.098 -.005 .198 -.01 .299 -.013l.616 -.017c.21 -.003 .424 -.005 .642 -.005zm-1.489 7.14a1 1 0 0 0 -1.218 1.567l1.292 1.293l-1.292 1.293l-.083 .094a1 1 0 0 0 1.497 1.32l1.293 -1.292l1.293 1.292l.094 .083a1 1 0 0 0 1.32 -1.497l-1.292 -1.293l1.292 -1.293l.083 -.094a1 1 0 0 0 -1.497 -1.32l-1.293 1.292l-1.293 -1.292l-.094 -.083z" fill="currentColor" stroke-width="0" /></svg></button>';

            to_user_id = user_id;
        }

        function close_chat() {
            document.getElementById('chat_header').innerHTML = 'Chat Area';

            document.getElementById('close_chat_area').innerHTML = '';

            document.getElementById('chat_area').innerHTML = '';

            to_user_id = '';
        }

        function send_chat_message() {
            document.querySelector('#send_button').disabled = true;

            var message = document.getElementById('message_area').innerHTML.trim();

            var data = {
                message: message,
                from_user_id: from_user_id,
                projectid: projectid,
                type: 'request_send_message_team'
            };

            conn.send(JSON.stringify(data));

            document.querySelector('#message_area').innerHTML = '';

            document.querySelector('#send_button').disabled = false;
        }

        function load_chat_data(from_user_id, pro_id) {
            var data = {
                from_user_id: from_user_id,
                pro_id: pro_id,
                type: 'request_chat_history_team'
            };

            conn.send(JSON.stringify(data));
        }

        function update_message_status(chat_message_id, from_user_id, to_user_id, chat_message_status) {
            var data = {
                chat_message_id: chat_message_id,
                from_user_id: from_user_id,
                to_user_id: to_user_id,
                chat_message_status: chat_message_status,
                type: 'update_chat_status'
            };

            conn.send(JSON.stringify(data));
        }

        function check_unread_message() {
            var unread_element = document.getElementsByClassName('user_unread_message');

            for (var count = 0; count < unread_element.length; count++) {
                var temp_user_id = unread_element[count].dataset.id;

                var data = {
                    from_user_id: from_user_id,
                    to_user_id: to_user_id,
                    type: 'check_unread_message'
                };

                conn.send(JSON.stringify(data));
            }
        }

        function upload_image() {
            var file_element = document.getElementById('browse_image').files[0];

            var file_name = file_element.name;

            var file_extension = file_name.split('.').pop().toLowerCase();

            var allowed_extension = ['png', 'jpg'];

            if (allowed_extension.indexOf(file_extension) == -1) {
                alert("Invalid Image File");

                return false;
            }

            var file_reader = new FileReader();

            var file_raw_data = new ArrayBuffer();

            file_reader.loadend = function() {

            }

            file_reader.onload = function(event) {

                file_raw_data = event.target.result;

                conn.send(file_raw_data);
            }

            file_reader.readAsArrayBuffer(file_element);
        }
    </script>
@endsection
