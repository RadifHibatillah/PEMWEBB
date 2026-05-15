<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Tag extends Model
{
    use HasSlug;

    protected $fillable = [
        'name',
        'slug',
        'color',
    ];

    // ─── Sluggable ────────────────────────────────────────────────
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ─── Relationships ────────────────────────────────────────────
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }

    // ─── Accessors ───────────────────────────────────────────────
    public function getPostsCountAttribute(): int
    {
        return $this->posts()->published()->count();
    }
}