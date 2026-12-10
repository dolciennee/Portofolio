<section id="toolkit" data-section="toolkit" class="fl-section fl-section--pink-grad fl-toolkit">
    <div class="fl-container fl-toolkit__grid">
        <div class="fl-toolkit__left fl-reveal-up">
            <p class="fl-eyebrow">03 &middot; My Toolkit</p>

            <h2 class="fl-display fl-toolkit__title">
                <span class="font-poppins-ultra">What i</span><br>
                <span class="font-bricolage-ultra text-berry">build</span> <span class="font-poppins-ultra">with&ndash;</span>
            </h2>

            <p class="fl-toolkit__desc">
                {{ $toolkitDescription }}
            </p>
        </div>

        {{-- Requirement #2: Table & text fade in from bottom sequentially --}}
        <div class="fl-toolkit__right">
            <div class="fl-toolkit-table-wrap" data-toolkit-reveal>
                <table class="fl-toolkit-table" aria-label="My technical and creative toolkit">
                    <tbody>
                        @foreach($skills as $index => $skill)
                            @php
                                $rowNumber = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                            @endphp
                            <tr class="fl-toolkit-row" data-toolkit-row style="--row-index: {{ $index }};">
                                <td class="fl-toolkit-row__num">
                                    <span class="fl-toolkit-cell-inner">{{ $rowNumber }}</span>
                                </td>
                                <td class="fl-toolkit-row__name">
                                    <div class="fl-toolkit-cell-inner fl-toolkit-cell-inner--name">
                                        <span class="fl-toolkit-skill-title">{{ $skill->name }}</span>
                                        @if($skill->description)
                                            <span class="fl-toolkit-skill-sub">{{ $skill->description }}</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
