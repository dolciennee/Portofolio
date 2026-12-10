@extends('layouts.admin')

@section('title', 'Selected Works (Projects)')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">04 · PROJECT SHOWCASE</div>
            <h1 class="page-title">Selected Works</h1>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="btn btn--primary">+ Add Project</a>
    </div>

    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Project</th>
                    <th>Folder</th>
                    <th>Year</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td><img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="thumb"></td>
                        <td>
                            <strong>{{ $project->title }}</strong>
                            <div style="font-size: 12.5px; color: var(--muted);">{{ \Illuminate\Support\Str::limit($project->summary, 80) }}</div>
                        </td>
                        <td><span class="pill">{{ $project->category }}</span></td>
                        <td style="font-family: var(--font-mono); font-size: 12.5px;">{{ $project->year }}</td>
                        <td>
                            <div class="actions-row">
                                <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn--outline btn--sm">Edit</a>
                                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Hapus project ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--danger btn--sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--muted); padding: 28px;">Belum ada project.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
