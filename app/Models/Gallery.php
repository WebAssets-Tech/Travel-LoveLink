<?php

namespace App\Models;

use App\Models\Concerns\ClearsHomepageCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory, ClearsHomepageCache;

    protected static array $cacheKeysToForget = [
        'homepage_curated_data',
        'global_layout_shared_data',
    ];

    protected $fillable = [
        'title',
        'type',
        'file',
        'video_link',
        'order',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function scopeImages($query)
    {
        return $query->where('type', 'image');
    }

    public function scopeVideos($query)
    {
        return $query->where('type', 'video');
    }
}
