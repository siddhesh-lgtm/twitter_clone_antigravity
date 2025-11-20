<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;
use App\Models\User;
use App\Models\Report; // Added for reports method
use App\Models\AdminActivityLog; // Added for logs method

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => \App\Models\User::count(),
            'posts' => \App\Models\Post::count(),
            'reports' => \App\Models\Report::where('status', 'pending')->count(),
        ];
        
        // For charts
        $usersOverTime = \App\Models\User::selectRaw('DATE(created_at) as date, count(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(7)
            ->get();

        return view('admin.dashboard', compact('stats', 'usersOverTime'));
    }

    public function users()
    {
        $users = \App\Models\User::latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function deleteUser(User $user)
    {
        if ($user->isAdmin()) {
            return back()->withErrors(['error' => 'Cannot delete an admin.']);
        }

        $user->delete();

        return back()->with('status', 'User deleted successfully.');
    }

    public function deletePost(Post $post)
    {
        $post->delete();

        return back()->with('status', 'Post deleted successfully.');
    }

    public function reports()
    {
        $reports = \App\Models\Report::with(['reporter', 'reportable'])->latest()->paginate(20);
        return view('admin.reports.index', compact('reports'));
    }

    public function updateReport(\App\Models\Report $report, Request $request)
    {
        $report->update(['status' => $request->status]);
        return back()->with('status', 'Report status updated.');
    }

    public function logs()
    {
        $logs = \App\Models\AdminActivityLog::with('user')->latest()->paginate(20);
        return view('admin.logs.index', compact('logs'));
    }
}
