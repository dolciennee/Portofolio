@extends('layouts.admin')

@section('title', 'Beyond the Screen')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">06 · BEYOND THE SCREEN</div>
            <h1 class="page-title">Beyond the Screen</h1>
        </div>
        <a href="{{ route('admin.moments.create') }}" class="btn btn--primary">+ Add Moment</a>
    </div>

    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Slot</th>
                    <th>Photo</th>
                    <th>Title &amp; Hover Caption</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $slotLabels = [
                        0 => '1 · Tall Left',
                        1 => '2 · Wide Top Right',
                        2 => '3 · Bottom Middle',
                        3 => '4 · Bottom Right',
                    ];
                @endphp
                @forelse($moments as $moment)
                    <tr>
                        <td>
                            <span class="pill">{{ $slotLabels[$loop->index] ?? 'Extra (hidden)' }}</span>
                        </td>
                        <td>
                            @if($moment->has_image)
                                <img src="{{ $moment->image_url }}" alt="{{ $moment->title }}" class="thumb">
                            @else
                                <span style="font-size: 12px; color: var(--muted);">No photo</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $moment->title }}</strong>
                            @if($moment->caption)
                                <div style="font-size: 12.5px; color: var(--muted);">{{ \Illuminate\Support\Str::limit($moment->caption, 90) }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="actions-row">
                                <a href="{{ route('admin.moments.edit', $moment) }}" class="btn btn--outline btn--sm">Edit</a>
                                <form action="{{ route('admin.moments.destroy', $moment) }}" method="POST" onsubmit="return confirm('Hapus momen ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--danger btn--sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--muted); padding: 28px;">Belum ada momen.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
