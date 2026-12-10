<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Oops, we're lost! · florence.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg-top: #ffdce9;
            --bg-mid: #ffe8f1;
            --bg-bottom: #fff8fb;
            --plum: #4d1936;
            --mauve: #956980;
            --berry: #bd387b;
        }

        html, body {
            height: 100%;
            width: 100%;
            overflow-x: hidden;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(180deg, var(--bg-top) 0%, var(--bg-mid) 52%, var(--bg-bottom) 100%);
            color: var(--plum);
            overflow: hidden;
            padding: 28px 20px;
            -webkit-font-smoothing: antialiased;
        }

        /* Subtle Top-Left Brand Mark */
        .brand-corner {
            position: fixed;
            top: 22px;
            left: 28px;
            z-index: 20;
            display: inline-flex;
            align-items: center;
            gap: 2px;
            text-decoration: none;
            font-family: 'Fredoka', sans-serif;
            font-weight: 700;
            font-size: 1.32rem;
            color: var(--plum);
            letter-spacing: -0.02em;
            opacity: 0.9;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .brand-corner:hover {
            opacity: 1;
            transform: translateY(-1px);
        }

        .brand-corner span {
            color: var(--berry);
        }

        /* ==============================================================
           FLOATING WHITE CLOUD BUBBLES (Horizontal Motion-Blur Drift)
           ============================================================== */
        .sky-layer {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 1;
        }

        .white-bubble {
            position: absolute;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.78);
            box-shadow: 0 12px 32px rgba(242, 165, 200, 0.22);
            will-change: transform, filter;
        }

        /* Top-left pill bubble */
        .white-bubble--1 {
            top: 25%;
            left: 5%;
            width: clamp(120px, 16vw, 210px);
            height: clamp(46px, 6vw, 78px);
            animation: driftRightBlur 7.4s ease-in-out infinite;
        }

        /* Bottom-left pill bubble */
        .white-bubble--2 {
            bottom: 11%;
            left: 13%;
            width: clamp(110px, 14vw, 185px);
            height: clamp(40px, 5vw, 66px);
            opacity: 0.72;
            animation: driftLeftBlur 8.8s ease-in-out infinite;
            animation-delay: -2.2s;
        }

        /* Mid-right big pill bubble */
        .white-bubble--3 {
            top: 52%;
            right: 4%;
            width: clamp(160px, 21vw, 280px);
            height: clamp(58px, 7.2vw, 96px);
            opacity: 0.82;
            animation: driftLeftBlur 6.9s ease-in-out infinite;
            animation-delay: -1.1s;
        }

        /* Soft subtle upper-right pill bubble */
        .white-bubble--4 {
            top: 15%;
            right: 12%;
            width: clamp(86px, 10vw, 138px);
            height: clamp(32px, 4vw, 50px);
            opacity: 0.52;
            animation: driftRightBlur 9.5s ease-in-out infinite;
            animation-delay: -4.1s;
        }

        @keyframes driftRightBlur {
            0% {
                transform: translate3d(-26px, 0, 0) scaleX(1);
                filter: blur(2.5px);
            }
            25% {
                transform: translate3d(14px, -3px, 0) scaleX(1.07);
                filter: blur(6.5px);
            }
            50% {
                transform: translate3d(44px, 0, 0) scaleX(1);
                filter: blur(2.5px);
            }
            75% {
                transform: translate3d(8px, 3px, 0) scaleX(1.07);
                filter: blur(6.5px);
            }
            100% {
                transform: translate3d(-26px, 0, 0) scaleX(1);
                filter: blur(2.5px);
            }
        }

        @keyframes driftLeftBlur {
            0% {
                transform: translate3d(30px, 0, 0) scaleX(1);
                filter: blur(2.5px);
            }
            25% {
                transform: translate3d(-8px, 3px, 0) scaleX(1.08);
                filter: blur(7px);
            }
            50% {
                transform: translate3d(-44px, 0, 0) scaleX(1);
                filter: blur(2.5px);
            }
            75% {
                transform: translate3d(-6px, -3px, 0) scaleX(1.08);
                filter: blur(7px);
            }
            100% {
                transform: translate3d(30px, 0, 0) scaleX(1);
                filter: blur(2.5px);
            }
        }

        /* Cute Tiny Pastel Sparkles */
        .sparkle {
            position: absolute;
            animation: twinkle 3.6s ease-in-out infinite;
        }

        .sparkle--1 { top: 21%; left: 22%; animation-delay: 0s; }
        .sparkle--2 { top: 17%; right: 20%; animation-delay: -1.3s; }
        .sparkle--3 { bottom: 26%; left: 30%; animation-delay: -2.1s; }
        .sparkle--4 { bottom: 30%; right: 25%; animation-delay: -0.7s; }

        @keyframes twinkle {
            0%, 100% { opacity: 0.35; transform: scale(0.85) rotate(0deg); }
            50% { opacity: 1; transform: scale(1.18) rotate(12deg); }
        }

        /* ==============================================================
           CENTER STAGE: 4 [FLOATING BUNNY] 4 + COPY + BUTTON
           ============================================================== */
        .lost-stage {
            position: relative;
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            max-width: 780px;
            width: 100%;
        }

        .hero-404 {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            user-select: none;
        }

        .digit-4 {
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-weight: 700;
            font-size: clamp(7.8rem, 21vw, 15.5rem);
            line-height: 0.88;
            color: rgba(255, 252, 254, 0.92);
            text-shadow:
                0 10px 30px rgba(235, 148, 189, 0.24),
                0 0 2px rgba(255, 255, 255, 0.95);
            letter-spacing: -0.04em;
        }

        .digit-4--left {
            margin-right: clamp(-52px, -5.2vw, -22px);
        }

        .digit-4--right {
            margin-left: clamp(-46px, -4.6vw, -18px);
        }

        /* Floating Bunny Container */
        .bunny-wrap {
            position: relative;
            z-index: 4;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: clamp(165px, 24vw, 255px);
        }

        .bunny-img {
            width: 100%;
            height: auto;
            display: block;
            pointer-events: none;
            filter: drop-shadow(0 14px 20px rgba(190, 96, 140, 0.14));
            animation: bunnyFloat 3.4s ease-in-out infinite;
            will-change: transform;
        }

        .bunny-shadow {
            width: 48%;
            height: 14px;
            margin-top: 8px;
            border-radius: 50%;
            background: radial-gradient(ellipse at center, rgba(226, 134, 176, 0.42) 0%, rgba(226, 134, 176, 0) 72%);
            animation: shadowBreath 3.4s ease-in-out infinite;
            will-change: transform, opacity;
        }

        @keyframes bunnyFloat {
            0%, 100% {
                transform: translateY(0px) rotate(-1.5deg);
            }
            50% {
                transform: translateY(-20px) rotate(2.5deg);
            }
        }

        @keyframes shadowBreath {
            0%, 100% {
                transform: scale(1);
                opacity: 0.85;
            }
            50% {
                transform: scale(0.76);
                opacity: 0.38;
            }
        }

        /* Heading & Subtext */
        .lost-title {
            font-family: 'Fredoka', 'Nunito', sans-serif;
            font-weight: 700;
            font-size: clamp(1.75rem, 3.8vw, 2.55rem);
            color: var(--plum);
            letter-spacing: -0.015em;
            margin-top: 12px;
            margin-bottom: 10px;
        }

        .lost-copy {
            font-size: clamp(0.95rem, 1.4vw, 1.08rem);
            font-weight: 600;
            color: var(--mauve);
            line-height: 1.55;
            max-width: 360px;
            margin-bottom: 26px;
        }

        /* Back to Home Pill Button */
        .btn-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 28px;
            border-radius: 999px;
            background: #ffffff;
            color: var(--plum);
            text-decoration: none;
            font-family: 'Nunito', sans-serif;
            font-size: 0.96rem;
            font-weight: 800;
            box-shadow:
                0 10px 26px rgba(196, 86, 139, 0.16),
                0 2px 6px rgba(77, 25, 54, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.9);
            transition:
                transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.28s ease,
                color 0.2s ease;
        }

        .btn-home:hover {
            transform: translateY(-3px) scale(1.02);
            color: var(--berry);
            box-shadow:
                0 16px 34px rgba(189, 56, 123, 0.24),
                0 4px 10px rgba(77, 25, 54, 0.08);
        }

        .btn-home:active {
            transform: translateY(-1px) scale(0.99);
        }

        @media (prefers-reduced-motion: reduce) {
            .white-bubble,
            .bunny-img,
            .bunny-shadow,
            .sparkle {
                animation: none !important;
            }
        }
    </style>
</head>
<body>
    <a href="{{ url('/') }}" class="brand-corner" aria-label="florence home">
        florence<span>.</span>
    </a>

    {{-- Animated White Motion-Blur Bubbles + Tiny Sparkles --}}
    <div class="sky-layer" aria-hidden="true">
        <div class="white-bubble white-bubble--1"></div>
        <div class="white-bubble white-bubble--2"></div>
        <div class="white-bubble white-bubble--3"></div>
        <div class="white-bubble white-bubble--4"></div>

        {{-- Tiny 4-point sparkles matching the reference --}}
        <svg class="sparkle sparkle--1" width="14" height="14" viewBox="0 0 16 16" fill="none">
            <path d="M8 0.5L9.8 6.2L15.5 8L9.8 9.8L8 15.5L6.2 9.8L0.5 8L6.2 6.2L8 0.5Z" fill="#e592b6"/>
        </svg>
        <svg class="sparkle sparkle--2" width="11" height="11" viewBox="0 0 16 16" fill="none">
            <path d="M8 1L9.6 6.4L15 8L9.6 9.6L8 15L6.4 9.6L1 8L6.4 6.4L8 1Z" stroke="#e592b6" stroke-width="1.4" fill="none"/>
        </svg>
        <svg class="sparkle sparkle--3" width="13" height="13" viewBox="0 0 16 16" fill="none">
            <path d="M8 1L9.6 6.4L15 8L9.6 9.6L8 15L6.4 9.6L1 8L6.4 6.4L8 1Z" stroke="#e592b6" stroke-width="1.5" fill="none"/>
        </svg>
        <svg class="sparkle sparkle--4" width="10" height="10" viewBox="0 0 16 16" fill="none">
            <path d="M8 0.5L9.8 6.2L15.5 8L9.8 9.8L8 15.5L6.2 9.8L0.5 8L6.2 6.2L8 0.5Z" fill="#eeadc9"/>
        </svg>
    </div>

    <main class="lost-stage">
        <div class="hero-404" aria-label="404">
            <span class="digit-4 digit-4--left" aria-hidden="true">4</span>

            {{-- Exact Transparent Floating Rabbit Image --}}
            <div class="bunny-wrap">
                <img
                    src="{{ asset('images/404-bunny.png') }}?v={{ filemtime(public_path('images/404-bunny.png')) ?: time() }}"
                    alt="Cute floating white rabbit wearing pink headphones"
                    class="bunny-img"
                >
                <div class="bunny-shadow" aria-hidden="true"></div>
            </div>

            <span class="digit-4 digit-4--right" aria-hidden="true">4</span>
        </div>

        <h1 class="lost-title">Oops, we&rsquo;re lost!</h1>
        <p class="lost-copy">
            This page isn&rsquo;t here. Let&rsquo;s get you back<br>
            somewhere cozy...
        </p>

        <a href="{{ url('/') }}" class="btn-home">
            <span aria-hidden="true">&larr;</span>
            <span>Back to home</span>
        </a>
    </main>
</body>
</html>
