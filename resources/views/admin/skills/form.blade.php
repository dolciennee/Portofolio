@extends('layouts.admin')

@section('title', $skill->exists ? 'Edit Skill' : 'Add Skill')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">03 · MY TOOLKIT</div>
            <h1 class="page-title">{{ $skill->exists ? 'Edit Skill' : 'Add New Skill' }}</h1>
        </div>
        <a href="{{ route('admin.skills.index') }}" class="btn btn--outline">&larr; Back</a>
    </div>

    <div class="card">
        <form action="{{ $skill->exists ? route('admin.skills.update', $skill) : route('admin.skills.store') }}" method="POST" class="form-stack">
            @csrf
            @if($skill->exists) @method('PUT') @endif

            <div class="form-grid-2">
                <div class="field">
                    <label for="name">Skill Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $skill->name) }}" placeholder="e.g. Laravel" required>
                </div>
                <div class="field">
                    <label for="sort_order">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $skill->sort_order ?? 1) }}">
                    <p class="field-hint">Urutan baris 01, 02, 03... di tabel My Toolkit.</p>
                </div>
            </div>

            <div class="field">
                <label for="description">Short Note (Muncul saat di-hover)</label>
                <input type="text" id="description" name="description" value="{{ old('description', $skill->description) }}" placeholder="Deskripsi singkat yang muncul saat kursor diarahkan ke skill ini">
            </div>

            <div class="actions-row">
                <button type="submit" class="btn btn--primary">{{ $skill->exists ? 'Update Skill' : 'Create Skill' }}</button>
                <a href="{{ route('admin.skills.index') }}" class="btn btn--outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
