<?php

namespace App\Models;

use App\Models\Concerns\ClearsHomepageCache;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use ClearsHomepageCache;
    protected $fillable = [
        'name',
        'code',
        'status',
        'image',
        'page_bg_image',
        'banner_image',
        'banner_footer_image',
        'gallery',
    ];

    public function states()
    {
        return $this->hasMany(State::class);
    }

    public function getGalleryArrayAttribute()
    {
        return \App\Support\GalleryHelper::normalizeList($this->gallery);
    }
}