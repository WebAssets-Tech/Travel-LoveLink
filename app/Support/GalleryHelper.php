<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class GalleryHelper
{
    /**
     * Normalize any gallery/array attribute (null, array, single- or double-encoded JSON)
     * into a flat list of non-empty strings.
     */
    public static function normalizeList(mixed $value): array
    {
        $current = $value;

        for ($i = 0; $i < 3 && is_string($current); $i++) {
            $trimmed = trim($current);
            if ($trimmed === '' || $trimmed === 'null') {
                return [];
            }

            $decoded = json_decode($trimmed, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                break;
            }
            $current = $decoded;
        }

        if (!is_array($current)) {
            return [];
        }

        $items = [];
        foreach ($current as $entry) {
            if (is_string($entry)) {
                $clean = trim(str_replace('\\/', '/', $entry));
                if ($clean !== '') {
                    $items[] = $clean;
                }
            }
        }

        return array_values($items);
    }

    /**
     * Normalize an associative or nested array attribute (such as itinerary/include_exclude).
     */
    public static function normalizeArray(mixed $value): array
    {
        $current = $value;

        for ($i = 0; $i < 3 && is_string($current); $i++) {
            $trimmed = trim($current);
            if ($trimmed === '' || $trimmed === 'null') {
                return [];
            }

            $decoded = json_decode($trimmed, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                break;
            }
            $current = $decoded;
        }

        return is_array($current) ? $current : [];
    }

    /**
     * Sync deletions and newly uploaded gallery images on the 'public' disk.
     *
     * @param  mixed  $currentValue
     * @param  mixed  $deleteImages
     * @param  mixed  $uploadedFiles
     * @param  string $folder
     * @param  bool   $asJson  Set true only for models WITHOUT an 'array' cast on this column.
     */
    public static function sync(
        mixed $currentValue,
        mixed $deleteImages,
        mixed $uploadedFiles,
        string $folder,
        bool $asJson = false
    ): array|string {
        $existing = self::normalizeList($currentValue);

        if (is_array($deleteImages) && !empty($deleteImages)) {
            $toDelete = [];
            foreach ($deleteImages as $path) {
                if (!is_string($path) || trim($path) === '') {
                    continue;
                }
                $cleanPath = trim(str_replace('\\/', '/', $path));
                $toDelete[] = $cleanPath;
                if (Storage::disk('public')->exists($cleanPath)) {
                    Storage::disk('public')->delete($cleanPath);
                }
            }
            if (!empty($toDelete)) {
                $existing = array_values(array_diff($existing, $toDelete));
            }
        }

        if (is_array($uploadedFiles)) {
            foreach ($uploadedFiles as $file) {
                if ($file instanceof UploadedFile && $file->isValid()) {
                    $existing[] = $file->store($folder, 'public');
                }
            }
        }

        $result = array_values($existing);

        return $asJson ? json_encode($result) : $result;
    }

    /**
     * Delete all stored gallery files from the 'public' disk.
     */
    public static function deleteAll(mixed $currentValue): void
    {
        foreach (self::normalizeList($currentValue) as $path) {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
