<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — florence. CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) ?: time() }}">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="page-kicker">FLORENCE. · PORTFOLIO CMS</div>
        <h1 class="page-title" style="margin-bottom: 8px;">Welcome back<span style="color: var(--berry);">.</span></h1>
        <p style="font-size: 14px; color: var(--muted); margin-bottom: 24px;">
            Sign in to update your portfolio profile, about cards, toolkit, projects, journey, and beyond the screen.
        </p>

        @if($errors->any())
            <div class="alert alert--error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="form-stack">
            @csrf
            <div class="field">
                <label for="email">Admin Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="username" required autofocus>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <label class="checkbox-row">
                <input type="checkbox" name="remember" value="1">
                <span>Keep me signed in</span>
            </label>

            <button type="submit" class="btn btn--primary" style="width: 100%; padding: 13px;">
                Enter Dashboard &rarr;
            </button>
        </form>

        <div style="margin-top: 22px; padding-top: 16px; border-top: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center; font-size: 12.5px; color: var(--muted);">
            <a href="{{ route('portfolio.index') }}">&larr; Back to Portfolio</a>
            <span style="font-family: var(--font-mono); font-size: 11px;">Laravel + MySQL</span>
        </div>
    </div>
</body>
</html>
