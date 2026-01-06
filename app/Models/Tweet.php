<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tweet extends Model
{
    protected $fillable = [
        'blog_post_id',
        'content',
        'status',
        'character_count',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($tweet) {
            $tweet->character_count = mb_strlen($tweet->content);
        });
    }

    public function blogPost(): BelongsTo
    {
        return $this->belongsTo(BlogPost::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isPosted(): bool
    {
        return $this->status === 'posted';
    }

    public function isDiscarded(): bool
    {
        return $this->status === 'discarded';
    }

    public function markAsPosted(): void
    {
        $this->update(['status' => 'posted']);
    }

    public function markAsDiscarded(): void
    {
        $this->update(['status' => 'discarded']);
    }
}
