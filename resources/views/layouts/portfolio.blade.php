<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'florence. — Portfolio')</title>
    <meta name="description" content="{{ $profile->subheadline ?? 'I create, explore, and build digital experiences.' }}">
    <meta property="og:title" content="florence. — Portfolio">
    <meta property="og:description" content="{{ $profile->hero_bio ?: 'I turn ideas into websites that feel personal and work properly.' }}">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='18' fill='%23bd387b'/%3E%3Ctext x='50%25' y='55%25' dominant-baseline='middle' text-anchor='middle' font-family='Georgia,serif' font-style='italic' font-weight='700' font-size='36' fill='%23ffffff'%3Ef.%3C/text%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,300..800&family=Instrument+Serif:ital@0;1&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/florence.css') }}?v={{ filemtime(public_path('css/florence.css')) ?: time() }}">
</head>
<body>
    @yield('content')

    <script src="{{ asset('js/florence.js') }}?v={{ filemtime(public_path('js/florence.js')) ?: time() }}" defer></script>
</body>
</html>
