<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Journey;
use App\Models\Moment;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects' => Project::count(),
            'skills' => Skill::count(),
            'journeys' => Journey::count(),
            'moments' => Moment::count(),
        ];

        $profile = Profile::first();
        $recentProjects = Project::orderBy('sort_order')->take(4)->get();

        return view('admin.dashboard', compact('stats', 'profile', 'recentProjects'));
    }
}
