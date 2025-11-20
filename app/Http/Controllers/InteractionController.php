<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class InteractionController extends Controller
{
    public function toggleLike(Post $post)
    {
        $like = $post->likes()->where('user_id', Auth::id())->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            $post->likes()->create(['user_id' => Auth::id()]);
            $liked = true;
        }

        return back()->with('status', $liked ? 'Post liked!' : 'Post unliked!');
    }

    public function storeComment(Request $request, Post $post)
    {
        $request->validate([
            'content' => 'required|string|max:500',
        ]);

        $post->comments()->create([
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        return back()->with('status', 'Comment added!');
    }

    public function toggleFollow(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->withErrors(['error' => 'You cannot follow yourself.']);
        }

        $currentUser = Auth::user();

        if ($currentUser->followings()->where('following_id', $user->id)->exists()) {
            $currentUser->followings()->detach($user->id);
            $following = false;
        } else {
            $currentUser->followings()->attach($user->id);
            $following = true;
            
            // Notify user
            $user->notifications()->create([
                'type' => 'follow',
                'data' => [
                    'message' => $currentUser->name . ' started following you.',
                    'link' => route('profile.show', $currentUser->username),
                    'user_id' => $currentUser->id,
                ],
            ]);
        }

        return back()->with('status', $following ? 'Followed!' : 'Unfollowed!');
    }

    public function repost(Post $post)
    {
        $existingRepost = Auth::user()->reposts()->where('repost_of_id', $post->id)->first();

        if ($existingRepost) {
            $existingRepost->delete();
            $reposted = false;
        } else {
            Auth::user()->posts()->create([
                'repost_of_id' => $post->id,
                'type' => 'text', // Reposts are text type by default structure, content null
                'visibility' => 'public', // Inherit or default? Let's say public for now
            ]);
            $reposted = true;

            // Notify original author
            if ($post->user_id !== Auth::id()) {
                $post->user->notifications()->create([
                    'type' => 'repost',
                    'data' => [
                        'message' => Auth::user()->name . ' reposted your post.',
                        'link' => route('posts.show', $post),
                        'user_id' => Auth::id(),
                    ],
                ]);
            }
        }

        return back()->with('status', $reposted ? 'Reposted!' : 'Repost removed!');
    }

    public function block(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->withErrors(['error' => 'You cannot block yourself.']);
        }

        $currentUser = Auth::user();
        
        // Check if already blocked
        if ($currentUser->blockedUsers()->where('blocked_id', $user->id)->exists()) {
            $currentUser->blockedUsers()->detach($user->id);
            $blocked = false;
        } else {
            $currentUser->blockedUsers()->attach($user->id);
            // Also unfollow if following
            $currentUser->followings()->detach($user->id);
            $user->followings()->detach($currentUser->id);
            $blocked = true;
        }

        return back()->with('status', $blocked ? 'User blocked.' : 'User unblocked.');
    }

    public function report(Request $request, $type, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
            'details' => 'nullable|string|max:1000',
        ]);

        $reportableType = $type === 'user' ? \App\Models\User::class : \App\Models\Post::class;
        $reportable = $reportableType::findOrFail($id);

        \App\Models\Report::create([
            'reporter_id' => Auth::id(),
            'reportable_id' => $id,
            'reportable_type' => $reportableType,
            'reason' => $request->reason,
            'details' => $request->details,
        ]);

        return back()->with('status', 'Report submitted.');
    }
}
