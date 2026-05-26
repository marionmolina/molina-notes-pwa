<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes List</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0f172a">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: #f1f5f9; margin: 0; }
        h1, h2, th { font-family: 'Sora', sans-serif; }

        .btn-primary { display:inline-flex; align-items:center; gap:0.375rem; color:#fff; padding:0.6rem 1.25rem; border-radius:0.75rem; font-weight:600; font-size:0.875rem; font-family:'Sora',sans-serif; white-space:nowrap; border:none; cursor:pointer; transition:opacity 0.15s,transform 0.15s; background:linear-gradient(135deg,#1d4ed8,#3b82f6); box-shadow:0 2px 8px rgba(29,78,216,0.25); text-decoration:none; }
        .btn-primary:hover { opacity:0.88; transform:translateY(-1px); }
        .btn-cancel { display:inline-flex; align-items:center; background:#f1f5f9; color:#475569; padding:0.6rem 1.25rem; border-radius:0.75rem; font-weight:500; font-size:0.875rem; transition:background 0.15s; text-decoration:none; }
        .btn-cancel:hover { background:#e2e8f0; }
        .btn-view { display:inline-flex; align-items:center; gap:0.25rem; background:#dbeafe; color:#1e40af; padding:0.4rem 0.75rem; border-radius:0.5rem; font-weight:600; font-size:0.75rem; transition:background 0.15s; text-decoration:none; }
        .btn-view:hover { background:#bfdbfe; }
        .btn-edit { display:inline-flex; align-items:center; gap:0.25rem; background:#fef3c7; color:#92400e; padding:0.4rem 0.75rem; border-radius:0.5rem; font-weight:600; font-size:0.75rem; transition:background 0.15s; text-decoration:none; }
        .btn-edit:hover { background:#fde68a; }
        .btn-delete { display:inline-flex; align-items:center; gap:0.25rem; background:#fee2e2; color:#991b1b; padding:0.4rem 0.75rem; border-radius:0.5rem; font-weight:600; font-size:0.75rem; transition:background 0.15s; border:none; cursor:pointer; }
        .btn-delete:hover { background:#fecaca; }

        .form-label { display:block; font-family:'Sora',sans-serif; font-weight:600; font-size:0.75rem; color:#64748b; margin-bottom:0.4rem; text-transform:uppercase; letter-spacing:0.05em; }
        .form-input { width:100%; padding:0.65rem 1rem; border:1.5px solid #e2e8f0; border-radius:0.75rem; font-size:0.9rem; font-family:'DM Sans',sans-serif; transition:border-color 0.2s,box-shadow 0.2s; outline:none; color:#1e293b; background:#f8fafc; }
        .form-input:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,0.12); background:#fff; }
        .form-input.error { border-color:#ef4444; background:#fff5f5; }

        .alert-success { display:flex; align-items:center; justify-content:space-between; background:#f0fdf4; border:1.5px solid #86efac; color:#166534; padding:0.75rem 1rem; border-radius:0.75rem; margin-bottom:1rem; font-size:0.875rem; }
        .alert-error { display:flex; align-items:flex-start; justify-content:space-between; background:#fef2f2; border:1.5px solid #fca5a5; color:#991b1b; padding:0.75rem 1rem; border-radius:0.75rem; margin-bottom:1rem; font-size:0.875rem; }
        .alert-close { background:none; border:none; cursor:pointer; font-weight:700; font-size:1.1rem; line-height:1; margin-left:0.75rem; }

        .page-wrap { max-width:1000px; margin:0 auto; }
        .page-banner { position:relative; overflow:hidden; border-radius:1rem 1rem 0 0; padding:1.5rem 1.25rem 3rem; background:linear-gradient(135deg,#1e293b 0%,#0f4c81 60%,#1d4ed8 100%); }
        .page-card { background:#fff; border-radius:0 0 1rem 1rem; padding:1.25rem; box-shadow:0 4px 24px rgba(0,0,0,0.08); }

        /* Table — scrollable on mobile */
        .table-wrap { overflow-x:auto; border-radius:12px; border:1px solid #f1f5f9; -webkit-overflow-scrolling:touch; }
        .notes-table { width:100%; border-collapse:collapse; font-size:0.875rem; text-align:left; min-width:580px; }
        .notes-table thead tr { background:linear-gradient(90deg,#1e293b,#1d4ed8); }
        .notes-table th { padding:0.75rem 1rem; color:#fff; font-family:'Sora',sans-serif; font-size:0.72rem; text-transform:uppercase; letter-spacing:0.07em; font-weight:600; }
        .notes-table th:first-child { border-radius:10px 0 0 10px; }
        .notes-table th:last-child { border-radius:0 10px 10px 0; }
        .notes-table tbody tr { border-bottom:1px solid #f1f5f9; transition:background 0.15s; }
        .notes-table tbody tr:hover { background:#eff6ff; }
        .notes-table td { padding:0.85rem 1rem; color:#334155; vertical-align:middle; }

        .search-wrap { display:flex; gap:0.5rem; margin-bottom:1.25rem; }
        .search-input { flex:1; min-width:0; padding:0.6rem 1rem; border:1.5px solid #e2e8f0; border-radius:0.75rem; font-size:0.875rem; font-family:'DM Sans',sans-serif; background:#f8fafc; outline:none; transition:border-color 0.2s,box-shadow 0.2s; }
        .search-input:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,0.12); background:#fff; }

        .modal-overlay { position:fixed; inset:0; background:rgba(0,0,0,0.45); backdrop-filter:blur(3px); display:flex; align-items:center; justify-content:center; z-index:50; padding:1rem; }
        .modal-box { background:#fff; border-radius:1.25rem; padding:2rem; width:100%; max-width:360px; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,0.2); animation:popIn 0.22s cubic-bezier(0.34,1.56,0.64,1); }
        @keyframes popIn { from { transform:scale(0.8); opacity:0; } to { transform:scale(1); opacity:1; } }

        /* Navbar */
        .nav-bar { background:linear-gradient(135deg,#1e293b 0%,#1d4ed8 100%); box-shadow:0 2px 12px rgba(29,78,216,0.2); }
        .nav-inner { max-width:1200px; margin:0 auto; padding:0.75rem 1rem; display:flex; align-items:center; justify-content:space-between; gap:0.5rem; }
        .nav-brand { display:flex; align-items:center; gap:0.5rem; font-family:'Sora',sans-serif; font-weight:700; font-size:0.85rem; color:#fff; flex-shrink:0; }
        .nav-brand-sub { color:#93c5fd; font-weight:400; }
        .nav-links { display:flex; align-items:center; gap:0.35rem; flex-wrap:wrap; justify-content:flex-end; }
        .nav-link { color:#bfdbfe; font-size:0.8rem; font-weight:500; padding:0.35rem 0.75rem; border-radius:8px; text-decoration:none; transition:background 0.15s; white-space:nowrap; }
        .nav-link:hover { background:rgba(255,255,255,0.1); }
        .nav-link-active { color:#fff; font-weight:600; background:rgba(255,255,255,0.15); }
        .nav-btn { color:#bfdbfe; font-size:0.8rem; font-weight:500; padding:0.35rem 0.75rem; border-radius:8px; border:none; cursor:pointer; background:rgba(255,255,255,0.1); transition:background 0.15s; white-space:nowrap; }
        .nav-btn:hover { background:rgba(255,255,255,0.18); }
        .nav-user { color:#93c5fd; font-size:0.75rem; white-space:nowrap; }

        .install-btn { position:fixed; bottom:1.25rem; right:1.25rem; z-index:999; display:none; align-items:center; gap:0.5rem; background:linear-gradient(135deg,#1d4ed8,#3b82f6); color:#fff; padding:0.65rem 1.25rem; border-radius:0.75rem; font-weight:600; font-size:0.875rem; border:none; cursor:pointer; box-shadow:0 4px 12px rgba(29,78,216,0.35); }

        /* Mobile responsive */
        @media (max-width: 640px) {
            .nav-brand-sub { display:none; }
            .nav-user { display:none; }
            .page-banner { padding:1.25rem 1rem 2.5rem; }
            .page-banner h1 { font-size:1.4rem; }
            .page-card { padding:1rem; }
            .top-row { flex-direction:column; align-items:flex-start; gap:0.75rem; }
            .top-row .btn-primary { width:100%; justify-content:center; }
            .search-wrap { flex-direction:column; }
            .search-wrap .btn-primary,
            .search-wrap .btn-cancel { width:100%; justify-content:center; }
            .btn-actions { flex-direction:column; gap:0.35rem; }
            .btn-actions a,
            .btn-actions button,
            .btn-actions form { width:100%; }
            .btn-view, .btn-edit, .btn-delete { width:100%; justify-content:center; }
            .modal-box { padding:1.5rem; }
            .form-btns { flex-direction:column; }
            .form-btns .btn-primary,
            .form-btns .btn-cancel { width:100%; justify-content:center; }
            .install-btn { bottom:1rem; right:1rem; font-size:0.8rem; padding:0.55rem 1rem; }
        }
    </style>
</head>
<body>

    <nav class="nav-bar">
        <div class="nav-inner">
            <div class="nav-brand">
                <span style="font-size:1.3rem;">📝</span>
                Notes List <span class="nav-brand-sub">by Marion C. Molina — 301</span>
            </div>
            <div class="nav-links">
                @auth
                    <span class="nav-user">👤 {{ Auth::user()->name }}</span>
                    <a href="{{ route('notes_list.index') }}" class="nav-link nav-link-active">Notes List</a>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="nav-btn">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                    <a href="{{ route('register') }}" class="nav-link nav-link-active">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main style="max-width:1200px; margin:0 auto; padding:1.5rem 1rem;">
        @yield('content')
    </main>

    <button id="installBtn" class="install-btn">
        📲 Install App
    </button>

    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/service-worker.js');
        }
        let deferredPrompt;
        const installBtn = document.getElementById('installBtn');
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            installBtn.style.display = 'inline-flex';
        });
        installBtn.addEventListener('click', async () => {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            const result = await deferredPrompt.userChoice;
            if (result.outcome === 'accepted') {
                installBtn.style.display = 'none';
            }
            deferredPrompt = null;
        });
    </script>

</body>
</html>