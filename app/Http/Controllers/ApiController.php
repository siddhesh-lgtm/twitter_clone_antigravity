<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ApiController extends Controller
{
    /**
     * Get top 3 users by follower count
     */
    public function getTopUsers()
    {
        $users = User::select('users.*')
            ->leftJoin('follows', 'users.id', '=', 'follows.following_id')
            ->groupBy('users.id')
            ->orderByRaw('COUNT(follows.follower_id) DESC')
            ->limit(3)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'avatar' => $user->avatar,
                    'is_following' => auth()->user()->followings->contains($user->id)
                ];
            });

        return response()->json($users);
    }

    /**
     * Get users active in the last 15 minutes
     */
    public function getActiveUsers()
    {
        // Update current user's last_active_at
        auth()->user()->update(['last_active_at' => now()]);

        $users = User::where('id', '!=', auth()->id())
            ->where('last_active_at', '>=', Carbon::now()->subMinutes(15))
            ->latest('last_active_at')
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'avatar' => $user->avatar
                ];
            });

        return response()->json($users);
    }
}
