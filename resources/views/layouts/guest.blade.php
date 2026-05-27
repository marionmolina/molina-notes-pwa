<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0f172a">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; }
        body { font-family: 'DM Sans', sans-serif; background: #f1f5f9; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 1.5rem; }
        .auth-card { background: #fff; border-radius: 1.25rem; box-shadow: 0 4px 24px rgba(0,0,0,0.08); padding: 2.5rem; width: 100%; max-width: 420px; }
        .auth-logo { text-align: center; margin-bottom: 1.5rem; }
        .auth-logo-icon { font-size: 3rem; display: block; margin-bottom: 0.5rem; }
        .auth-logo-title { font-family: 'Sora', sans-serif; font-weight: 700; font-size: 1.25rem; color: #1e293b; }
        .auth-logo-sub { color: #94a3b8; font-size: 0.8rem; }

        /* Form elements */
        label { display: block; font-family: 'Sora', sans-serif; font-weight: 600; font-size: 0.75rem; color: #64748b; margin-bottom: 0.4rem; text-transform: uppercase; letter-spacing: 0.05em; }
        input[type="email"], input[type="password"], input[type="text"] { width: 100%; padding: 0.65rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 0.75rem; font-size: 0.9rem; font-family: 'DM Sans', sans-serif; outline: none; color: #1e293b; background: #f8fafc; transition: border-color 0.2s, box-shadow 0.2s; }
        input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.12); background: #fff; }
        .mt-4 { margin-top: 1rem; }
        .mt-6 { margin-top: 1.5rem; }

        /* Primary button */
        button[type="submit"] { display:block; width:100%; padding: 0.75rem 1.25rem; border-radius: 0.75rem; font-weight: 600; font-size: 0.875rem; font-family: 'Sora', sans-serif; color: #fff; border: none; cursor: pointer; background: linear-gradient(135deg, #1d4ed8, #3b82f6); box-shadow: 0 2px 8px rgba(29,78,216,0.25); transition: opacity 0.15s; margin-top: 1.5rem; text-align:center; }
        button[type="submit"]:hover { opacity: 0.9; }

        /* Links */
        a { color: #3b82f6; text-decoration: none; font-size: 0.875rem; }
        a:hover { text-decoration: underline; }

        /* Forgot password + flex row */
        .flex { display: flex; align-items: center; gap: 0.5rem; }
        .justify-end { display: block; text-align: center; margin-top: 1rem; }
        .items-center { align-items: center; }

        /* Checkbox */
        input[type="checkbox"] { width: 1rem; height: 1rem; accent-color: #3b82f6; }

        /* Errors */
        .text-red-600, [class*="text-red"] { color: #dc2626; font-size: 0.8rem; margin-top: 0.25rem; display: block; }
        .text-green-600 { color: #16a34a; font-size: 0.8rem; margin-bottom: 1rem; display: block; }

        /* Register / forgot links at bottom */
        .auth-bottom { text-align: center; margin-top: 1.25rem; font-size: 0.875rem; color: #64748b; }
        .auth-bottom a { color: #3b82f6; font-weight: 500; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-logo">
            <span class="auth-logo-icon">📝</span>
            <span class="auth-logo-title">Notes PWA</span><br>
            <span class="auth-logo-sub">by Marion C. Molina — 301</span>
        </div>
        {{ $slot }}
    </div>
</body>
</html>