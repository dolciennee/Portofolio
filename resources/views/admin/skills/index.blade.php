@extends('layouts.admin')

@section('title', 'My Toolkit (Skills)')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">03 · MY TOOLKIT</div>
            <h1 class="page-title">My Toolkit</h1>
        </div>
        <a href="{{ route('admin.skills.create') }}" class="btn btn--primary">+ Add Skill</a>
    </div>

    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Skill &amp; Hover Note</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($skills as $skill)
                    <tr>
                        <td style="font-family: var(--font-mono); font-size: 12.5px;">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} ({{ $skill->sort_order }})</td>
                        <td>
                            <strong>{{ $skill->name }}</strong>
                            @if($skill->description)
                                <div style="font-size: 12.5px; color: var(--muted);">{{ \Illuminate\Support\Str::limit($skill->description, 95) }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="actions-row">
                                <a href="{{ route('admin.skills.edit', $skill) }}" class="btn btn--outline btn--sm">Edit</a>
                                <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Hapus skill ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--danger btn--sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--muted); padding: 28px;">Belum ada skill. Tambahkan yang pertama!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
