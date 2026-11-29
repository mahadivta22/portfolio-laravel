<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the administrative dashboard overview.
     */
    public function index(): View
    {
        // Query actual statistics dynamically without fabricating data
        $stats = [
            'projects' => [
                'title' => 'Total Projects',
                'count' => Schema::hasTable('projects') ? DB::table('projects')->count() : null,
                'status' => Schema::hasTable('projects') ? 'Active Database' : 'Pending Migration (Phase 3)',
                'icon' => 'folder',
                'accent' => 'blue',
            ],
            'skills' => [
                'title' => 'Total Skills',
                'count' => Schema::hasTable('skills') ? DB::table('skills')->count() : null,
                'status' => Schema::hasTable('skills') ? 'Active Database' : 'Pending Migration (Phase 3)',
                'icon' => 'code',
                'accent' => 'purple',
            ],
            'experience' => [
                'title' => 'Total Experience',
                'count' => Schema::hasTable('experiences') ? DB::table('experiences')->count() : null,
                'status' => Schema::hasTable('experiences') ? 'Active Database' : 'Pending Migration (Phase 3)',
                'icon' => 'briefcase',
                'accent' => 'cyan',
            ],
            'certificates' => [
                'title' => 'Total Certificates',
                'count' => Schema::hasTable('certificates') ? DB::table('certificates')->count() : null,
                'status' => Schema::hasTable('certificates') ? 'Active Database' : 'Pending Migration (Phase 3)',
                'icon' => 'award',
                'accent' => 'amber',
            ],
            'messages' => [
                'title' => 'Total Messages',
                'count' => Schema::hasTable('contact_messages')
                    ? DB::table('contact_messages')->count()
                    : (Schema::hasTable('messages') ? DB::table('messages')->count() : null),
                'status' => (Schema::hasTable('contact_messages') || Schema::hasTable('messages'))
                    ? 'Active Database'
                    : 'Pending Migration (Phase 3)',
                'icon' => 'mail',
                'accent' => 'emerald',
            ],
        ];

        // Recent activities prepared with clean empty state until CRUD phase
        $recentActivities = [];

        return view('admin.dashboard.index', compact('stats', 'recentActivities'));
    }
}
