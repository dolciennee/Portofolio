@extends('layouts.admin')

@section('title', 'Profile & About')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">01, 02 &amp; 07 · PROFILE, ABOUT &amp; LINKS</div>
            <h1 class="page-title">Profile &amp; About</h1>
        </div>
        <a href="{{ route('portfolio.index') }}" target="_blank" class="btn btn--outline">Preview Live Site &nearr;</a>
    </div>

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="form-stack">
        @csrf
        @method('PUT')

        {{-- Section 01: Intro & Portrait --}}
        <div class="card form-stack">
            <h2 style="font-family: var(--font-display); font-weight: 700; font-size: 1.2rem;">01 · Intro &amp; Portrait</h2>

            <div class="field">
                <label for="brand_name">Brand / Name Mark</label>
                <input type="text" id="brand_name" name="brand_name" value="{{ old('brand_name', $profile->brand_name) }}" required>
                <p class="field-hint">Tampil di navbar, headline utama (HELLO, I'M ...), dan footer.</p>
            </div>

            <div class="field">
                <label for="roles_bar">Intro Subtitle (Bold)</label>
                <input type="text" id="roles_bar" name="roles_bar" value="{{ old('roles_bar', $profile->roles_bar) }}" required>
            </div>

            <div class="field">
                <label for="hero_bio">Intro Short Bio</label>
                <textarea id="hero_bio" name="hero_bio" rows="3">{{ old('hero_bio', $profile->hero_bio) }}</textarea>
            </div>

            <div class="field">
                <label for="avatar">Profile Portrait (JPG/PNG/WEBP)</label>
                <input type="file" id="avatar" name="avatar" accept="image/*">
                <div style="margin-top: 10px; display: flex; align-items: center; gap: 12px;">
                    <img src="{{ $profile->avatar_url }}" alt="Current portrait" style="width: 56px; height: 74px; object-fit: cover; border-radius: 10px; border: 1px solid var(--dusty);">
                    <span class="field-hint">Portrait saat ini di bagian 01 Introduction. Disarankan rasio vertikal 3:4.</span>
                </div>
            </div>
        </div>

        {{-- Section 02: About Me --}}
        <div class="card form-stack">
            <h2 style="font-family: var(--font-display); font-weight: 700; font-size: 1.2rem;">02 · About Me</h2>

            <div class="field">
                <label for="about_story">About Me Story (pisahkan paragraf dengan baris kosong)</label>
                <textarea id="about_story" name="about_story" rows="5">{{ old('about_story', $profile->about_story) }}</textarea>
            </div>

            <div class="field">
                <label for="character_traits_text">Floating Bubbles (1 kata per baris)</label>
                <textarea id="character_traits_text" name="character_traits_text" rows="5">{{ old('character_traits_text', implode("\n", $profile->character_traits ?? config('florence.profile.character_traits', []))) }}</textarea>
                <p class="field-hint">Tampil sebagai interactive floating bubbles di bagian kanan About Me.</p>
            </div>
        </div>

        {{-- Section 02: Personal Side & Professional Side Cards --}}
        <div class="card form-stack">
            <h2 style="font-family: var(--font-display); font-weight: 700; font-size: 1.2rem;">02 · Personal Side Card</h2>
            <p class="field-hint" style="margin-top: -10px;">Muncul saat kursor diarahkan ke tiap kategori di kartu pink (Personal side).</p>

            <div class="form-grid-2">
                @foreach($personalSide as $idx => $item)
                    @php
                        $isQuote = ($item['type'] ?? 'list') === 'quote';
                        $defaultVal = $isQuote ? ($item['text'] ?? '') : implode("\n", $item['items'] ?? []);
                    @endphp
                    <div class="field">
                        <input type="hidden" name="personal_side[{{ $idx }}][title]" value="{{ $item['title'] }}">
                        <label for="personal_side_{{ $idx }}">
                            {{ $item['title'] }} {{ $isQuote ? '(Paragraf)' : '(1 item per baris)' }}
                        </label>
                        <textarea
                            id="personal_side_{{ $idx }}"
                            name="personal_side[{{ $idx }}][content]"
                            rows="{{ $isQuote ? 5 : 6 }}"
                        >{{ old("personal_side.$idx.content", $defaultVal) }}</textarea>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card form-stack">
            <h2 style="font-family: var(--font-display); font-weight: 700; font-size: 1.2rem;">02 · Professional Side Card</h2>
            <p class="field-hint" style="margin-top: -10px;">Muncul saat kursor diarahkan ke tiap kategori di kartu gelap (Professional side).</p>

            <div class="form-grid-2">
                @foreach($professionalSide as $idx => $item)
                    @php
                        $defaultVal = implode("\n", $item['items'] ?? []);
                    @endphp
                    <div class="field">
                        <input type="hidden" name="professional_side[{{ $idx }}][title]" value="{{ $item['title'] }}">
                        <label for="professional_side_{{ $idx }}">{{ $item['title'] }} (1 item per baris)</label>
                        <textarea
                            id="professional_side_{{ $idx }}"
                            name="professional_side[{{ $idx }}][content]"
                            rows="6"
                        >{{ old("professional_side.$idx.content", $defaultVal) }}</textarea>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Section 07: Let's Connect & Socials --}}
        <div class="card form-stack">
            <h2 style="font-family: var(--font-display); font-weight: 700; font-size: 1.2rem;">07 · Let's Connect Links</h2>

            <div class="form-grid-2">
                <div class="field">
                    <label for="email">Public Contact Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}" required>
                </div>
                <div class="field">
                    <label for="instagram_url">Instagram URL</label>
                    <input type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $profile->instagram_url) }}">
                </div>
                <div class="field">
                    <label for="github_url">GitHub URL</label>
                    <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $profile->github_url) }}">
                </div>
                <div class="field">
                    <label for="discord_url">Discord URL</label>
                    <input type="url" id="discord_url" name="discord_url" value="{{ old('discord_url', $profile->discord_url) }}" placeholder="https://discord.com/users/123456789012345678">
                    <p class="field-hint">Pakai angka User ID Discord (aktifkan Developer Mode &rarr; Copy User ID), bukan username.</p>
                </div>
                <div class="field">
                    <label for="line_url">LINE URL</label>
                    <input type="url" id="line_url" name="line_url" value="{{ old('line_url', $profile->line_url) }}" placeholder="https://line.me/ti/p/~idkamu">
                    <p class="field-hint">Contoh: <code>https://line.me/ti/p/~idkamu</code> atau link QR profil LINE kamu.</p>
                </div>
            </div>
        </div>

        <div>
            <button type="submit" class="btn btn--primary" style="padding: 13px 28px;">Save All Changes</button>
        </div>
    </form>
@endsection
