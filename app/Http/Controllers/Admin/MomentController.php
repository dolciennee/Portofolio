<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Moment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MomentController extends Controller
{
    public function index()
    {
        $moments = Moment::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.moments.index', compact('moments'));
    }

    public function create()
    {
        return view('admin.moments.form', [
            'moment' => new Moment(['sort_order' => Moment::count() + 1]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'caption' => ['nullable', 'string', 'max:320'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['layout_size'] = 'square';
        $validated['callout_tag'] = null;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = 'moment-' . time() . '-' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $dir = public_path('uploads/moments');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file->move($dir, $name);
            $validated['image_path'] = 'uploads/moments/' . $name;
        }

        Moment::create($validated);

        return redirect()->route('admin.moments.index')->with('success', 'Momen baru berhasil ditambahkan.');
    }

    public function edit(Moment $moment)
    {
        return view('admin.moments.form', compact('moment'));
    }

    public function update(Request $request, Moment $moment)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'caption' => ['nullable', 'string', 'max:320'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = 'moment-' . time() . '-' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $dir = public_path('uploads/moments');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file->move($dir, $name);
            $validated['image_path'] = 'uploads/moments/' . $name;
        }

        $moment->update($validated);

        return redirect()->route('admin.moments.index')->with('success', 'Momen berhasil diperbarui.');
    }

    public function destroy(Moment $moment)
    {
        $moment->delete();

        return redirect()->route('admin.moments.index')->with('success', 'Momen dihapus.');
    }
}
