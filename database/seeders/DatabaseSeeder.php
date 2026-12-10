<?php

namespace Database\Seeders;

use App\Models\Journey;
use App\Models\Message;
use App\Models\Moment;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = config('florence');

        // Ensure sample downloadable CV PDF exists
        $this->ensureSampleCvPdf();

        // Admin user for Laravel Dashboard (set ADMIN_EMAIL & ADMIN_PASSWORD in .env)
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            [
                'name' => 'Florence',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'change-me-before-deploy')),
            ]
        );

        // Singleton Profile for Florence
        Profile::updateOrCreate(
            ['id' => 1],
            $defaults['profile']
        );

        // 03. My Toolkit (Skills)
        Skill::truncate();
        foreach ($defaults['skills'] as $skill) {
            Skill::create($skill);
        }

        // 04. Selected Works (Projects inside 4 folders: Web, Code Prog., Canva, Mobile App)
        Project::truncate();
        foreach ($defaults['projects'] as $project) {
            Project::create($project);
        }

        // 05. Journey
        Journey::truncate();
        foreach ($defaults['journeys'] as $journey) {
            Journey::create($journey);
        }

        // 06. Beyond the Screen
        Moment::truncate();
        foreach ($defaults['moments'] as $moment) {
            Moment::create($moment);
        }

        // Sample inbox message
        if (Message::count() === 0) {
            Message::create([
                'name' => 'Creative Studio',
                'email' => 'hello@studio.id',
                'subject' => 'Web Portfolio Collaboration',
                'message' => 'Hi Florence! Loved the playful interactive animations and clean typography on your Laravel portfolio.',
                'is_read' => false,
            ]);
        }
    }

    private function ensureSampleCvPdf(): void
    {
        $dir = public_path('uploads/cv');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $target = $dir . DIRECTORY_SEPARATOR . 'Florence-CV-2026.pdf';
        if (file_exists($target)) {
            return;
        }

        $lines = [
            'FLORENCE — PORTFOLIO & CV',
            'Developer in progress, creative thinker, curious mind.',
            'Email: kharakaury@gmail.com  |  Edition 2026',
            '________________________________________________________________________',
            'ABOUT',
            'Student who builds things for the web — turning ideas into meaningful',
            'digital experiences that feel personal and work properly.',
            '',
            'TOOLKIT',
            '01. Laravel   02. HTML, CSS, JavaScript   03. Git',
            '04. .NET      05. Canva                   06. MySQL & Blade',
            '',
            'JOURNEY',
            '- 2022: Started learning to code',
            '- 2025: Built my first full web app (Laravel + database)',
            '- 2026: Built Florence personal & professional web portfolio',
            '- Next: Internship, freelance, and bigger projects',
        ];

        $stream = "BT\n/F1 18 Tf\n54 768 Td\n(FLORENCE - PORTFOLIO CV) Tj\n/F1 11 Tf\n0 -24 Td\n";
        for ($i = 1; $i < count($lines); $i++) {
            $safe = str_replace(['\\', '(', ')', '—'], ['\\\\', '\\(', '\\)', '-'], $lines[$i]);
            $stream .= "({$safe}) Tj\n0 -18 Td\n";
        }
        $stream .= "ET";

        $objs = [
            "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n",
            "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n",
            "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n",
            "4 0 obj << /Length " . strlen($stream) . " >> stream\n{$stream}\nendstream endobj\n",
            "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objs as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objs) + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objs); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer << /Size " . (count($objs) + 1) . " /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        file_put_contents($target, $pdf);
    }
}
