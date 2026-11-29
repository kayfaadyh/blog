<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Category;
use App\Models\Technology;
use App\Models\Skill;
use App\Models\Contact;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        // Cache statistik dashboard & featured projects (selama 30 menit / 1800 detik)
        $stats = Cache::remember('portfolio.featured', 1800, function () {
            $categoriesWithCount = Category::all()->map(function ($cat) {
                $cat->projects_count = Project::where('category', $cat->name)->count();
                return $cat;
            });

            return [
                'totalProjects'       => Project::count(),
                'totalCategories'     => Category::count(),
                'totalTechnologies'   => Technology::count(),
                'totalPublished'      => Project::where('status', 'published')->count(),
                'totalDraft'          => Project::where('status', 'draft')->count(),
                'categoriesWithCount' => $categoriesWithCount,
                'latestProjects'      => Project::latest('category')->latest()->take(5)->get(),
            ];
        });

        // Cache daftar & jumlah skills (selama 1 jam / 3600 detik)
        $skills = Cache::remember('portfolio.skills', 3600, function () {
            return Skill::orderBy('name')->get();
        });

        return view('projects.dashboard', array_merge($stats, [
            'totalSkills'    => $skills->count(),
            'skills'         => $skills,
            'totalMessages'  => Contact::count(),
            'unreadMessages' => Contact::where('is_read', false)->count(),
        ]));
    }
}