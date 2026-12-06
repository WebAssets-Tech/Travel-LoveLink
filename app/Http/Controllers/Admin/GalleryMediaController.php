<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Cab;
use App\Models\Country;
use App\Models\Destination;
use App\Models\DestinationCategory;
use App\Models\DestinationWedding;
use App\Models\Hotel;
use App\Models\Houseboat;
use App\Models\Service;
use App\Models\State;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Support\GalleryHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GalleryMediaController extends Controller
{
    /**
     * Map supported Admin master keys to model class, edit permission, gallery columns, and cast format.
     */
    private const MASTER_MAP = [
        'activity' => [Activity::class, 'edit-activity', ['gallery'], false],
        'cab' => [Cab::class, 'edit-cab', ['footer_gallery', 'gallery'], true],
        'country' => [Country::class, 'edit-country', ['gallery'], true],
        'destination' => [Destination::class, 'edit-destination', ['gallery'], false],
        'destinationcategory' => [DestinationCategory::class, 'edit-destinationcategory', ['gallery'], false],
        'destinationwedding' => [DestinationWedding::class, 'edit-destinationwedding', ['gallery'], false],
        'hotel' => [Hotel::class, 'edit-hotel', ['gallery'], false],
        'houseboat' => [Houseboat::class, 'edit-houseboat', ['gallery'], false],
        'service' => [Service::class, 'edit-service', ['gallery'], false],
        'state' => [State::class, 'edit-state', ['gallery'], true],
        'tour' => [Tour::class, 'edit-tour', ['gallery', 'footer_gallery'], false],
        'tourcategory' => [TourCategory::class, 'edit-tourcategory', ['gallery'], false],
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Remove a single gallery image immediately from storage and the model's gallery JSON/array column.
     */
    public function removeImage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'model' => 'required|string',
            'id' => 'required|integer|min:1',
            'column' => 'required|string',
            'image' => 'required|string',
        ]);

        $masterKey = $validated['model'];
        if (!isset(self::MASTER_MAP[$masterKey])) {
            return response()->json(['success' => false, 'message' => 'Unsupported resource type.'], 422);
        }

        [$modelClass, $permission, $allowedColumns, $asJson] = self::MASTER_MAP[$masterKey];

        if (!$request->user()?->can($permission)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $column = $validated['column'];
        if (!in_array($column, $allowedColumns, true)) {
            return response()->json(['success' => false, 'message' => 'Invalid gallery column.'], 422);
        }

        $record = $modelClass::find($validated['id']);
        if (!$record) {
            return response()->json(['success' => false, 'message' => 'Record not found.'], 404);
        }

        $updated = GalleryHelper::sync($record->$column, [$validated['image']], [], '', $asJson);
        $record->$column = $updated;
        $record->save();

        return response()->json([
            'success' => true,
            'remaining' => count(GalleryHelper::normalizeList($record->$column)),
            'message' => 'Image removed successfully.',
        ]);
    }
}
