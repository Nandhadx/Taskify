@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <div id="app">
            <div id="messagesContainer">
                <div id="messages"></div>
            </div>
            <input type="text" id="messageInput" placeholder="Type your message">
            <button onclick="sendMessage()">Send</button>
        </div>

        <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var pusher = new Pusher('{{ env('PUSHER_APP_KEY') }}', {
                    cluster: '{{ env('PUSHER_APP_CLUSTER') }}',
                    encrypted: true
                });

                var channel = pusher.subscribe('chat-channel');
                channel.bind('chat-event', function(data) {
                    appendMessage(data.user, data.message);
                });
            });

            function sendMessage() {
                var messageInput = document.getElementById('messageInput');
                var message = messageInput.value.trim();

                if (message !== '') {
                    fetch('{{ route('sendMessage') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ message: message })
                    });

                    messageInput.value = '';
                }
            }

            function appendMessage(user, message) {
                var messagesDiv = document.getElementById('messages');
                var newMessageDiv = document.createElement('div');
                newMessageDiv.innerHTML = '<strong>' + user + ':</strong> ' + message;
                messagesDiv.appendChild(newMessageDiv);
            }
        </script>
    </div>
@endsection
