@extends('layouts.admin')

@section('title', $journey->exists ? 'Edit Milestone' : 'Add Milestone')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">05 · MY JOURNEY</div>
            <h1 class="page-title">{{ $journey->exists ? 'Edit Milestone' : 'Add Milestone' }}</h1>
        </div>
        <a href="{{ route('admin.journeys.index') }}" class="btn btn--outline">&larr; Back</a>
    </div>

    <div class="card">
        <form action="{{ $journey->exists ? route('admin.journeys.update', $journey) : route('admin.journeys.store') }}" method="POST" class="form-stack">
            @csrf
            @if($journey->exists) @method('PUT') @endif

            <div class="form-grid-2">
                <div class="field">
                    <label for="period">Year / Period</label>
                    <input type="text" id="period" name="period" value="{{ old('period', $journey->period) }}" placeholder="e.g. 2022, 2025, Next" required>
                </div>
                <div class="field">
                    <label for="sort_order">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $journey->sort_order ?? 1) }}">
                </div>
            </div>

            <div class="field">
                <label for="title">Milestone Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $journey->title) }}" required>
            </div>

            <div class="field">
                <label for="description">Story / Description</label>
                <textarea id="description" name="description" rows="4">{{ old('description', $journey->description) }}</textarea>
            </div>

            <div class="actions-row">
                <button type="submit" class="btn btn--primary">{{ $journey->exists ? 'Update Milestone' : 'Save Milestone' }}</button>
                <a href="{{ route('admin.journeys.index') }}" class="btn btn--outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
