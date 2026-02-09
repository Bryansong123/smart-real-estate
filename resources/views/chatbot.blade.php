@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h3 class="mb-4 text-primary"><i class="bi bi-chat-dots"></i> Ask our AI Assistant</h3>

    <div id="chat-box" class="border rounded p-3 mb-3 bg-light" style="height: 500px; overflow-y: auto;">
        {{-- Chat messages will be injected here --}}
    </div>

    <div class="input-group">
        <input type="text" id="user-input" class="form-control" placeholder="Type your question..." />
        <button class="btn btn-primary" onclick="sendMessage()">Send</button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('user-input');
        const chatBox = document.getElementById('chat-box');

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                sendMessage();
            }
        });
    });

    async function sendMessage() {
        const input = document.getElementById('user-input');
        const chatBox = document.getElementById('chat-box');
        const userMessage = input.value.trim();

        if (!userMessage) return;

        // Show user message
        chatBox.innerHTML += `<div class="mb-2"><strong>You:</strong> ${userMessage}</div>`;
        chatBox.scrollTop = chatBox.scrollHeight;

        input.value = '';
        input.disabled = true;

        try {
            const res = await fetch("{{ route('chatbot.respond') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ message: userMessage })
            });

            const data = await res.json();

            // Show AI reply
            if (data.reply) {
                chatBox.innerHTML += `<div class="mb-2"><strong>AI:</strong> ${data.reply}</div>`;
            }

            // Show property cards if available
            if (data.cardsHtml) {
                chatBox.innerHTML += `<div class="mb-3">${data.cardsHtml}</div>`;
            }


        } catch (error) {
            chatBox.innerHTML += `<div class="text-danger">Sorry, something went wrong.</div>`;
        }

        chatBox.scrollTop = chatBox.scrollHeight;
        input.disabled = false;
        input.focus();
    }
</script>

@endsection
