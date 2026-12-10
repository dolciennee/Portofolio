@extends('layouts.admin')

@section('title', 'My Journey')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">05 · THE STORY TIMELINE</div>
            <h1 class="page-title">My Journey</h1>
        </div>
        <a href="{{ route('admin.journeys.create') }}" class="btn btn--primary">+ Add Milestone</a>
    </div>

    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Period</th>
                    <th>Milestone &amp; Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($journeys as $journey)
                    <tr>
                        <td>{{ $journey->sort_order }}</td>
                        <td style="font-family: var(--font-mono); font-size: 12px;">{{ $journey->period }}</td>
                        <td>
                            <strong>{{ $journey->title }}</strong>
                            @if($journey->description)
                                <div style="font-size: 12.5px; color: var(--muted);">{{ \Illuminate\Support\Str::limit($journey->description, 90) }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="actions-row">
                                <a href="{{ route('admin.journeys.edit', $journey) }}" class="btn btn--outline btn--sm">Edit</a>
                                <form action="{{ route('admin.journeys.destroy', $journey) }}" method="POST" onsubmit="return confirm('Hapus item journey ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--danger btn--sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--muted); padding: 28px;">Belum ada item timeline.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
