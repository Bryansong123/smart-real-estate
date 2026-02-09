@extends('layouts.app')

@section('title', $property->title)

@section('meta')
    <meta name="description" content="{{ $property->title }} - {{ Str::limit($property->description, 150) }}">
    <meta property="og:title" content="{{ $property->title }}" />
    <meta property="og:image" content="{{ asset('images/' . $property->main_image) }}" />
    <meta property="og:description" content="{{ Str::limit($property->description, 150) }}">
@endsection

@section('content')
<div class="container py-5">

    {{-- 🔍 Filter Bar --}}
    @include('partials.property.property-filter', [
        'states' => $states ?? [],
        'propertyTypes' => $propertyTypes ?? []
    ])

    <div class="row mt-4">
        {{-- 🏠 Left Column --}}
        <div class="col-lg-9">
            @include('partials.property.property-title', ['property' => $property])
            @include('partials.property.property-gallery', ['property' => $property])
            @include('partials.property.property-overview', ['property' => $property])
            @include('partials.property.property-info', ['property' => $property, 'isWishlisted' => $isWishlisted])
            
            @include('partials.property.property-map', ['property' => $property])
        @if ($property->listing_type === 'sale')
            {{-- Only show for properties that are for sale --}}
            @include('partials.property.property-calculator', ['property' => $property])

            @include('partials.property.property-prediction', [
                'property' => $property,
                'predictedPrice' => $predictedPrice ?? null,
                'priceLabel' => $priceLabel ?? null,
                'priceColor' => $priceColor ?? null,
                'percentage' => $percentage ?? null
            ])

            <div class="my-4">
                <canvas id="priceComparisonChart" height="100"></canvas>
            </div>
        @endif

            @include('partials.property.property-similar', ['similarProperties' => $similarProperties, 'wishlistIds' => $wishlistIds])


        </div> {{-- ✅ Properly closed left column --}}

        {{-- 👤 Right Column --}}
        <div class="col-lg-3">
            <div class="position-sticky" style="top: 80px;">
                @include('partials.property.property-agent', ['property' => $property])
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('priceComparisonChart').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Predicted Price', 'Listing Price'],
            datasets: [{
                label: 'Price (RM)',
                data: [{{ $predictedPrice }}, {{ $property->price }}],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)', // Predicted (blue)
                    'rgba(255, 99, 132, 0.7)'  // Actual (red)
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'RM ' + context.raw.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'RM ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
});
</script>


{{-- 💬 Chatbot Popup --}}
<div id="chatbot-popup" class="card position-fixed bottom-0 end-0 shadow-lg border-0 rounded-4"
     style="width: 300px; height: 420px; margin-bottom: 90px; margin-right: 24px; z-index: 1051; display: none; font-size: 0.85rem;">

    <div class="card-header bg-primary text-white py-2 px-3 d-flex justify-content-between align-items-center rounded-top-4">
        <span><i class="bi bi-chat-dots me-1"></i><strong>Smart Agent</strong></span>
        <button type="button" class="btn btn-sm btn-light p-1 border-0 rounded-circle" onclick="minimizeChat()" title="Close">
            <i class="bi bi-x-lg small"></i>
        </button>
    </div>

    <div class="d-flex flex-column" style="height: calc(100% - 42px);">
        <div id="chat-box" class="flex-grow-1 overflow-auto px-3 py-2 bg-light" 
            style="line-height: 1.5; font-size: 0.85rem; border-bottom: 1px solid #dee2e6; scroll-behavior: smooth;">
        </div>


        <div class="input-group input-group-sm p-2 bg-white rounded-bottom-4">
            <input type="text" id="user-input" class="form-control form-control-sm border-end-0 rounded-start-3" placeholder="Type a message..." style="font-size: 0.85rem;">
            <button class="btn btn-sm btn-primary px-3 rounded-end-3" onclick="sendMessage()" title="Send">
                <i class="bi bi-send"></i>
            </button>
        </div>
    </div>
</div>

{{-- 🤖 Floating Chat Button --}}
<button id="toggle-chatbot"
    class="btn btn-primary position-fixed bottom-0 end-0 shadow-lg rounded-circle d-flex justify-content-center align-items-center"
    style="z-index: 1050; width: 50px; height: 50px; margin-bottom: 90px; margin-right: 24px;">
    <i class="bi bi-robot fs-5 text-white"></i>
</button>

@endsection

@push('scripts')
<script>
    const chatPopup = document.getElementById('chatbot-popup');
    const toggleBtn = document.getElementById('toggle-chatbot');
    const chatBox = document.getElementById('chat-box');
    const userInput = document.getElementById('user-input');
    const sessionKey = 'chat-history-{{ $property->id }}';
    const context = "You're now chatting about the property: {{ $property->title }} in {{ $property->location }}.";

    toggleBtn.addEventListener('click', () => {
        chatPopup.style.display = 'block';
        toggleBtn.style.display = 'none';
        loadHistory();
    });

    function minimizeChat() {
        chatPopup.style.display = 'none';
        toggleBtn.style.display = 'block';
    }

    userInput?.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendMessage();
        }
    });

    function loadHistory() {
        const history = JSON.parse(sessionStorage.getItem(sessionKey)) || [];
        chatBox.innerHTML = '';
        if (history.length === 0) {
            chatBox.innerHTML = `<div class="mb-2 text-muted"><em>${context}</em></div>`;
        }
        for (const msg of history) {
            const bubbleClass = msg.sender === 'You' ? 'chat-bubble user' : 'chat-bubble ai';
            chatBox.innerHTML += `<div class="${bubbleClass}">${msg.text}</div>`;

        }
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function saveToHistory(sender, text) {
        const history = JSON.parse(sessionStorage.getItem(sessionKey)) || [];
        history.push({ sender, text });
        sessionStorage.setItem(sessionKey, JSON.stringify(history));
    }

 async function sendMessage() {
    const message = userInput.value.trim();
    if (!message) return;

    chatBox.innerHTML += `<div class="chat-bubble user">${message}</div>`;
    saveToHistory('You', message);
    userInput.value = '';
    userInput.disabled = true;
    chatBox.scrollTop = chatBox.scrollHeight;

    try {
        const res = await fetch("{{ route('chatbot.respond') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ 
                message,
                context: "{{ $property->title }} in {{ $property->location }}",
                property_id: {{ $property->id }}
            })
        });

        const data = await res.json();

        if (data.reply) {
            chatBox.innerHTML += `<div class="chat-bubble ai">${data.reply}</div>`;
            saveToHistory('AI', data.reply);
        }

        if (data.cardsHtml) {
            chatBox.innerHTML += `<div class="mb-2">${data.cardsHtml}</div>`;
        }


    } catch (e) {
        const errMsg = "Sorry, something went wrong.";
        chatBox.innerHTML += `<div class="text-danger">${errMsg}</div>`;
        saveToHistory('AI', errMsg);
    }

    chatBox.scrollTop = chatBox.scrollHeight;
    userInput.disabled = false;
    userInput.focus();
}

</script>




@endpush
