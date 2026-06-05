@extends('layouts.app')

@section('title', 'Chat')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

#chat-panel-scope, #chat-panel-scope * {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
}

#chatMessages::-webkit-scrollbar {
    width: 6px;
}

#chatMessages::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 20px;
}
</style>

@php
    $userId = auth()->id();
@endphp

<main id="chat-panel-scope" class="flex-1 p-4 md:p-6 bg-[#f8fafc]">

    <div class="mx-auto max-w-4xl h-full flex flex-col">

        <div class="bg-white rounded-2xl border shadow-sm flex flex-col h-[78vh] overflow-hidden">

            {{-- HEADER --}}
            <div class="flex justify-between items-center px-5 py-4 border-b bg-white">

                <div class="flex items-center gap-3">

                    <a href="{{ route('pesan.index') }}"
                       class="p-2 rounded-xl border hover:bg-gray-50">
                        ←
                    </a>

                    <div>
                        <div class="font-bold text-sm">
                            {{ $lawan->nama_lengkap }}
                        </div>
                        <div class="text-xs text-gray-400">
                            {{ $lawan->role }}
                        </div>
                    </div>

                </div>

                <div class="text-xs text-green-600 font-bold">
                    Online
                </div>

            </div>

            {{-- CHAT BOX --}}
            <div id="chatMessages"
                 class="flex-1 overflow-y-auto px-5 py-6 space-y-4 bg-gray-50">

                @if($chatRows->isEmpty())
                    <div class="text-center text-gray-400 mt-10">
                        Belum ada percakapan
                    </div>
                @endif

                @foreach($chatRows as $chat)

                    <div class="flex w-full {{ $chat->pengirim_id == $userId ? 'justify-end' : 'justify-start' }}">

                        <div class="max-w-[75%] px-4 py-2 rounded-xl text-sm
                            {{ $chat->pengirim_id == $userId
                                ? 'bg-green-600 text-white'
                                : 'bg-white border' }}">

                            <div>
                                {{ $chat->pesan }}
                            </div>

                            <div class="text-[10px] mt-1 text-right opacity-70">
                                {{ \Carbon\Carbon::parse($chat->created_at)->format('H:i') }}
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- INPUT --}}
            <form id="chatForm"
                  class="flex gap-2 p-4 border-t bg-white">

                @csrf

                <input type="text"
                       id="pesan"
                       class="flex-1 border rounded-xl px-4 py-2 text-sm"
                       placeholder="Tulis pesan..."
                       autocomplete="off">

                <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded-xl">
                    Kirim
                </button>

            </form>

        </div>

    </div>

</main>

<script>
let lastId = {{ $lastMessageId }};
let lawanId = {{ $lawan->id }};

const chatBox = document.getElementById('chatMessages');

function scrollBottom() {
    chatBox.scrollTop = chatBox.scrollHeight;
}

scrollBottom();

/* =========================
   FETCH MESSAGE (REALTIME)
========================= */
async function loadMessages() {
    let res = await fetch(`/chat/${lawanId}/messages?since_id=${lastId}`);
    let data = await res.json();

    if (data.messages.length > 0) {

        data.messages.forEach(msg => {

            let div = document.createElement('div');
            div.className = 'flex w-full ' + (msg.pengirim_id == {{ $userId }} ? 'justify-end' : 'justify-start');

            div.innerHTML = `
                <div class="max-w-[75%] px-4 py-2 rounded-xl text-sm
                    ${msg.pengirim_id == {{ $userId }} ? 'bg-green-600 text-white' : 'bg-white border'}">

                    <div>${msg.pesan}</div>

                    <div class="text-[10px] mt-1 text-right opacity-70">
                        ${new Date(msg.created_at).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})}
                    </div>

                </div>
            `;

            chatBox.appendChild(div);

            lastId = msg.id;
        });

        scrollBottom();
    }
}

setInterval(loadMessages, 3000);

/* =========================
   SEND MESSAGE
========================= */
document.getElementById('chatForm').addEventListener('submit', async function(e){
    e.preventDefault();

    let pesan = document.getElementById('pesan').value;

    if (pesan.trim() === '') return;

    let res = await fetch(`/chat/${lawanId}/send`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ pesan })
    });

    let data = await res.json();

    if (data.success) {

        let msg = data.message;

        let div = document.createElement('div');
        div.className = 'flex w-full justify-end';

        div.innerHTML = `
            <div class="max-w-[75%] px-4 py-2 rounded-xl text-sm bg-green-600 text-white">
                <div>${msg.pesan}</div>
                <div class="text-[10px] mt-1 text-right opacity-70">
                    ${new Date(msg.created_at).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})}
                </div>
            </div>
        `;

        chatBox.appendChild(div);

        document.getElementById('pesan').value = '';

        scrollBottom();
    }

});

</script>

@endsection