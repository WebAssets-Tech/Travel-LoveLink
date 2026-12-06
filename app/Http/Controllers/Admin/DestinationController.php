<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; 
use App\Models\DestinationCategory;
use App\Models\Destination;
use App\Http\Requests\StoreDestinationRequest;
use App\Http\Requests\UpdateDestinationRequest;
use App\Support\GalleryHelper;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class DestinationController extends Controller
{
    /**
     * Instantiate a new DestinationController instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view-destination|create-destination|edit-destination|delete-destination', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-destination', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-destination', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-destination', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.destination.index', [
            'destinations' => Destination::with(['categories'])->latest()->paginate(20)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    { 
        $destinationcategories = DestinationCategory::all();
        return view('admin.destination.create', compact('destinationcategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDestinationRequest $request): RedirectResponse
    {     
        $data = $request->validated();
        $images = ['image', 'page_bg_image', 'banner_image', 'banner_footer_image'];

        foreach ($images as $image) {
            if ($request->hasFile($image)) { 
                // Store new image
                $data[$image] = $request->file($image)->store('destination', 'public');
            }
        }
        if ($request->hasFile('additional_images')) {
            $data['gallery'] = GalleryHelper::sync(
                null,
                [],
                $request->file('additional_images', []),
                'destinationgallery'
            );
        }
        $destination = Destination::create($data); 
        $destination->categories()->sync($request->input('category_ids', []));

        return redirect()->back() 
            ->withSuccess('New Destination  is added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Destination $destination): View
    { 
        $destinationcategories = DestinationCategory::all();
        $selectedCategories = $destination->categories->pluck('id')->toArray();

        return view('admin.destination.edit', compact('destination', 'destinationcategories', 'selectedCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDestinationRequest $request, Destination $destination): RedirectResponse
    {     
        $data = $request->validated();
        $images = ['image', 'page_bg_image', 'banner_image', 'banner_footer_image'];

        foreach ($images as $image) {
            if ($request->hasFile($image)) {
                // Delete old image if exists
                if (!empty($destination->$image)) {
                    \Storage::disk('public')->delete($destination->$image);
                }
        
                // Store new image
                $data[$image] = $request->file($image)->store('destination', 'public');
            }
        }
        $data['gallery'] = GalleryHelper::sync(
            $destination->gallery,
            $request->input('delete_images', []),
            $request->file('additional_images', []),
            'destinationgallery'
        );
        unset($data['additional_images'], $data['delete_images']);

        $destination->update($data);
        $destination->categories()->sync($request->input('category_ids', []));

        return redirect()->back()->withSuccess('Destination  updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Destination $destination): RedirectResponse
    {
        $images = ['image', 'page_bg_image', 'banner_image', 'banner_footer_image'];

        foreach ($images as $image) {
            if (!empty($destination->$image)) {
                \Storage::disk('public')->delete($destination->$image);
            }
        }
        GalleryHelper::deleteAll($destination->gallery);
    
        $destination->delete();

        return redirect()->route('destination.index')
            ->withSuccess('Destination  is deleted successfully.');
    } 


}
