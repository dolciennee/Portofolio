<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Journey;
use Illuminate\Http\Request;

class JourneyController extends Controller
{
    public function index()
    {
        $journeys = Journey::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.journeys.index', compact('journeys'));
    }

    public function create()
    {
        return view('admin.journeys.form', [
            'journey' => new Journey(['sort_order' => Journey::count() + 1]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'period' => ['required', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1200'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['type'] = 'professional';
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Journey::create($validated);

        return redirect()->route('admin.journeys.index')->with('success', 'Item journey berhasil ditambahkan.');
    }

    public function edit(Journey $journey)
    {
        return view('admin.journeys.form', compact('journey'));
    }

    public function update(Request $request, Journey $journey)
    {
        $validated = $request->validate([
            'period' => ['required', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1200'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $journey->update($validated);

        return redirect()->route('admin.journeys.index')->with('success', 'Item journey berhasil diperbarui.');
    }

    public function destroy(Journey $journey)
    {
        $journey->delete();

        return redirect()->route('admin.journeys.index')->with('success', 'Item journey dihapus.');
    }
}
