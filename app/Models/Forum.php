<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForumCategory extends Model
{
    protected $fillable = ['name', 'slug', 'audience'];

    public function threads(): HasMany
    {
        return $this->hasMany(ForumThread::class, 'category_id')->latest();
    }
}

class ForumThread extends Model
{
    protected $fillable = ['category_id', 'user_id', 'title', 'body', 'is_locked'];

    protected $casts = ['is_locked' => 'boolean'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ForumCategory::class, 'category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ForumReply::class, 'thread_id')->oldest();
    }
}

class ForumReply extends Model
{
    protected $fillable = ['thread_id', 'user_id', 'body'];

    public function thread(): BelongsTo
    {
        return $this->belongsTo(ForumThread::class, 'thread_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
