@php
    // Exact 3-folder pyramid stacking positions, tilts & z-indices
    $folderSlots = [
        'Web'        => ['slot' => 'web',    'z' => 1, 'rot' => '-1.6deg'],
        'Canva'      => ['slot' => 'canva',  'z' => 2, 'rot' => '2.4deg'],
        'Mobile App' => ['slot' => 'mobile', 'z' => 3, 'rot' => '-4.5deg'],
    ];
@endphp

<section id="works" data-section="works" class="fl-section fl-works">
    <div class="fl-container fl-works__grid">
        {{-- Requirement #3: Overlapping Interactive Folders --}}
        <div class="fl-works__left">
            <div class="fl-folders-stage" data-folder-stage aria-label="Project category folders">
                @foreach($folders as $folder)
                    @php
                        $meta = $folderSlots[$folder['key']] ?? ['slot' => 'web', 'z' => 1, 'rot' => '0deg'];
                        $previewImg = $folder['projects'][0]['image_url'] ?? null;
                    @endphp
                    <button
                        type="button"
                        class="fl-folder fl-folder--{{ $meta['slot'] }} fl-folder--theme-{{ $folder['theme'] }}"
                        data-folder
                        data-folder-key="{{ $folder['key'] }}"
                        data-base-z="{{ $meta['z'] }}"
                        style="--base-z: {{ $meta['z'] }}; --base-rot: {{ $meta['rot'] }};"
                        aria-label="Open {{ $folder['label'] }} folder ({{ $folder['count'] }} projects)"
                    >
                        <span class="fl-folder__tab">
                            <span class="fl-folder__label">{{ $folder['label'] }}</span>
                        </span>

                        <span class="fl-folder__body">
                            @if($previewImg)
                                <span class="fl-folder__peek" aria-hidden="true">
                                    <img src="{{ $previewImg }}" alt="" loading="lazy">
                                </span>
                            @endif

                            <span class="fl-folder__meta">
                                <span class="fl-folder__count">
                                    {{ $folder['count'] }} {{ $folder['count'] === 1 ? 'Project' : 'Projects' }}
                                </span>
                                <span class="fl-folder__hint">Click to open &rarr;</span>
                            </span>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="fl-works__right fl-reveal-up">
            <p class="fl-eyebrow fl-eyebrow--right">04 &middot; Selected Works</p>

            <h2 class="fl-display fl-works__title">
                <span class="font-bricolage-ultra text-berry">My</span> <span class="font-poppins-ultra">works.</span>
            </h2>

            <p class="fl-works__desc">
                {{ $worksDescription }}
            </p>

            <div class="fl-works__quick-pills" aria-label="Quick open project folders">
                @foreach($folders as $folder)
                    <button
                        type="button"
                        class="fl-works__pill"
                        data-open-folder="{{ $folder['key'] }}"
                    >
                        {{ $folder['label'] }}
                        <span>{{ $folder['count'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>
