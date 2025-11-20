<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function index()
    {
        $bookmarks = auth()->user()->bookmarks()->with(['user', 'media', 'likes', 'comments'])->latest('bookmarks.created_at')->paginate(10);
        return view('bookmarks.index', compact('bookmarks'));
    }

    public function toggle(Post $post)
    {
        $user = auth()->user();
        
        if ($user->bookmarks()->where('post_id', $post->id)->exists()) {
            $user->bookmarks()->detach($post->id);
            $message = 'Post removed from bookmarks.';
            $bookmarked = false;
        } else {
            $user->bookmarks()->attach($post->id);
            $message = 'Post added to bookmarks.';
            $bookmarked = true;
        }

        if (request()->wantsJson()) {
            return response()->json([
                'bookmarked' => $bookmarked,
                'message' => $message
            ]);
        }

        return back()->with('status', $message);
    }
}
