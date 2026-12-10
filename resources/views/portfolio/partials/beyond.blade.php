@php
    // Assign the 4 bento slots matching Slide 6 exact grid geometry
    $bentoSlots = [
        0 => ['slot' => 'tall',   'tilt' => '-2.2deg', 'align' => 'bottom'],
        1 => ['slot' => 'wide',   'tilt' => '1.8deg',  'align' => 'top'],
        2 => ['slot' => 'square-1', 'tilt' => '-2.5deg', 'align' => 'top'],
        3 => ['slot' => 'square-2', 'tilt' => '2.4deg',  'align' => 'top'],
    ];
@endphp

<section id="beyond" data-section="beyond" class="fl-section fl-beyond">
    <div class="fl-container">
        <div class="fl-beyond__head fl-reveal-up">
            <p class="fl-eyebrow">06 &middot; Beyond the screen</p>
            <h2 class="fl-display fl-beyond__title">
                Off the <span class="fl-serif-accent text-berry">clock.</span>
            </h2>
        </div>

        {{-- Requirement #5: Frames enlarge & tilt playfully as cursor approaches/hovers --}}
        <div class="fl-beyond-grid" data-beyond-grid>
            @foreach($moments->take(4) as $index => $moment)
                @php
                    $meta = $bentoSlots[$index] ?? ['slot' => 'square-2', 'tilt' => '2deg', 'align' => 'top'];
                    $hasPhoto = $moment->has_image;
                @endphp
                <article
                    class="fl-beyond-frame fl-beyond-frame--{{ $meta['slot'] }} {{ $hasPhoto ? 'has-photo' : '' }}"
                    data-beyond-frame
                    data-tilt="{{ $meta['tilt'] }}"
                    style="--frame-tilt: {{ $meta['tilt'] }};"
                >
                    {{-- Jika kamu upload foto di Admin (/admin/moments) atau isi image_path di config/florence.php, fotonya otomatis tampil di sini --}}
                    @if($hasPhoto)
                        <img
                            src="{{ $moment->image_url }}"
                            alt="{{ $moment->title }}"
                            class="fl-beyond-frame__img"
                            loading="lazy"
                        >
                        <div class="fl-beyond-frame__scrim" aria-hidden="true"></div>
                    @endif

                    <div class="fl-beyond-frame__content fl-beyond-frame__content--{{ $meta['align'] }}">
                        <h3 class="fl-beyond-frame__title">{{ $moment->title }}</h3>
                        @php
                            $hoverCaption = $moment->caption ?: $moment->callout_tag;
                        @endphp
                        @if($hoverCaption)
                            <div class="fl-beyond-frame__caption-wrap">
                                <div class="fl-beyond-frame__caption-inner">
                                    <p class="fl-beyond-frame__caption">{{ $hoverCaption }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
