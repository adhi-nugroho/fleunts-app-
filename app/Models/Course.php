<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    protected $fillable = ['name', 'slug'];

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}

class Course extends Model
{
    protected $fillable = ['program_id', 'title', 'tutor', 'level', 'cefr', 'description'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
