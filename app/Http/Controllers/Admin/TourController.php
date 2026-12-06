<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; 
use App\Models\State;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\Destination;
use App\Models\Activity;
use App\Http\Requests\StoreTourRequest;
use App\Http\Requests\UpdateTourRequest;
use App\Support\GalleryHelper;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class TourController extends Controller
{
    /**
     * Instantiate a new TourController instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view-tour|create-tour|edit-tour|delete-tour', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-tour', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-tour', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-tour', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.tour.index', [
            'tours' => Tour::with(['destinations', 'categories', 'activities','state.country'])->latest()->paginate(20)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    { 
        $states = State::with('country')->where('status', 1)->orderBy('name')->get();
        $tourcategories = TourCategory::all();
        $activities = Activity::all();
        $destinations = Destination::all();
        return view('admin.tour.create',compact('tourcategories','activities','destinations','states'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTourRequest $request): RedirectResponse
    {      
        $data = $request->validated();
        $images = ['image', 'page_bg_image', 'banner_image'];

        foreach ($images as $image) {
            if ($request->hasFile($image)) { 
                // Store new image
                $data[$image] = $request->file($image)->store('tour', 'public');
            }
        } 
        $data['gallery'] = GalleryHelper::sync(
            null,
            [],
            $request->file('additional_images', []),
            'tour/gallery'
        );
        $data['footer_gallery'] = GalleryHelper::sync(
            null,
            [],
            $request->file('footer_images', []),
            'tour/footergallery'
        );
        if ($request->has('itinerary')) {
            $data['itinerary'] = GalleryHelper::normalizeArray($request->input('itinerary'));
        }
        unset($data['additional_images'], $data['footer_images']);
        if (empty($data['venue_date'])) {
            $data['venue_date'] = now()->format('Y-m-d');
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('tours', 'rating')) {
            unset($data['rating']);
        }
        $tour = Tour::create($data);
        
        $tour->destinations()->sync($request->input('destination_ids', []));
        $tour->categories()->sync($request->input('category_ids', []));
        $tour->activities()->sync($request->input('activity_ids', []));
        \Illuminate\Support\Facades\Cache::forget('homepage_curated_data');

        return redirect()->back() 
            ->withSuccess('New tour  is added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tour $tour): View
    {   
        $states = State::with('country')->where('status', 1)->orderBy('name')->get();
        $tourcategories = TourCategory::all();
        $activities = Activity::all();
        $destinations = Destination::all();
            
        $selectedCategories = $tour->categories->pluck('id')->toArray();
        $selectedActivities = $tour->activities->pluck('id')->toArray();
        $selectedDestinations = $tour->destinations->pluck('id')->toArray();
        return view('admin.tour.edit',
        compact('tour',
                'tourcategories',
                'activities',
                'destinations',
                'selectedCategories',
                'selectedActivities',
                'selectedDestinations',
                'states'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTourRequest $request, Tour $tour): RedirectResponse
    {     
        $data = $request->validated();
        $images = ['image', 'page_bg_image', 'banner_image'];

        foreach ($images as $image) {
            if ($request->hasFile($image)) {
                // Delete old image if exists
                if (!empty($tour->$image)) {
                    \Storage::disk('public')->delete($tour->$image);
                }
        
                // Store new image
                $data[$image] = $request->file($image)->store('tour', 'public');
            }
        } 
        $deleteImages = $request->input('delete_images', []);

        if (!empty($tour->gallery) || $request->hasFile('additional_images')) {
            $data['gallery'] = GalleryHelper::sync(
                $tour->gallery,
                $deleteImages,
                $request->file('additional_images', []),
                'tour/gallery'
            );
        }

        $data['footer_gallery'] = GalleryHelper::sync(
            $tour->footer_gallery,
            $deleteImages,
            $request->file('footer_images', []),
            'tour/footergallery'
        );

        if ($request->has('itinerary')) {
            $data['itinerary'] = GalleryHelper::normalizeArray($request->input('itinerary'));
        }
        unset($data['additional_images'], $data['footer_images'], $data['delete_images']);
        if (empty($data['venue_date']) && !empty($tour->venue_date)) {
            $data['venue_date'] = $tour->venue_date;
        } elseif (empty($data['venue_date'])) {
            $data['venue_date'] = now()->format('Y-m-d');
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('tours', 'rating')) {
            unset($data['rating']);
        }
        $tour->update($data);
        $tour->destinations()->sync($request->input('destination_ids', []));
        $tour->categories()->sync($request->input('category_ids', []));
        $tour->activities()->sync($request->input('activity_ids', []));
        \Illuminate\Support\Facades\Cache::forget('homepage_curated_data');

        return redirect()->back()->withSuccess('Tour updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tour $tour): RedirectResponse
    {
        $images = ['image', 'page_bg_image', 'banner_image'];

        foreach ($images as $image) {
            if (!empty($tour->$image)) {
                \Storage::disk('public')->delete($tour->$image);
            }
        } 
        GalleryHelper::deleteAll($tour->gallery);
        GalleryHelper::deleteAll($tour->footer_gallery);
    
        $tour->delete();
        \Illuminate\Support\Facades\Cache::forget('homepage_curated_data');

        return redirect()->route('tour.index')
            ->withSuccess('Tour is deleted successfully.');
    } 


}
