<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.form', [
            'project' => new Project(['year' => date('Y'), 'sort_order' => Project::count() + 1]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'in:Web,Canva,Mobile App'],
            'year' => ['required', 'string', 'max:16'],
            'role' => ['required', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:280'],
            'description' => ['nullable', 'string', 'max:4000'],
            'tech_stack_csv' => ['nullable', 'string', 'max:400'],
            'live_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $slugBase = Str::slug($validated['title']);
        $slug = $slugBase;
        $counter = 2;
        while (Project::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . $counter++;
        }

        $validated['slug'] = $slug;
        $validated['is_featured'] = false;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['tech_stack'] = $this->parseCsv($request->input('tech_stack_csv', ''));

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = 'project-' . time() . '-' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $dir = public_path('uploads/projects');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file->move($dir, $name);
            $validated['image_path'] = 'uploads/projects/' . $name;
        }

        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil ditambahkan.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'in:Web,Canva,Mobile App'],
            'year' => ['required', 'string', 'max:16'],
            'role' => ['required', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:280'],
            'description' => ['nullable', 'string', 'max:4000'],
            'tech_stack_csv' => ['nullable', 'string', 'max:400'],
            'live_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['tech_stack'] = $this->parseCsv($request->input('tech_stack_csv', ''));

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = 'project-' . time() . '-' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $dir = public_path('uploads/projects');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file->move($dir, $name);
            $validated['image_path'] = 'uploads/projects/' . $name;
        }

        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project dihapus.');
    }

    private function parseCsv(string $csv): array
    {
        return collect(explode(',', $csv))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}
