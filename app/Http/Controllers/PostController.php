<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;
use App\Models\Media;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostController extends Controller
{
    use AuthorizesRequests;

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'nullable|string|max:1000',
            'media' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi|max:10240',
            'visibility' => 'in:public,followers',
        ]);

        if (!$request->content && !$request->hasFile('media')) {
            return back()->withErrors(['content' => 'Post must contain text or media.']);
        }

        $type = 'text';
        if ($request->hasFile('media')) {
            $mime = $request->file('media')->getMimeType();
            $type = str_contains($mime, 'video') ? 'video' : 'image';
        }

        $post = Auth::user()->posts()->create([
            'content' => $request->content,
            'type' => $type,
            'visibility' => $request->visibility ?? 'public',
        ]);

        if ($request->hasFile('media')) {
            $path = $request->file('media')->store('posts', 'public');
            $post->media()->create([
                'file_path' => $path,
                'file_type' => $type,
            ]);
        }

        // Handle Hashtags
        if ($request->content) {
            preg_match_all('/#(\w+)/', $request->content, $matches);
            $hashtags = array_unique($matches[1]);
            foreach ($hashtags as $tag) {
                $hashtag = \App\Models\Hashtag::firstOrCreate(['name' => $tag]);
                $post->hashtags()->attach($hashtag->id);
            }

            // Handle Mentions
            preg_match_all('/@(\w+)/', $request->content, $matches);
            $usernames = array_unique($matches[1]);
            foreach ($usernames as $username) {
                $user = \App\Models\User::where('username', $username)->first();
                if ($user) {
                    $post->mentions()->attach($user->id);
                    // Create Notification
                    if ($user->id !== Auth::id()) {
                        $user->notifications()->create([
                            'type' => 'mention',
                            'data' => [
                                'message' => Auth::user()->name . ' mentioned you in a post.',
                                'link' => route('posts.show', $post), // Assuming route exists, if not need to create or link to dashboard
                                'user_id' => Auth::id(),
                            ],
                        ]);
                    }
                }
            }
        }

        return back()->with('status', 'Post created!');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        
        $post->delete();

        return back()->with('status', 'Post deleted!');
    }
}
