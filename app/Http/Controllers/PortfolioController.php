<?php

namespace App\Http\Controllers;

use App\Models\Journey;
use App\Models\Message;
use App\Models\Moment;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PortfolioController extends Controller
{
    public function index()
    {
        $defaults = config('florence');

        $profile = null;
        $skills = collect();
        $projects = collect();
        $journeys = collect();
        $moments = collect();

        try {
            $profile = Profile::first();
            $skills = Skill::orderBy('sort_order')->orderBy('id')->get();
            $projects = Project::orderBy('sort_order')->orderByDesc('is_featured')->orderByDesc('id')->get();
            $journeys = Journey::orderBy('sort_order')->orderBy('id')->get();
            $moments = Moment::orderBy('sort_order')->orderBy('id')->get();
        } catch (\Throwable $e) {
            // Graceful fallback to config/florence.php if DB is offline or not migrated yet
        }

        if (! $profile) {
            $profile = new Profile($defaults['profile']);
        }

        if ($skills->isEmpty()) {
            $skills = collect($defaults['skills'])->map(fn (array $row) => new Skill($row));
        }

        if ($projects->isEmpty()) {
            $projects = collect($defaults['projects'])->map(fn (array $row) => new Project($row));
        }

        if ($journeys->isEmpty()) {
            $journeys = collect($defaults['journeys'])->map(fn (array $row) => new Journey($row));
        }

        if ($moments->isEmpty()) {
            $moments = collect($defaults['moments'])->map(fn (array $row) => new Moment($row));
        }

        $characterTraits = ! empty($profile->character_traits)
            ? $profile->character_traits
            : $defaults['profile']['character_traits'];

        $personalSideItems = $this->normalizeSideItems(
            $profile->personal_side_items,
            $defaults['profile']['personal_side_items']
        );

        $professionalSideItems = $this->normalizeSideItems(
            $profile->professional_side_items,
            $defaults['profile']['professional_side_items']
        );

        $folders = $this->buildFolders($defaults['folders'], $projects);

        $toolkitDescription = $defaults['toolkit_description'];
        $worksDescription = $defaults['works_description'];

        return view('portfolio.index', compact(
            'profile',
            'characterTraits',
            'personalSideItems',
            'professionalSideItems',
            'skills',
            'toolkitDescription',
            'folders',
            'worksDescription',
            'journeys',
            'moments'
        ));
    }

    /**
     * Ensure About Me side cards always have structured expandable items.
     */
    private function normalizeSideItems(?array $stored, array $fallback): array
    {
        if (empty($stored) || ! is_array($stored[0] ?? null) || ! isset($stored[0]['title'])) {
            return $fallback;
        }

        return $stored;
    }

    /**
     * Group Laravel Project models into the 4 signature interactive folders.
     */
    private function buildFolders(array $folderDefs, Collection $projects): array
    {
        $result = [];

        foreach ($folderDefs as $def) {
            $folderProjects = $projects
                ->filter(fn (Project $p) => strcasecmp(trim($p->category), trim($def['key'])) === 0)
                ->values()
                ->map(fn (Project $p) => [
                    'id' => $p->id ?? $p->slug,
                    'title' => $p->title,
                    'slug' => $p->slug,
                    'category' => $p->category,
                    'year' => $p->year,
                    'role' => $p->role,
                    'summary' => $p->summary,
                    'description' => $p->description,
                    'tech_stack' => $p->tech_stack ?? [],
                    'image_url' => $p->image_url,
                    'live_url' => $p->live_url,
                    'github_url' => $p->github_url,
                ])
                ->all();

            $result[] = [
                'key' => $def['key'],
                'label' => $def['label'],
                'subtitle' => $def['subtitle'],
                'theme' => $def['theme'],
                'count' => count($folderProjects),
                'projects' => $folderProjects,
            ];
        }

        return $result;
    }

    public function storeMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:8', 'max:3000'],
        ]);

        Message::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Thank you! Your message has landed safely in my inbox.',
            ]);
        }

        return redirect('/#connect')->with('contact_success', 'Thank you! Your message has landed safely in my inbox.');
    }

    public function downloadCv()
    {
        $profile = Profile::first();

        if (! $profile || ! $profile->cv_path || ! file_exists(public_path($profile->cv_path))) {
            abort(404, 'CV file is not uploaded yet.');
        }

        $filename = preg_replace('/[^A-Za-z0-9\-_]/', '-', trim($profile->brand_name ?: 'Florence', '.')) . '-CV.pdf';

        return response()->download(public_path($profile->cv_path), $filename);
    }
}
