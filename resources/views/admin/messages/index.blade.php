@extends('layouts.admin')

@section('title', 'Inbox Messages')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">07 · LET'S CONNECT INBOX</div>
            <h1 class="page-title">Incoming Messages</h1>
        </div>
    </div>

    <div class="form-stack">
        @forelse($messages as $msg)
            <div class="card" style="{{ !$msg->is_read ? 'border-color: var(--berry); border-width: 1.5px;' : '' }}">
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 14px; margin-bottom: 12px;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <strong style="font-size: 16px;">{{ $msg->name }}</strong>
                            @if(!$msg->is_read)
                                <span class="pill">UNREAD</span>
                            @else
                                <span class="pill pill--dark">READ</span>
                            @endif
                        </div>
                        <div style="font-family: var(--font-mono); font-size: 12px; color: var(--muted); margin-top: 3px;">
                            <a href="mailto:{{ $msg->email }}" style="color: var(--berry);">{{ $msg->email }}</a>
                            &middot; {{ $msg->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>

                    <div class="actions-row">
                        <form action="{{ route('admin.messages.toggle', $msg) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn--outline btn--sm">
                                {{ $msg->is_read ? 'Mark Unread' : 'Mark Read' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--danger btn--sm">Delete</button>
                        </form>
                    </div>
                </div>

                @if($msg->subject)
                    <div style="font-weight: 600; color: var(--charcoal); margin-bottom: 6px;">{{ $msg->subject }}</div>
                @endif
                <p style="font-size: 14.5px; color: var(--muted); white-space: pre-line;">{{ $msg->message }}</p>
            </div>
        @empty
            <div class="card" style="text-align: center; color: var(--muted); padding: 40px;">
                Belum ada pesan masuk. Saat pengunjung mengisi form di section 07. Let's Connect, pesannya akan muncul di sini.
            </div>
        @endforelse
    </div>
@endsection
