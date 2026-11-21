<?php

namespace App\Http\Controllers\APi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\CategoryResource;
use App\Models\Project;
use Illuminate\Support\Facades\DB;


class CategoryController extends Controller
{
   public function index()
    {
        $categories = Project::where('status', 'published')
            ->whereNotNull('category')
            ->select('category', DB::raw('COUNT(*) as projects_count'))
            ->groupBy('category')
            ->orderByDesc('projects_count')
            ->get();

        return CategoryResource::collection($categories);
    }
}
