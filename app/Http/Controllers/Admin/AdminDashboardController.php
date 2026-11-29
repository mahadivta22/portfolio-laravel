<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Project;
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
        $hasProjects = Schema::hasTable('projects');
        $hasCertificates = Schema::hasTable('certificates');
        $hasContactMessages = Schema::hasTable('contact_messages');

        // Query actual statistics dynamically without fabricating data
        $stats = [
            'projects' => [
                'title' => 'Total Projects',
                'count' => $hasProjects ? DB::table('projects')->count() : null,
                'status' => $hasProjects ? 'Active Database' : 'Pending Migration (Phase 3)',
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
                'count' => $hasCertificates ? DB::table('certificates')->count() : null,
                'status' => $hasCertificates ? 'Active Database' : 'Pending Migration (Phase 3)',
                'icon' => 'award',
                'accent' => 'amber',
            ],
            'messages' => [
                'title' => 'Total Messages',
                'count' => $hasContactMessages
                    ? DB::table('contact_messages')->count()
                    : (Schema::hasTable('messages') ? DB::table('messages')->count() : null),
                'status' => ($hasContactMessages || Schema::hasTable('messages'))
                    ? 'Active Database'
                    : 'Pending Migration (Phase 3)',
                'icon' => 'mail',
                'accent' => 'emerald',
            ],
        ];

        $activities = collect();

        if ($hasProjects) {
            foreach (Project::latest('updated_at')->take(4)->get() as $project) {
                $activities->push([
                    'type' => 'Project',
                    'title' => $project->title,
                    'subtitle' => ucfirst($project->status).' · '.$project->category,
                    'timestamp' => $project->updated_at,
                    'url' => route('admin.projects.edit', $project),
                    'accent' => 'blue',
                ]);
            }
        }

        if ($hasCertificates) {
            foreach (Certificate::latest('updated_at')->take(4)->get() as $cert) {
                $activities->push([
                    'type' => 'Certificate',
                    'title' => $cert->title,
                    'subtitle' => ucfirst($cert->status).' · '.$cert->issuer,
                    'timestamp' => $cert->updated_at,
                    'url' => route('admin.certificates.edit', $cert),
                    'accent' => 'amber',
                ]);
            }
        }

        if ($hasContactMessages) {
            foreach (ContactMessage::latest('created_at')->take(4)->get() as $msg) {
                $activities->push([
                    'type' => 'Message',
                    'title' => $msg->subject,
                    'subtitle' => ($msg->is_read ? 'Read' : 'Unread').' · From '.$msg->name,
                    'timestamp' => $msg->created_at,
                    'url' => route('admin.messages.show', $msg),
                    'accent' => 'emerald',
                ]);
            }
        }

        $recentActivities = $activities
            ->sortByDesc('timestamp')
            ->take(6)
            ->values()
            ->all();

        $unreadMessagesCount = $hasContactMessages ? ContactMessage::unread()->count() : 0;

        return view('admin.dashboard.index', compact('stats', 'recentActivities', 'unreadMessagesCount'));
    }
}
