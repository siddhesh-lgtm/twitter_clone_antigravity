<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->latest()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->update(['read_at' => now()]);

        if (request()->wantsJson()) {
            return response()->json(['status' => 'success']);
        }

        return back();
    }

    public function markAllAsRead()
    {
        Auth::user()->notifications()->whereNull('read_at')->update(['read_at' => now()]);
        
        if (request()->wantsJson()) {
            return response()->json(['status' => 'success']);
        }

        return back();
    }

    public function getUnreadCount()
    {
        $count = Auth::user()->notifications()->whereNull('read_at')->count();
        return response()->json(['count' => $count]);
    }

    public function getRecent()
    {
        $notifications = Auth::user()->notifications()->latest()->take(5)->get();
        
        $html = '';
        foreach ($notifications as $notification) {
            $readClass = $notification->read_at ? 'bg-white dark:bg-gray-800' : 'bg-blue-50 dark:bg-blue-900/20';
            $link = $notification->data['link'] ?? '#';
            $message = $notification->data['message'] ?? '';
            $timeAgo = $notification->created_at->diffForHumans();
            
            $html .= "<a href=\"{$link}\" class=\"{$readClass} block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700 transition border-b dark:border-gray-700\" onclick=\"markNotificationRead('{$notification->id}')\">";
            $html .= "<p class=\"text-sm text-gray-900 dark:text-gray-100\">{$message}</p>";
            $html .= "<p class=\"text-xs text-gray-500 dark:text-gray-400 mt-1\">{$timeAgo}</p>";
            $html .= "</a>";
        }
        
        if (empty($html)) {
            $html = '<div class="px-4 py-3 text-sm text-center text-gray-500 dark:text-gray-400">No notifications</div>';
        }
        
        return response()->json(['html' => $html]);
    }
}
