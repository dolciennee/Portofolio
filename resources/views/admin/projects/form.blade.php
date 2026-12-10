@extends('layouts.admin')

@section('title', $project->exists ? 'Edit Project' : 'Add Project')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">04 · SELECTED WORKS</div>
            <h1 class="page-title">{{ $project->exists ? 'Edit Project' : 'Add New Project' }}</h1>
        </div>
        <a href="{{ route('admin.projects.index') }}" class="btn btn--outline">&larr; Back</a>
    </div>

    <div class="card">
        <form action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="form-stack">
            @csrf
            @if($project->exists) @method('PUT') @endif

            <div class="form-grid-2">
                <div class="field">
                    <label for="title">Project Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" required>
                </div>
                <div class="field">
                    <label for="category">Folder Category</label>
                    <select id="category" name="category" required>
                        @foreach(['Web', 'Canva', 'Mobile App'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $project->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="field">
                    <label for="role">Your Role</label>
                    <input type="text" id="role" name="role" value="{{ old('role', $project->role ?? 'Fullstack Developer & UI Designer') }}" required>
                </div>
                <div class="field">
                    <label for="year">Year</label>
                    <input type="text" id="year" name="year" value="{{ old('year', $project->year ?? date('Y')) }}" required>
                </div>
            </div>

            <div class="field">
                <label for="summary">Short Card Summary</label>
                <input type="text" id="summary" name="summary" value="{{ old('summary', $project->summary) }}" required>
            </div>

            <div class="field">
                <label for="description">Full Case Study Story (shown inside modal)</label>
                <textarea id="description" name="description" rows="6">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="field">
                <label for="tech_stack_csv">Tech Stack (pisahkan dengan koma)</label>
                <input type="text" id="tech_stack_csv" name="tech_stack_csv" value="{{ old('tech_stack_csv', implode(', ', $project->tech_stack ?? [])) }}" placeholder="Laravel 10, Blade, MySQL, CSS Grid">
            </div>

            <div class="form-grid-2">
                <div class="field">
                    <label for="live_url">Live Demo URL</label>
                    <input type="url" id="live_url" name="live_url" value="{{ old('live_url', $project->live_url) }}" placeholder="https://...">
                </div>
                <div class="field">
                    <label for="github_url">GitHub Repository URL</label>
                    <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $project->github_url) }}" placeholder="https://github.com/...">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="field">
                    <label for="image">Cover Image (16:10 recommended)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    @if($project->exists)
                        <div style="margin-top: 10px;">
                            <img src="{{ $project->image_url }}" alt="Preview" class="thumb" style="width: 120px; height: 76px;">
                        </div>
                    @endif
                </div>
                <div class="field">
                    <label for="sort_order">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $project->sort_order ?? 1) }}">
                    <p class="field-hint">Urutan project di dalam folder (urutan teratas jadi foto preview folder).</p>
                </div>
            </div>

            <div class="actions-row">
                <button type="submit" class="btn btn--primary">{{ $project->exists ? 'Update Project' : 'Save Project' }}</button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn--outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
