<?php
namespace App\Models;

use App\Models\Concerns\ClearsHomepageCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SliderIcon extends Model
{
    use HasFactory, ClearsHomepageCache;

    protected static array $cacheKeysToForget = [
        'homepage_curated_data',
        'global_layout_shared_data',
    ];

    protected $table="slider_icons";

    protected $fillable = ['title', 'image', 'status', 'description', 'link'];
}
