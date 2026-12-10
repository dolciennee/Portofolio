@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">00 · PORTFOLIO CONTROL CENTER</div>
            <h1 class="page-title">Portfolio Overview</h1>
        </div>
        <div class="actions-row">
            <a href="{{ route('admin.profile.edit') }}" class="btn btn--outline">Edit Profile &amp; About</a>
            <a href="{{ route('admin.projects.create') }}" class="btn btn--primary">+ Add Project</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Selected Works</div>
            <div class="stat-value">{{ $stats['projects'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Toolkit Skills</div>
            <div class="stat-value">{{ $stats['skills'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Journey Chapters</div>
            <div class="stat-value">{{ $stats['journeys'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Beyond Screen</div>
            <div class="stat-value">{{ $stats['moments'] }}</div>
        </div>
    </div>

    <div class="card">
        <div class="page-header" style="margin-bottom: 16px;">
            <h2 style="font-family: var(--font-display); font-weight: 700; font-size: 1.15rem;">Selected Works Snapshot</h2>
            <a href="{{ route('admin.projects.index') }}" class="btn btn--outline btn--sm">Manage</a>
        </div>

        @forelse($recentProjects as $proj)
            <div style="display: flex; align-items: center; gap: 14px; padding: 10px 0; border-bottom: 1px solid var(--line);">
                <img src="{{ $proj->image_url }}" alt="{{ $proj->title }}" class="thumb">
                <div style="flex: 1;">
                    <strong style="font-size: 14px;">{{ $proj->title }}</strong>
                    <div style="font-family: var(--font-mono); font-size: 11px; color: var(--muted);">
                        {{ $proj->category }} &middot; {{ $proj->year }}
                    </div>
                </div>
                <a href="{{ route('admin.projects.edit', $proj) }}" class="btn btn--outline btn--sm">Edit</a>
            </div>
        @empty
            <p style="font-size: 14px; color: var(--muted);">Belum ada project.</p>
        @endforelse
    </div>
@endsection
