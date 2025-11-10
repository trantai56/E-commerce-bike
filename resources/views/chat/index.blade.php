@extends('layouts.app')
@section('title','Hỗ trợ trực tuyến')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Hỗ trợ trực tuyến</h3>

    <div class="card" id="chatCard" style="max-width:900px; margin:auto;">
        <div class="card-body d-flex flex-column" style="height:600px;">
            <div id="messages" class="flex-grow-1 overflow-auto mb-3">
                @foreach($messages as $m)
                    @if($m->sender === 'user')
                        <div class="d-flex mb-2">
                            <div class="bg-primary text-white py-2 px-3 rounded-3 ms-auto" style="max-width:70%;">
                                {!! nl2br(e($m->content)) !!}
                                <div class="small text-white-50 mt-1">{{ $m->created_at->format('H:i') }}</div>
                            </div>
                        </div>
                    @else
                        <div class="d-flex mb-2">
                            <div class="bg-light text-dark py-2 px-3 rounded-3" style="max-width:70%;">
                                {!! nl2br(e($m->content)) !!}
                                <div class="small text-muted mt-1">{{ $m->created_at->format('H:i') }}</div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <form id="chatForm" class="d-flex gap-2">
                @csrf
                <input type="text" name="message" id="messageInput" class="form-control" placeholder="Gõ tin nhắn... (ví dụ: phí ship bao nhiêu?)" autocomplete="off">
                <button class="btn btn-primary" type="submit">Gửi</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('chatForm');
    const input = document.getElementById('messageInput');
    const messagesDiv = document.getElementById('messages');

    // scroll to bottom on load
    messagesDiv.scrollTop = messagesDiv.scrollHeight;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;
        // append user message immediately
        appendMessage({sender:'user', content: text, created_at: new Date().toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})});
        input.value = '';
        messagesDiv.scrollTop = messagesDiv.scrollHeight;

        // send to server
        try {
            const res = await fetch("{{ route('chat.send') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: text })
            });
            const json = await res.json();

            if (json && json.bot) {
                appendMessage({sender:'bot', content: json.bot.content, created_at: new Date().toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})});
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            }
        } catch (err) {
            console.error(err);
            appendMessage({sender:'bot', content: 'Có lỗi mạng, vui lòng thử lại sau.', created_at: ''});
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }
    });

    function appendMessage(msg) {
        const wrap = document.createElement('div');
        wrap.className = 'd-flex mb-2';
        if (msg.sender === 'user') {
            wrap.innerHTML = '<div class="bg-primary text-white py-2 px-3 rounded-3 ms-auto" style="max-width:70%;">' +
                              escapeHtml(msg.content) +
                              (msg.created_at ? '<div class="small text-white-50 mt-1">'+msg.created_at+'</div>' : '') +
                              '</div>';
        } else {
            wrap.innerHTML = '<div class="bg-light text-dark py-2 px-3 rounded-3" style="max-width:70%;">' +
                              escapeHtml(msg.content) +
                              (msg.created_at ? '<div class="small text-muted mt-1">'+msg.created_at+'</div>' : '') +
                              '</div>';
        }
        messagesDiv.appendChild(wrap);
    }

    function escapeHtml(unsafe) {
        return unsafe
            .replaceAll('&','&amp;')
            .replaceAll('<','&lt;')
            .replaceAll('>','&gt;')
            .replaceAll('\n','<br>');
    }
});
</script>
@endpush
