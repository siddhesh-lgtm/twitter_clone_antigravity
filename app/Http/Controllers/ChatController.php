<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class ChatController extends Controller
{
    public function index()
    {
        // Get users who have chatted with the current user
        $userId = Auth::id();
        // Only filter users who have blocked ME
        $blockedByUserIds = auth()->user()->blockedByUsers()->pluck('blocker_id');

        $users = User::whereHas('sentMessages', function (Builder $query) use ($userId) {
            $query->where('receiver_id', $userId);
        })->orWhereHas('receivedMessages', function (Builder $query) use ($userId) {
            $query->where('sender_id', $userId);
        })->whereNotIn('id', $blockedByUserIds)->get();

        return view('chat.index', compact('users'));
    }

    public function show(User $user)
    {
        // Check if the other user has blocked ME
        $currentUser = auth()->user();
        $isBlockedBy = $currentUser->blockedByUsers()->where('blocker_id', $user->id)->exists();

        if ($isBlockedBy) {
            abort(403, 'Chat is not available.');
        }

        $userId = Auth::id();
        $messages = Message::where(function ($query) use ($userId, $user) {
            $query->where('sender_id', $userId)
                  ->where('receiver_id', $user->id);
        })->orWhere(function ($query) use ($userId, $user) {
            $query->where('sender_id', $user->id)
                  ->where('receiver_id', $userId);
        })->orderBy('created_at', 'asc')->get();

        // Mark as read
        Message::where('sender_id', $user->id)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if (request()->wantsJson()) {
            return response()->json($messages);
        }

        return view('chat.show', compact('user', 'messages'));
    }

    public function store(Request $request, User $user)
    {
        $request->validate([
            'content' => 'nullable|string|max:1000',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi|max:10240',
        ]);

        if (!$request->content && !$request->hasFile('file')) {
            return back()->withErrors(['content' => 'Message must contain text or file.']);
        }

        $type = 'text';
        $filePath = null;

        if ($request->hasFile('file')) {
            $mime = $request->file('file')->getMimeType();
            $type = str_contains($mime, 'video') ? 'video' : 'image';
            $filePath = $request->file('file')->store('chat', 'public');
        }

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $user->id,
            'content' => $request->content,
            'type' => $type,
            'file_path' => $filePath,
        ]);

        // Notify receiver
        $user->notifications()->create([
            'type' => 'message',
            'data' => [
                'message' => 'New message from ' . Auth::user()->name,
                'link' => route('chat.show', Auth::user()),
                'user_id' => Auth::id(),
            ],
        ]);

        if ($request->wantsJson()) {
            return response()->json($message);
        }

        return back();
    }

    public function markAsRead(User $user)
    {
        Message::where('sender_id', $user->id)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json(['status' => 'success']);
    }
}
