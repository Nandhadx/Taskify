@php
    $project_id = $id;
    $admin = Auth::user();
    $projectWorker = new \App\Models\ProjectWorker();
    $workersdata = $projectWorker->workers($id, $admin->id);
@endphp
<div class="container-xl">
    <div class="card">
        <div class="row g-0">
            <div class="col-12 d-flex flex-column">
                <div class="card-body" style="overflow-x: auto; white-space: nowrap;">
                    <div style="display: inline-flex;">
                        @foreach ($workersdata as $worker)
                            <button
                                class="btn position-relative m-2">{{ \App\Models\User::getUserNameById($worker['user_id']) }}<span
                                    class="badge bg-green badge-notification badge-blink"></span></button>
                        @endforeach
                    </div>
                </div>
                <div class="card-body scrollable" style="height: 35rem">
                    <div class="chat">
                        <div class="chat-bubbles">
                            <div class="chat-item">
                                <div class="row align-items-end justify-content-end">
                                    <div class="col col-lg-6">
                                        <div class="chat-bubble chat-bubble-me">
                                            <div class="chat-bubble-title">
                                                <div class="row">
                                                    <div class="col chat-bubble-author">Paweł Kuna</div>
                                                    <div class="col-auto chat-bubble-date">09:32</div>
                                                </div>
                                            </div>
                                            <div class="chat-bubble-body">
                                                <p>Hey guys, I just pushed a new commit on the <code>dev</code> branch.
                                                    Can you have a look and tell me what you think?</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto"><span class="avatar"
                                            style="background-image: url(./static/avatars/000m.jpg)"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="chat-item">
                                <div class="row align-items-end">
                                    <div class="col-auto"><span class="avatar"
                                            style="background-image: url(./static/avatars/000f.jpg)"></span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="chat-bubble">
                                            <div class="chat-bubble-body">
                                                <p class="text-secondary text-italic">typing<span
                                                        class="animated-dots"></span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="input-group input-group-flat">
                        <input type="text" class="form-control" autocomplete="off" placeholder="Type message">
                        <span class="input-group-text">
                            <a href="#" class="link-secondary" data-bs-toggle="tooltip" aria-label="Send"
                                data-bs-original-title="Sendmessage">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-send-2"
                                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M4.698 4.034l16.302 7.966l-16.302 7.966a.503 .503 0 0 1 -.546 -.124a.555 .555 0 0 1 -.12 -.568l2.468 -7.274l-2.468 -7.274a.555 .555 0 0 1 .12 -.568a.503 .503 0 0 1 .546 -.124z" />
                                    <path d="M6.5 12h14.5" />
                                </svg>
                            </a>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('.input-group').on('keypress', function(e) {
        if (e.which === 13) {
            var message = $(this).find('.form-control').val();
            var proId = {{ $project_id }};
            var that = this;
            $.post('/send-message', {
                pro_id: proId,
                message: message
            }, function(data) {
                $(that).find('.form-control').val('');
                getMessages(proId);
            });
        }
    });

    function getMessages(proId) {
        $.get('/get-messages/' + proId, function(data) {
            var chatBubbles = $('.chat-bubbles');
            chatBubbles.empty();
            data.messages.forEach(function(message) {
                console.log(message);

                var chatItem = $('<div class="chat-item"></div>');
                var chatBubble;
                if (message.from_user_id === {{ $admin->id }}) {
                    chatBubble = $('<div class="chat-bubble chat-bubble-me"></div>');
                    var chatBubbleTitle = $('<div class="chat-bubble-title"></div>');
                    var chatBubbleDate = $('<div class="col-auto chat-bubble-date">' + formatChatDate(
                        message.created_at) + '</div>');
                    chatBubbleTitle.append($('<div class="row"></div>').append(chatBubbleDate));
                    chatBubble.append(chatBubbleTitle);
                } else {
                    chatBubble = $('<div class="chat-bubble chat-bubble-other"></div>');
                    var chatBubbleTitle = $('<div class="chat-bubble-title"></div>');
                    var chatBubbleAuthor = $('<div class="col chat-bubble-author">' + message
                        .sender_name + '</div>');
                    var chatBubbleDate = $('<div class="col-auto chat-bubble-date">' + formatChatDate(
                        message.created_at) + '</div>');
                    chatBubbleTitle.append($('<div class="row"></div>').append(chatBubbleAuthor,
                        chatBubbleDate));
                    chatBubble.append(chatBubbleTitle);
                }
                var chatBubbleBody = $('<div class="chat-bubble-body"></div>');
                chatBubbleBody.append('<p><strong>' + message.sender_name + ':</strong> ' + message
                    .chat_message + '</p>');
                chatBubble.append(chatBubbleBody);
                chatItem.append(chatBubble);
                chatBubbles.append(chatItem);
            });
        });
    }

    function formatChatDate(timestamp) {
        var date = new Date(timestamp);
        return date.getHours() + ':' + ('0' + date.getMinutes()).slice(-2);
    }
    getMessages({{ $project_id }});
    // function checkNewMessagesCount(proId) {
    //     $.get('/get-new-messages-count/' + proId, function(count) {
    //         if (count > 0) {
    //             getMessages(proId);
    //         }
    //     });
    // }
    // var pollInterval = setInterval(function() {
    //     checkNewMessagesCount({{ $project_id }});
    // }, 1000);

</script>
