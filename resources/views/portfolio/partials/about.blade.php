@php
    $aboutParagraphs = collect(preg_split('/\n\s*\n/', trim($profile->about_story ?? '')))
        ->map(fn ($p) => trim($p))
        ->filter()
        ->values();

    if ($aboutParagraphs->isEmpty()) {
        $aboutParagraphs = collect([
            "I'm a student who builds things for the web. I like it when a page is useful and also has a point of view.",
            "Through design projects and programming, I enjoy turning ideas into meaningful digital experiences while continuously learning, experimenting, and growing.",
        ]);
    }

    // Preset organic cluster coordinates (percentage-based for desktop, responsive flex on mobile)
    // Matches the exact 3-row staggered bubble arrangement in Slide 2
    $bubbleLayout = [
        ['size' => 'lg', 'row' => 1, 'floatSpeed' => 1.05, 'floatAmp' => 7.5, 'phase' => 0.0],
        ['size' => 'sm', 'row' => 1, 'floatSpeed' => 0.88, 'floatAmp' => 6.0, 'phase' => 1.2],
        ['size' => 'md', 'row' => 1, 'floatSpeed' => 1.12, 'floatAmp' => 7.0, 'phase' => 2.5],
        ['size' => 'md', 'row' => 2, 'floatSpeed' => 0.95, 'floatAmp' => 8.0, 'phase' => 0.7],
        ['size' => 'md', 'row' => 2, 'floatSpeed' => 1.18, 'floatAmp' => 6.5, 'phase' => 3.1],
        ['size' => 'md', 'row' => 2, 'floatSpeed' => 0.85, 'floatAmp' => 7.5, 'phase' => 4.2],
        ['size' => 'md', 'row' => 3, 'floatSpeed' => 1.02, 'floatAmp' => 7.0, 'phase' => 1.9],
        ['size' => 'xl', 'row' => 3, 'floatSpeed' => 0.92, 'floatAmp' => 8.5, 'phase' => 5.0],
    ];
@endphp

<section id="about" data-section="about" class="fl-section fl-about">
    <div class="fl-container">
        <div class="fl-about__top">
            <div class="fl-about__copy fl-reveal-up">
                <p class="fl-eyebrow">02 &middot; About Me</p>

                <h2 class="fl-display fl-about__title">
                    Two sides,<br>
                    <span class="text-berry">one</span> person
                </h2>

                <div class="fl-about__paragraphs">
                    @foreach($aboutParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            {{-- Requirement #1: Interactive Floating Character Bubbles with Cursor Proximity Scaling --}}
            <div class="fl-bubbles-stage" data-bubble-stage aria-label="Character traits">
                <div class="fl-bubbles-row fl-bubbles-row--1">
                    @foreach(array_slice($characterTraits, 0, 3) as $idx => $trait)
                        @php $meta = $bubbleLayout[$idx] ?? ['size' => 'md', 'floatSpeed' => 1, 'floatAmp' => 7, 'phase' => $idx]; @endphp
                        <span
                            class="fl-bubble fl-bubble--{{ $meta['size'] }}"
                            data-bubble
                            data-speed="{{ $meta['floatSpeed'] }}"
                            data-amp="{{ $meta['floatAmp'] }}"
                            data-phase="{{ $meta['phase'] }}"
                        >
                            <span class="fl-bubble__shine" aria-hidden="true"></span>
                            <span class="fl-bubble__label">{{ $trait }}</span>
                        </span>
                    @endforeach
                </div>

                <div class="fl-bubbles-row fl-bubbles-row--2">
                    @foreach(array_slice($characterTraits, 3, 3) as $offset => $trait)
                        @php
                            $idx = $offset + 3;
                            $meta = $bubbleLayout[$idx] ?? ['size' => 'md', 'floatSpeed' => 1, 'floatAmp' => 7, 'phase' => $idx];
                        @endphp
                        <span
                            class="fl-bubble fl-bubble--{{ $meta['size'] }}"
                            data-bubble
                            data-speed="{{ $meta['floatSpeed'] }}"
                            data-amp="{{ $meta['floatAmp'] }}"
                            data-phase="{{ $meta['phase'] }}"
                        >
                            <span class="fl-bubble__shine" aria-hidden="true"></span>
                            <span class="fl-bubble__label">{{ $trait }}</span>
                        </span>
                    @endforeach
                </div>

                <div class="fl-bubbles-row fl-bubbles-row--3">
                    @foreach(array_slice($characterTraits, 6) as $offset => $trait)
                        @php
                            $idx = $offset + 6;
                            $meta = $bubbleLayout[$idx] ?? ['size' => 'md', 'floatSpeed' => 1, 'floatAmp' => 7, 'phase' => $idx];
                        @endphp
                        <span
                            class="fl-bubble fl-bubble--{{ $meta['size'] }}"
                            data-bubble
                            data-speed="{{ $meta['floatSpeed'] }}"
                            data-amp="{{ $meta['floatAmp'] }}"
                            data-phase="{{ $meta['phase'] }}"
                        >
                            <span class="fl-bubble__shine" aria-hidden="true"></span>
                            <span class="fl-bubble__label">{{ $trait }}</span>
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Dual Identity Cards matching Slide 2 (Interactive Hover Reveal like Section 03, Non-Table) --}}
        <div class="fl-sides-grid">
            <article class="fl-side-card fl-side-card--personal fl-reveal-up" style="--delay: 80ms;">
                <header class="fl-side-card__head">
                    <h3>Personal side</h3>
                    <p>Who I am beyond my work.</p>
                </header>
                <hr class="fl-side-card__rule">
                <ul class="fl-side-card__list">
                    @foreach($personalSideItems as $idx => $item)
                        @php
                            $title = is_array($item) ? ($item['title'] ?? '') : $item;
                            $type = is_array($item) ? ($item['type'] ?? 'list') : 'list';
                            $bullets = is_array($item) ? ($item['items'] ?? []) : [];
                            $quoteText = is_array($item) ? ($item['text'] ?? '') : '';
                        @endphp
                        <li class="fl-side-item" data-side-item tabindex="0" style="--item-index: {{ $idx }};">
                            <div class="fl-side-item__head">
                                <span class="fl-side-item__title">{{ $title }}</span>
                                <span class="fl-side-item__hint" aria-hidden="true">+</span>
                            </div>

                            @if($type === 'quote' && $quoteText)
                                <div class="fl-side-item__body">
                                    <div class="fl-side-item__inner">
                                        <p class="fl-side-item__quote">{{ $quoteText }}</p>
                                    </div>
                                </div>
                            @elseif(!empty($bullets))
                                <div class="fl-side-item__body">
                                    <div class="fl-side-item__inner">
                                        <ul class="fl-side-item__bullets">
                                            @foreach($bullets as $bullet)
                                                <li>{{ $bullet }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </article>

            <article class="fl-side-card fl-side-card--professional fl-reveal-up" style="--delay: 180ms;">
                <header class="fl-side-card__head">
                    <h3>Professional side</h3>
                    <p>What I can create and contribute.</p>
                </header>
                <hr class="fl-side-card__rule">
                <ul class="fl-side-card__list">
                    @foreach($professionalSideItems as $idx => $item)
                        @php
                            $title = is_array($item) ? ($item['title'] ?? '') : $item;
                            $type = is_array($item) ? ($item['type'] ?? 'list') : 'list';
                            $bullets = is_array($item) ? ($item['items'] ?? []) : [];
                            $quoteText = is_array($item) ? ($item['text'] ?? '') : '';
                        @endphp
                        <li class="fl-side-item" data-side-item tabindex="0" style="--item-index: {{ $idx }};">
                            <div class="fl-side-item__head">
                                <span class="fl-side-item__title">{{ $title }}</span>
                                <span class="fl-side-item__hint" aria-hidden="true">+</span>
                            </div>

                            @if($type === 'quote' && $quoteText)
                                <div class="fl-side-item__body">
                                    <div class="fl-side-item__inner">
                                        <p class="fl-side-item__quote">{{ $quoteText }}</p>
                                    </div>
                                </div>
                            @elseif(!empty($bullets))
                                <div class="fl-side-item__body">
                                    <div class="fl-side-item__inner">
                                        <ul class="fl-side-item__bullets">
                                            @foreach($bullets as $bullet)
                                                <li>{{ $bullet }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </article>
        </div>
    </div>
</section>
