<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;
use App\Models\User;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        $type = $request->input('type', 'all'); // all, people, posts, hashtags

        if (!$query) {
            return view('search.index', ['posts' => [], 'users' => [], 'hashtags' => []]);
        }

        $posts = [];
        $users = [];
        $hashtags = [];

        if ($type === 'all' || $type === 'posts') {
            // Only filter users who have blocked ME
            $blockedByUserIds = auth()->user()->blockedByUsers()->pluck('blocker_id');

            $posts = Post::where('content', 'like', "%{$query}%")
                ->orWhereHas('hashtags', function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%");
                })
                ->whereNotIn('user_id', $blockedByUserIds)
                ->with(['user', 'media'])
                ->latest()
                ->take(20)
                ->get();
        }

        if ($type === 'all' || $type === 'people') {
            // Only filter users who have blocked ME
            $blockedByUserIds = auth()->user()->blockedByUsers()->pluck('blocker_id');

            $users = User::where('name', 'like', "%{$query}%")
                ->orWhere('username', 'like', "%{$query}%")
                ->whereNotIn('id', $blockedByUserIds)
                ->where('id', '!=', auth()->id())
                ->take(10)
                ->get();
        }

        if ($type === 'all' || $type === 'hashtags') {
            $hashtags = \App\Models\Hashtag::where('name', 'like', "%{$query}%")
                ->take(10)
                ->get();
        }

        if ($request->wantsJson()) {
            return response()->json(['posts' => $posts, 'users' => $users, 'hashtags' => $hashtags]);
        }

        return view('search.index', compact('posts', 'users', 'hashtags', 'query', 'type'));
    }
}
