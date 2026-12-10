<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = Profile::firstOrCreate(['id' => 1]);
        $defaults = config('florence.profile');

        $personalSide = $this->normalizeSideItems(
            $profile->personal_side_items,
            $defaults['personal_side_items']
        );

        $professionalSide = $this->normalizeSideItems(
            $profile->professional_side_items,
            $defaults['professional_side_items']
        );

        return view('admin.profile.edit', compact('profile', 'personalSide', 'professionalSide'));
    }

    public function update(Request $request)
    {
        $profile = Profile::firstOrCreate(['id' => 1]);
        $defaults = config('florence.profile');

        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:60'],
            'roles_bar' => ['required', 'string', 'max:220'],
            'hero_bio' => ['nullable', 'string', 'max:1000'],
            'about_story' => ['nullable', 'string', 'max:4000'],
            'email' => ['required', 'email', 'max:150'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'discord_url' => ['nullable', 'url', 'max:255'],
            'line_url' => ['nullable', 'url', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'character_traits_text' => ['nullable', 'string'],
            'personal_side' => ['nullable', 'array'],
            'professional_side' => ['nullable', 'array'],
        ]);

        $validated['character_traits'] = $this->parseLines($request->input('character_traits_text', ''));

        $validated['personal_side_items'] = $this->buildStructuredSide(
            $request->input('personal_side', []),
            $defaults['personal_side_items']
        );

        $validated['professional_side_items'] = $this->buildStructuredSide(
            $request->input('professional_side', []),
            $defaults['professional_side_items']
        );

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $name = 'avatar-' . time() . '.' . $file->getClientOriginalExtension();
            $dir = public_path('uploads/avatars');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file->move($dir, $name);
            $validated['avatar_path'] = 'uploads/avatars/' . $name;
        }

        $profile->update($validated);

        return redirect()->route('admin.profile.edit')->with('success', 'Profil & konten portfolio berhasil diperbarui.');
    }

    private function normalizeSideItems(?array $stored, array $fallback): array
    {
        if (empty($stored) || ! is_array($stored[0] ?? null) || ! isset($stored[0]['title'])) {
            return $fallback;
        }

        return $stored;
    }

    private function buildStructuredSide(array $submitted, array $template): array
    {
        $result = [];

        foreach ($template as $idx => $defaultItem) {
            $row = $submitted[$idx] ?? [];
            $title = trim((string) ($row['title'] ?? $defaultItem['title']));
            $type = $defaultItem['type'] ?? 'list';

            if ($title === '') {
                continue;
            }

            if ($type === 'quote') {
                $result[] = [
                    'title' => $title,
                    'type' => 'quote',
                    'text' => trim((string) ($row['content'] ?? ($defaultItem['text'] ?? ''))),
                ];
            } else {
                $result[] = [
                    'title' => $title,
                    'type' => 'list',
                    'items' => $this->parseLines((string) ($row['content'] ?? '')),
                ];
            }
        }

        return $result;
    }

    private function parseLines(string $raw): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $raw))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}
