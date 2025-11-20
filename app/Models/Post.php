<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'content',
        'type',
        'repost_of_id',
        'visibility',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function media()
    {
        return $this->hasMany(Media::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function hashtags()
    {
        return $this->belongsToMany(Hashtag::class, 'post_hashtag');
    }

    public function mentions()
    {
        return $this->belongsToMany(User::class, 'mentions', 'post_id', 'user_id');
    }

    public function repostOf()
    {
        return $this->belongsTo(Post::class, 'repost_of_id');
    }

    public function reposts()
    {
        return $this->hasMany(Post::class, 'repost_of_id');
    }

    public function getRenderedContentAttribute()
    {
        // Basic processing - convert newlines to <br>, linkify hashtags/mentions
        $content = e($this->content);
        $content = nl2br($content);
        
        // Linkify hashtags
        $content = preg_replace('/#(\w+)/', '<a href="/search?q=%23$1&type=hashtags" class="text-indigo-600 hover:underline">#$1</a>', $content);
        
        // Linkify mentions
        $content = preg_replace('/@(\w+)/', '<a href="/u/$1" class="text-indigo-600 hover:underline">@$1</a>', $content);
        
        return $content;
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }
}
