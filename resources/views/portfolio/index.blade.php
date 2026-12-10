@extends('layouts.portfolio')

@section('title', trim($profile->brand_name ?? 'florence', '.') . '. — Portfolio')

@section('content')
    {{-- Sticky Top Navigation --}}
    @include('portfolio.partials.navbar')

    <main class="portfolio-main">
        {{-- 01 · Introduction --}}
        @include('portfolio.partials.intro')

        {{-- 02 · About Me (Interactive Floating Character Bubbles + Two Sides) --}}
        @include('portfolio.partials.about')

        {{-- 03 · My Toolkit (Bottom-Up Staggered Table & Text Reveal) --}}
        @include('portfolio.partials.toolkit')

        {{-- 04 · Selected Works (Interactive Overlapping Folders + Click Modal) --}}
        @include('portfolio.partials.works')

        {{-- 05 · The Story / Journey (Bottom-Up Line & Dots + Text Reveal) --}}
        @include('portfolio.partials.journey')

        {{-- 06 · Beyond the Screen (Interactive Scale & Tilt Bento Frames) --}}
        @include('portfolio.partials.beyond')

        {{-- 07 · Let's Connect (Bottom-Up Reveal + Underlined Editable Links) --}}
        @include('portfolio.partials.connect')
    </main>

    {{-- Interactive Project Folder Modal --}}
    @include('portfolio.partials.project-modal')

    {{-- Structured Folder & Project Data from Laravel Controller --}}
    <script type="application/json" id="florence-folders-data">
        {!! json_encode($folders, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection
