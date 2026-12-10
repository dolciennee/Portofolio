@php
    /*
    |--------------------------------------------------------------------------
    | LINK KONTAK & SOSMED (BAGIAN UNDERLINED DI SLIDE 7)
    | Kamu bisa langsung ubah link di bawah ini, atau lewat config/florence.php
    | maupun Laravel Admin Dashboard (/admin/profile).
    |--------------------------------------------------------------------------
    */
    $contactEmail  = $profile->email ?: 'kharakaury@gmail.com';
    $instagramLink = $profile->instagram_url ?: 'https://instagram.com/your-username';
    $githubLink    = $profile->github_url ?: 'https://github.com/your-username';
    $discordLink   = $profile->discord_url ?: 'https://discord.com/users/your-id';
    $lineLink      = $profile->line_url ?: 'https://line.me/ti/p/~your-id';
@endphp

<section id="connect" data-section="connect" class="fl-section fl-connect">
    <div class="fl-connect__shell" data-connect-section>
        <div class="fl-connect__card" data-connect-item style="--c-delay: 0ms;">
            <div class="fl-connect__inner">
                <p class="fl-eyebrow fl-eyebrow--dark" data-connect-item style="--c-delay: 100ms;">
                    07 &middot; Let&rsquo;s connect.
                </p>

                <h2 class="fl-connect__headline">
                    <span class="fl-connect__line" data-connect-item style="--c-delay: 190ms;">
                        Let&rsquo;s make something
                    </span>
                    <span class="fl-connect__good" data-connect-item style="--c-delay: 280ms;">
                        good.
                    </span>
                </h2>

                <div class="fl-connect__links">
                    {{-- LINK EMAIL (UNDERLINED) — Ganti email di config/florence.php atau langsung di atribut href --}}
                    <div data-connect-item style="--c-delay: 370ms;">
                        <a
                            href="mailto:{{ $contactEmail }}"
                            class="fl-connect__email"
                        >
                            {{ $contactEmail }}
                        </a>
                    </div>

                    {{-- LINK SOSIAL MEDIA (UNDERLINED) — Ganti URL masing-masing di config/florence.php atau di sini --}}
                    <nav class="fl-connect__socials" aria-label="Social links" data-connect-item style="--c-delay: 460ms;">
                        <a
                            href="{{ $instagramLink }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="fl-connect__social-link"
                        >
                            Instagram
                        </a>

                        <a
                            href="{{ $githubLink }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="fl-connect__social-link"
                        >
                            GitHub
                        </a>

                        <a
                            href="{{ $discordLink }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="fl-connect__social-link"
                        >
                            Discord
                        </a>

                        <a
                            href="{{ $lineLink }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="fl-connect__social-link"
                        >
                            LINE
                        </a>
                    </nav>
                </div>

                <footer class="fl-connect__footer" data-connect-item style="--c-delay: 540ms;">
                    <span>&copy; {{ date('Y') }} {{ rtrim($profile->brand_name ?? 'florence', '.') }}. Built with Laravel.</span>
                </footer>
            </div>
        </div>
    </div>
</section>
