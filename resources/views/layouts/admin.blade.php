<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') — florence. CMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) ?: time() }}">
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div>
                <div class="admin-brand">
                    <div class="admin-brand__title">florence<span>.</span> CMS</div>
                    <div class="admin-brand__sub">Portfolio Admin Panel</div>
                </div>

                <ul class="admin-nav">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                            <span>00 · Overview</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.profile.edit') }}" class="{{ request()->routeIs('admin.profile.*') ? 'is-active' : '' }}">
                            <span>01–02 · Profile &amp; About</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.skills.index') }}" class="{{ request()->routeIs('admin.skills.*') ? 'is-active' : '' }}">
                            <span>03 · My Toolkit</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'is-active' : '' }}">
                            <span>04 · Selected Works</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.journeys.index') }}" class="{{ request()->routeIs('admin.journeys.*') ? 'is-active' : '' }}">
                            <span>05 · My Journey</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.moments.index') }}" class="{{ request()->routeIs('admin.moments.*') ? 'is-active' : '' }}">
                            <span>06 · Beyond the Screen</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="admin-sidebar__footer">
                <a href="{{ route('portfolio.index') }}" target="_blank" class="btn btn--ghost-light btn--sm">
                    View Live Portfolio &nearr;
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn--primary btn--sm" style="width: 100%;">Sign Out</button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
            @if(session('success'))
                <div class="alert alert--success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert--error">
                    <strong>Periksa kembali input Anda:</strong> {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
