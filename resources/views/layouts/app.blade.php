<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bike Store')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <!-- icon -->
      <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Modern Light Theme -->
    <style>
        :root{
            --primary:#2563eb;
            --primary-hover:#1e4ed8;
            --secondary:#f97316;
            --secondary-hover:#ea580c;
            --text-dark:#1e293b;
            --text-light:#64748b;
            --bg-light:#f9fafb;
            --bg-panel:#ffffff;
            --border:#e2e8f0;
            --shadow:0 8px 24px rgba(0,0,0,.08);
        }

        body{
            font-family: "Inter", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            background: var(--bg-light);
            color: var(--text-dark);
            min-height:100vh;
            display:flex;flex-direction:column;
        }

        /* Navbar */
        .navbar{
            background:#fff !important;
            border-bottom:1px solid var(--border);
            box-shadow: var(--shadow);
        }
        .navbar .nav-link{
            color: var(--text-dark);
            font-weight:600;
            position:relative;
        }
         .navbar .nav-item{
            margin-right: .75rem; /* tạo khoảng cách giữa các item */
        }
        .navbar .nav-link:hover,
        .navbar .nav-link.active{
            color:#fff;
            background: var(--primary);
            border-radius:6px;
        }
        .brand-text{
            font-weight:800;
            font-size:1.2rem;
            color: var(--primary);
        }

        /* Đồng bộ chữ dropdown với nav-link */
        .navbar .dropdown-menu .dropdown-item {
            font-weight:600;
            color: var(--text-dark);
        }
        .navbar .dropdown-menu .dropdown-item:hover,
        .navbar .dropdown-menu .dropdown-item:focus {
            background: var(--primary);
            color:#fff;
        }
        .navbar .dropdown-menu .dropdown-item.active {
            background: var(--primary);
            color:#fff;
            font-weight:600;
        }

        /* Cart */
        .cart-badge{
            position:absolute;top:-8px;right:-12px;
            background: var(--secondary);
            color:#fff;font-weight:700;font-size:.72rem;
            padding:.15rem .4rem;border-radius:999px;
        }

        /* Panel */
        .panel{
            margin:42px auto 56px;
            background: rgba(255, 255, 255, 0.3);
            border:1px solid rgba(255, 255, 255, 0.3);
            border-radius:20px;
            padding:32px;
            box-shadow: var(--shadow);
        }
        .panel h1,.panel h2{font-weight:800;color:black}
         /* chatbot */
         .chat-float-btn {
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #0d6efd, #6610f2);
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    font-weight: bold;
    box-shadow: 0 6px 15px rgba(0,0,0,0.25);
    z-index: 999;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    text-decoration: none;
}
.chat-float-btn:hover {
    transform: scale(1.15);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}
        /* Footer */
        footer{
            background:#fff;
            border-top:1px solid var(--border);
            color: var(--text-light);
        }
        footer a{color:var(--primary);font-weight:600;text-decoration:none}
        footer a:hover{text-decoration:underline}
    </style>

    @stack('styles')
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="brand-wrap d-flex align-items-center gap-2 text-decoration-none" href="{{ route('welcome') }}">
                <div class="brand-text">Bike Store</div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            @php
                $isAdmin  = auth()->check() && auth()->user()->role === 'admin';
                $cartItems = session('cart', []);
                $cartQty = is_array($cartItems) ? collect($cartItems)->sum('quantity') : 0;
            @endphp

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto ms-3">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('welcome') ? 'active' : '' }}" href="{{ route('welcome') }}">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Danh mục</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Sản phẩm</a></li>
                    
                    {{-- ADMIN MENU --}}
                    @if($isAdmin)
                        <!-- Quản trị -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->is('admin/orders*') || request()->is('admin/users*') || request()->is('admin/reviews*') ? 'active' : '' }}"
                               href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Quản trị
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">Quản lý đơn hàng</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Quản lý người dùng</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">Quản lý đánh giá</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}">Quản lý voucher</a></li>
                            </ul>
                        </li>

                        <!-- Thống kê -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->is('admin/reports*') || request()->is('admin/revenue*') ? 'active' : '' }}"
                               href="#" id="reportDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Thống kê
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">Báo cáo</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('admin.revenue.*') ? 'active' : '' }}" href="{{ route('admin.revenue.index') }}">Doanh thu</a></li>
                            </ul>
                        </li>
                        <!-- Marketing -->
                         <!-- Marketing & Chiến lược -->
<li class="nav-item">
    <a class="nav-link {{ request()->is('admin/marketing*') ? 'active' : '' }}" 
       href="{{ route('admin.marketing.index') }}">
        Marketing & Chiến lược
    </a>
</li>

                        

                    @endif

                    {{-- CUSTOMER MENU --}}
                    @unless($isAdmin)
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}" href="{{ route('news.index') }}">Tin tức & Voucher</a></li>
                    <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('about.*') ? 'active' : '' }}" href="{{ route('aboutUs.index') }}">
        Về chúng tôi
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.index') }}">
        Liên hệ
    </a>
</li>


                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Đơn hàng</a></li>
                        {{-- Giỏ hàng với icon --}}
    <li class="nav-item ms-3">
        <a class="nav-link cart-link {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">
            <i class="fas fa-shopping-cart"></i>
            @if($cartQty > 0)
                <span class="cart-badge">{{ $cartQty }}</span>
            @endif
        </a>
    </li>
                         
                    @endunless
                </ul>

                <!-- USER -->
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button"
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <strong>{{ Auth::user()->name }}</strong>
                                @if(!empty(Auth::user()->role))
                                    <span class="badge bg-primary ms-2 text-uppercase">{{ Auth::user()->role }}</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(Auth::user()->role === 'admin')
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Bảng điều khiển</a></li>
                                @else
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Hồ sơ cá nhân</a></li>    
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Đăng xuất</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item me-2"><a class="btn btn-outline-primary btn-sm btn-auth" href="{{ route('login') }}">Đăng nhập</a></li>
                        <li class="nav-item"><a class="btn btn-primary btn-sm btn-auth" href="{{ route('register') }}">Đăng ký</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    {{-- FLOATING CHAT BUTTON (Chỉ user mới thấy) --}}
@unless($isAdmin)
    <!-- Nút mở chat -->
<div id="chatToggle" 
     style="position: fixed; bottom: 20px; right: 20px; 
            width: 60px; height: 60px; border-radius: 50%; 
            background: linear-gradient(135deg, #0d6efd, #6610f2); 
            color: white; display: flex; align-items: center; justify-content: center; 
            cursor: pointer; z-index: 9999;">
    <i class="fa-solid fa-comments fa-lg"></i>
</div>

<!-- Hộp chat -->
<div id="chatBox" class="card shadow" 
     style="position: fixed; bottom: 90px; right: 20px; 
            width: 320px; height: 420px; display: none; 
            flex-direction: column; z-index: 9999; border-radius: 12px; overflow: hidden;">
    
    <!-- Header -->
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-2 px-3">
        <span><i class="fa-solid fa-robot me-1"></i> Chatbot</span>
        <button id="chatClose" type="button" class="btn btn-sm btn-light">×</button>
    </div>

    <!-- Body -->
    <div class="d-flex flex-column" style="height: calc(100% - 42px);">
        <div id="messages" class="flex-grow-1 overflow-auto p-2" style="font-size: 14px; background:#f8f9fa;"></div>

        <!-- Form -->
        <form id="chatForm" class="d-flex p-2 border-top bg-white">
            @csrf
            <input type="text" id="messageInput" 
                   class="form-control form-control-sm me-1" 
                   placeholder="Nhập tin nhắn..." autocomplete="off">
            <button class="btn btn-sm btn-primary" type="submit">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>


@endunless

    <!-- CONTENT -->
    <main class="container container-main">
        <section class="panel">
            @yield('content')
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="py-4 mt-auto">
        <div class="container text-center small">
            © {{ date('Y') }} <strong>Bike Store</strong>. All rights reserved.  
            • <a href="#">Chính sách bảo hành</a> • <a href="#">Liên hệ</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const chatToggle = document.getElementById('chatToggle');
    const chatBox = document.getElementById('chatBox');
    const chatClose = document.getElementById('chatClose');
    const form = document.getElementById('chatForm');
    const input = document.getElementById('messageInput');
    const messagesDiv = document.getElementById('messages');

    // ---------- Helpers ----------
    function timeNow() {
        return new Date().toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
    }

    function formatTime(t) {
        if (!t) return '';
        // t may be ISO string (from DB) or simple string
        try {
            if (typeof t === 'string' && t.includes('T')) {
                const d = new Date(t);
                return d.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
            }
            return t;
        } catch (e) {
            return t;
        }
    }

    function escapeHtml(unsafe) {
        if (!unsafe) return '';
        return unsafe
            .replaceAll('&','&amp;')
            .replaceAll('<','&lt;')
            .replaceAll('>','&gt;')
            .replaceAll('"','&quot;')
            .replaceAll("'",'&#039;')
            .replaceAll('\n','<br>');
    }

    // Append a "typing" placeholder for bot; returns the element so we can remove it
    function appendTyping() {
        const wrap = document.createElement('div');
        wrap.className = 'd-flex mb-2 justify-content-start typing-row';
        wrap.innerHTML = `
            <div class="bg-light text-dark py-1 px-2 rounded-3 d-flex align-items-center" style="max-width:70%;">
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                <small class="text-muted">Bot đang trả lời...</small>
            </div>
        `;
        messagesDiv.appendChild(wrap);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
        return wrap;
    }

    // Append message (user or bot). Bot messages are rendered as HTML (so product cards can show)
    function appendMessage(msg) {
        const wrap = document.createElement('div');
        wrap.className = 'd-flex mb-2 ' + (msg.sender === 'user' ? 'justify-content-end' : 'justify-content-start');

        if (msg.sender === 'user') {
            const safe = escapeHtml(msg.content);
            wrap.innerHTML = `
                <div class="bg-primary text-white py-1 px-2 rounded-3" style="max-width:75%;">
                    ${safe}
                    <div class="small text-white-50 mt-1">${formatTime(msg.created_at || timeNow())}</div>
                </div>`;
        } else {
            // Bot: allow HTML (server should produce safe HTML)
            const html = msg.content || '';
            wrap.innerHTML = `
                <div class="bg-light text-dark py-1 px-2 rounded-3" style="max-width:75%;">
                    ${html}
                    <div class="small text-muted mt-1">${formatTime(msg.created_at || timeNow())}</div>
                </div>`;
        }

        messagesDiv.appendChild(wrap);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }

    // ---------- Load history ----------
    async function loadMessages() {
        messagesDiv.innerHTML = '';
        try {
            const res = await fetch("{{ route('chat.fetch') }}", {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error('Fetch failed: ' + res.status);
            const msgs = await res.json();
            // msgs expected as array of { sender, content, created_at }
            msgs.forEach(m => appendMessage(m));
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        } catch (err) {
            console.error('Lỗi tải lịch sử chat:', err);
            messagesDiv.innerHTML = `<div class="text-muted small">Không tải được lịch sử. Vui lòng thử lại.</div>`;
        }
    }

    // ---------- Open / Close ----------
    chatToggle.addEventListener('click', async () => {
        // show
        chatBox.style.display = 'flex';
        await loadMessages();
        input.focus();
    });
    chatClose.addEventListener('click', () => {
        chatBox.style.display = 'none';
    });

    // ---------- Send message ----------
    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;

        // append user immediately
        appendMessage({ sender: 'user', content: text, created_at: timeNow() });
        input.value = '';
        input.focus();

        // show typing placeholder
        const typingEl = appendTyping();

        try {
            const res = await fetch("{{ route('chat.send') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ message: text })
            });

            // remove typing
            typingEl.remove();

            if (!res.ok) {
                // show error bubble from bot
                appendMessage({ sender: 'bot', content: '⚠️ Lỗi máy chủ. Vui lòng thử lại sau.', created_at: timeNow() });
                return;
            }

            const json = await res.json();

            // server returns json.bot (saved Message) — render it
            if (json && json.bot) {
                // If server returns bot as object with content and created_at, pass it directly
                appendMessage({
                    sender: 'bot',
                    content: json.bot.content || (typeof json.bot === 'string' ? json.bot : ''),
                    created_at: json.bot.created_at || timeNow()
                });
            } else {
                appendMessage({ sender: 'bot', content: 'Xin lỗi, bot không phản hồi được.', created_at: timeNow() });
            }
        } catch (err) {
            console.error('Lỗi gửi chat:', err);
            typingEl.remove();
            appendMessage({ sender: 'bot', content: '⚠️ Lỗi mạng, thử lại sau.', created_at: timeNow() });
        }
    });

    // Optional: press Esc to close chat
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') chatBox.style.display = 'none';
    });
});
</script>



</body>
</html>
