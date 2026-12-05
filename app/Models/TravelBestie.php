<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class TravelBestie extends Model
{
    use HasFactory;

    protected $table="travel_bestie";

    protected $fillable = ['title', 'image', 'status', 'description'];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('homepage_curated_data');
        });

        static::deleted(function () {
            Cache::forget('homepage_curated_data');
        });
    }
}
