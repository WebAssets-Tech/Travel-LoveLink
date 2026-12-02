<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class YouTubeData extends Model
{
    use HasFactory;

    protected $table="you_tube_data";

    protected $fillable = ['title', 'youtube_link', 'image', 'status', 'description'];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('homepage_curated_data');
        });

        static::deleted(function () {
            Cache::forget('homepage_curated_data');
        });
    }

    /**
     * Extract an 11-character YouTube video ID from watch, share, shorts, live, or embed URLs.
     */
    public static function extractVideoId(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        if (preg_match('/^[\w-]{11}$/', $url)) {
            return $url;
        }

        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        if (str_contains($host, 'youtu.be')) {
            $segment = trim($path, '/');
            $segment = explode('/', $segment)[0] ?? '';
            if (preg_match('/^[\w-]{11}$/', $segment)) {
                return $segment;
            }
        }

        if (str_contains($host, 'youtube.com') || str_contains($host, 'youtube-nocookie.com')) {
            if (!empty($parts['query'])) {
                parse_str($parts['query'], $queryParams);
                if (!empty($queryParams['v']) && preg_match('/^[\w-]{11}$/', $queryParams['v'])) {
                    return $queryParams['v'];
                }
            }

            if (preg_match('/^\/(?:embed|shorts|live|v)\/([\w-]{11})/', $path, $matches)) {
                return $matches[1];
            }
        }

        if (preg_match('/(?:youtu\.be\/|youtube(?:-nocookie)?\.com\/(?:embed\/|shorts\/|live\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/i', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Return a safe iframe-embeddable YouTube URL.
     */
    public function getEmbedUrlAttribute(): ?string
    {
        $videoId = self::extractVideoId($this->youtube_link);
        if ($videoId !== null) {
            return 'https://www.youtube.com/embed/' . $videoId . '?rel=0';
        }

        return null;
    }
}
