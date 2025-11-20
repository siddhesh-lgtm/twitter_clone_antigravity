<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;

class FeedController extends Controller
{
    public function index(Request $request)
    {
        // Only filter users who have blocked ME (one-way blocking)
        $blockedByUserIds = auth()->user()->blockedByUsers()->pluck('blocker_id');

        $posts = Post::with(['user', 'media', 'likes', 'comments'])
            ->withExists(['bookmarks as is_bookmarked' => function ($query) {
                $query->where('user_id', auth()->id());
            }])
            ->whereNotIn('user_id', $blockedByUserIds)
            ->latest()
            ->cursorPaginate(10);

        if ($request->wantsJson()) {
            return response()->json($posts);
        }

        return view('dashboard', compact('posts'));
    }
}
