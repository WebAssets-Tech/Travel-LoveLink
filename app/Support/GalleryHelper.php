<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class GalleryHelper
{
    /**
     * Return the first non-empty, non-"0" image path from candidates or gallery list.
     */
    public static function firstValidPath(array $candidates, mixed $gallery = null): ?string
    {
        foreach ($candidates as $path) {
            if (is_string($path)) {
                $clean = trim(str_replace('\\/', '/', $path));
                if ($clean !== '' && $clean !== '0' && strtolower($clean) !== 'null') {
                    return $clean;
                }
            }
        }

        foreach (self::normalizeList($gallery) as $galleryPath) {
            if ($galleryPath !== '' && $galleryPath !== '0' && strtolower($galleryPath) !== 'null') {
                return $galleryPath;
            }
        }

        return null;
    }

    /**
     * Store an uploaded file on the 'public' disk safely with direct move fallback.
     * Throws RuntimeException instead of returning false (which MySQL stores as "0").
     */
    public static function storeUploadedFile(UploadedFile $file, string $folder, ?string $customFileName = null): string
    {
        $cleanFolder = trim(str_replace('\\', '/', $folder), '/');
        $targetDir = storage_path('app/public' . ($cleanFolder !== '' ? '/' . $cleanFolder : ''));

        if (!is_dir($targetDir)) {
            File::ensureDirectoryExists($targetDir, 0775, true);
        }
        if (is_dir($targetDir) && !is_writable($targetDir)) {
            @chmod($targetDir, 0775);
        }

        $stored = false;
        try {
            $stored = $customFileName !== null
                ? $file->storeAs($cleanFolder, $customFileName, 'public')
                : $file->store($cleanFolder, 'public');
        } catch (\Throwable $e) {
            $stored = false;
        }

        if (is_string($stored) && $stored !== '' && $stored !== '0') {
            return $stored;
        }

        $filename = $customFileName ?? $file->hashName();
        try {
            $moved = $file->move($targetDir, $filename);
            if ($moved && is_file($targetDir . DIRECTORY_SEPARATOR . $filename)) {
                @chmod($targetDir . DIRECTORY_SEPARATOR . $filename, 0644);
                return ($cleanFolder !== '' ? $cleanFolder . '/' : '') . $filename;
            }
        } catch (\Throwable $e) {
            throw new \RuntimeException("Unable to save uploaded file into {$targetDir}: " . $e->getMessage(), 0, $e);
        }

        throw new \RuntimeException("Unable to save uploaded file into {$targetDir}. Please ensure the folder is writable on the server (chmod 775).");
    }

    /**
     * Safely delete an existing path on the 'public' disk (ignoring empty or "0" values).
     */
    public static function deletePath(?string $path): void
    {
        if (is_string($path)) {
            $clean = trim(str_replace('\\/', '/', $path));
            if ($clean !== '' && $clean !== '0' && Storage::disk('public')->exists($clean)) {
                Storage::disk('public')->delete($clean);
            }
        }
    }

    /**
     * Store uploaded image fields for a request, replacing old files only after new uploads succeed.
     */
    public static function storeFieldsFromRequest(Request $request, array $fields, string $folder, ?Model $existing = null): array
    {
        $stored = [];
        foreach ($fields as $field) {
            if ($request->hasFile($field)) {
                $newPath = self::storeUploadedFile($request->file($field), $folder);
                if ($existing !== null) {
                    self::deletePath($existing->$field ?? null);
                }
                $stored[$field] = $newPath;
            }
        }
        return $stored;
    }

    /**
     * Store a single uploaded field, replacing an optional previous path only after upload succeeds.
     */
    public static function storeSingleField(Request $request, string $inputName, string $folder, ?string $existingPath = null): ?string
    {
        if (!$request->hasFile($inputName)) {
            return null;
        }
        $newPath = self::storeUploadedFile($request->file($inputName), $folder);
        self::deletePath($existingPath);
        return $newPath;
    }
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
                    $existing[] = self::storeUploadedFile($file, $folder);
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
