<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; 
use App\Models\Cab;
use App\Http\Requests\StoreCabRequest;
use App\Http\Requests\UpdateCabRequest;
use App\Support\GalleryHelper;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class CabController extends Controller
{
    /**
     * Instantiate a new CabController instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view-cab|create-cab|edit-cab|delete-cab', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-cab', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-cab', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-cab', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.cab.index', [
            'cabs' => Cab::orderByRaw('CASE WHEN `order` IS NULL THEN 1 ELSE 0 END, `order` ASC, id DESC')->paginate(20)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    { 
        return view('admin.cab.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCabRequest $request): RedirectResponse
    {     
        $data = $request->validated();
        if ($request->has('order')) {
            $data['order'] = $request->filled('order') ? (int)$request->input('order') : 0;
        }
        $images = ['image', 'page_bg_image', 'banner_image'];

        foreach ($images as $image) {
            if ($request->hasFile($image)) { 
                // Store new image
                $data[$image] = $request->file($image)->store('cab', 'public');
            }
        }
        if ($request->hasFile('additional_images')) {
            $additionalImages = [];
            foreach ($request->file('additional_images') as $file) {
                $additionalImages[] = $file->store('destinationgallery', 'public');
            }
            $data['gallery'] = json_encode($additionalImages);
        }

        $data['footer_gallery'] = GalleryHelper::sync(
            null,
            [],
            $request->file('footer_images', []),
            'cab/footergallery',
            true
        );
        Cab::create($data); 

        return redirect()->back() 
            ->withSuccess('New Cab  is added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cab $cab): View
    { 
        return view('admin.cab.edit', compact('cab'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCabRequest $request, Cab $cab): RedirectResponse
    {     
        $data = $request->validated();
        if ($request->has('order')) {
            $data['order'] = $request->filled('order') ? (int)$request->input('order') : 0;
        }
        $images = ['image', 'page_bg_image', 'banner_image'];

        foreach ($images as $image) {
            if ($request->hasFile($image)) {
                // Delete old image if exists
                if (!empty($cab->$image)) {
                    \Storage::disk('public')->delete($cab->$image);
                }
        
                // Store new image
                $data[$image] = $request->file($image)->store('cab', 'public');
            }
        } 
        $data['footer_gallery'] = GalleryHelper::sync(
            $cab->footer_gallery,
            $request->input('delete_images', []),
            $request->file('footer_images', []),
            'cab/footergallery',
            true
        );
        unset($data['footer_images'], $data['delete_images']);
        $cab->update($data);

        return redirect()->back()->withSuccess('Cab  updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cab $cab): RedirectResponse
    {
        $images = ['image', 'page_bg_image', 'banner_image'];

        foreach ($images as $image) {
            if (!empty($cab->$image)) {
                \Storage::disk('public')->delete($cab->$image);
            }
        } 
    
        GalleryHelper::deleteAll($cab->footer_gallery);
        $cab->delete();

        return redirect()->route('cab.index')
            ->withSuccess('Cab is deleted successfully.');
    } 


}