@php
    $journeyTotal = $journeys->count();
@endphp

<section id="journey" data-section="journey" class="fl-section fl-section--pink-grad fl-journey">
    <div class="fl-container fl-journey__grid">
        {{-- Requirement #4: Vertical Line & Dots animate straight UP from bottom, then text transitions from bottom --}}
        <div class="fl-journey__left">
            <div class="fl-timeline" data-journey-timeline>
                <div class="fl-timeline__line" aria-hidden="true"></div>

                <ol class="fl-timeline__list">
                    @foreach($journeys as $index => $item)
                        @php
                            // Reverse index so bottom node animates first as the line rises straight up from the bottom
                            $fromBottomIndex = max(0, $journeyTotal - 1 - $index);
                        @endphp
                        <li
                            class="fl-timeline__item"
                            data-timeline-item
                            style="--from-bottom: {{ $fromBottomIndex }}; --from-top: {{ $index }};"
                        >
                            <span class="fl-timeline__dot" aria-hidden="true"></span>

                            <div class="fl-timeline__content">
                                <span class="fl-timeline__year">{{ $item->period }}</span>
                                <h3 class="fl-timeline__heading">{{ $item->title }}</h3>
                                <p class="fl-timeline__desc">{{ $item->description }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>

        <div class="fl-journey__right fl-reveal-up" style="--delay: 160ms;">
            <p class="fl-eyebrow fl-eyebrow--right">05 &middot; The Story</p>

            <h2 class="fl-display fl-journey__title">
                <span class="text-berry">How</span> I<br>
                get<br>
                here?
            </h2>

            <p class="fl-journey__subtitle">Big dreams. Big sacrifices.</p>
        </div>
    </div>
</section>
