<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio home page.
     */
    public function index(): View
    {
        $projects = Schema::hasTable('projects')
            ? Project::published()
                ->orderByDesc('featured')
                ->ordered()
                ->take(6)
                ->get()
            : collect();

        return view('portfolio', compact('projects'));
    }
}
