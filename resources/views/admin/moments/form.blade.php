@extends('layouts.admin')

@section('title', $moment->exists ? 'Edit Moment' : 'Add Moment')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">06 · BEYOND THE SCREEN</div>
            <h1 class="page-title">{{ $moment->exists ? 'Edit Moment' : 'Add Moment' }}</h1>
        </div>
        <a href="{{ route('admin.moments.index') }}" class="btn btn--outline">&larr; Back</a>
    </div>

    <div class="card">
        <form action="{{ $moment->exists ? route('admin.moments.update', $moment) : route('admin.moments.store') }}" method="POST" enctype="multipart/form-data" class="form-stack">
            @csrf
            @if($moment->exists) @method('PUT') @endif

            <div class="form-grid-2">
                <div class="field">
                    <label for="title">Frame Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $moment->title) }}" required>
                </div>
                <div class="field">
                    <label for="sort_order">Frame Slot Order (1–4)</label>
                    <input type="number" id="sort_order" name="sort_order" min="1" value="{{ old('sort_order', $moment->sort_order ?? 1) }}">
                    <p class="field-hint">Urutan menentukan posisi frame: 1 = Kiri Besar, 2 = Kanan Atas, 3 = Bawah Tengah, 4 = Bawah Kanan.</p>
                </div>
            </div>

            <div class="field">
                <label for="caption">Hover Description (Muncul saat kursor mendekat)</label>
                <textarea id="caption" name="caption" rows="3">{{ old('caption', $moment->caption) }}</textarea>
            </div>

            <div class="field">
                <label for="image">Photo (JPG/PNG/WEBP)</label>
                <input type="file" id="image" name="image" accept="image/*">
                @if($moment->exists && $moment->has_image)
                    <div style="margin-top: 10px;">
                        <img src="{{ $moment->image_url }}" alt="Preview" class="thumb" style="width: 110px; height: 80px;">
                    </div>
                @endif
            </div>

            <div class="actions-row">
                <button type="submit" class="btn btn--primary">{{ $moment->exists ? 'Update Moment' : 'Save Moment' }}</button>
                <a href="{{ route('admin.moments.index') }}" class="btn btn--outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
