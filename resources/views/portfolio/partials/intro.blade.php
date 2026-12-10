<section id="intro" data-section="intro" class="fl-section fl-intro">
    <div class="fl-intro__glow" aria-hidden="true"></div>

    <div class="fl-container fl-intro__grid">
        <div class="fl-intro__left">
            <div class="fl-intro__top">
                <p class="fl-eyebrow fl-eyebrow--pt fl-reveal-up" style="--delay: 0ms;">01 &middot; Introduction</p>

                <p class="fl-intro__tagline fl-reveal-up" style="--delay: 90ms;">
                    I create, explore, and<br>
                    build digital experiences.
                </p>

                <div class="fl-intro__bio fl-reveal-up" style="--delay: 170ms;">
                    <strong>{{ $profile->roles_bar ?: 'Developer in progress, creative thinker, curious mind.' }}</strong>
                    <span>{{ $profile->hero_bio ?: 'I turn ideas into websites that feel personal and work properly.' }}</span>
                </div>
            </div>

            <h1 class="fl-intro__headline fl-reveal-up" style="--delay: 250ms;">
                <span class="fl-intro__hello">HELLO, I&rsquo;M</span>
                <span class="fl-intro__name">{{ strtoupper(rtrim($profile->brand_name ?? 'FLORENCE', '.')) }}.</span>
            </h1>
        </div>

        <div class="fl-intro__right fl-reveal-up" style="--delay: 160ms;">
            <div class="fl-portrait-stage">
                <div class="fl-portrait-back" aria-hidden="true"></div>

                <figure class="fl-portrait-card">
                    <img
                        src="{{ $profile->avatar_url }}"
                        alt="Portrait of {{ rtrim($profile->brand_name ?? 'Florence', '.') }}"
                        class="fl-portrait-card__img"
                    >
                </figure>

                {{-- Soft Organic Pink Ribbon Wave matching PPT Slide 1 --}}
                <svg class="fl-portrait-wave" viewBox="0 0 440 160" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <defs>
                        <linearGradient id="flWaveGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#F1A9CA" />
                            <stop offset="55%" stop-color="#E78CB7" />
                            <stop offset="100%" stop-color="#F7C7DF" stop-opacity="0.88" />
                        </linearGradient>
                    </defs>
                    <path d="M26 98C78 130 144 126 206 72C264 22 332 10 398 58C416 71 428 90 434 114C376 146 312 126 248 112C176 96 106 164 46 144C30 138 22 120 26 98Z" fill="url(#flWaveGrad)"/>
                </svg>
            </div>
        </div>
    </div>
</section>
