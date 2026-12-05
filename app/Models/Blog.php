<?php

namespace App\Models;

use App\Models\Concerns\ClearsHomepageCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory, ClearsHomepageCache;

    protected static array $cacheKeysToForget = [
        'homepage_curated_data',
        'global_layout_shared_data',
    ];

    protected $fillable = [
        'title',
        'category',
        'slug',
        'content',
        'youtube_link',
        'image',
        'page_bg_image',
        'banner_image',
        'tags',
        'published_at',
        'author',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'status',
    ];

    protected $casts = [
        'tags' => 'array', // Auto-converts JSON tags to an array
        'status' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($blog) {
            $blog->slug = Str::slug($blog->title);
        });
    }
}
