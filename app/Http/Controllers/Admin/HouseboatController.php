<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHouseboatRequest;
use App\Http\Requests\UpdateHouseboatRequest;
use App\Models\Houseboat;
use App\Support\GalleryHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HouseboatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view-houseboat|create-houseboat|edit-houseboat|delete-houseboat', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-houseboat', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-houseboat', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-houseboat', ['only' => ['destroy']]);
    }

    public function index(): View
    {
        return view('admin.houseboat.index', [
            'houseboats' => Houseboat::latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.houseboat.create');
    }

    public function store(StoreHouseboatRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['highlights'] = array_values(array_filter($request->input('highlights', []), fn ($v) => trim((string) $v) !== ''));

        try {
            foreach (['image', 'page_bg_image', 'banner_image', 'banner_footer_image'] as $field) {
                if ($request->hasFile($field)) {
                    $data[$field] = GalleryHelper::storeUploadedFile($request->file($field), 'houseboat');
                }
            }

            if ($request->hasFile('additional_images')) {
                $additionalImages = [];
                foreach ($request->file('additional_images') as $file) {
                    if ($file && $file->isValid()) {
                        $additionalImages[] = GalleryHelper::storeUploadedFile($file, 'houseboat/gallery');
                    }
                }
                $data['gallery'] = $additionalImages;
            }
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        unset($data['additional_images']);
        Houseboat::create($data);
        Cache::forget('homepage_curated_data');

        return redirect()->route('houseboat.index')
            ->withSuccess('New houseboat added successfully.');
    }

    public function edit(Houseboat $houseboat): View
    {
        return view('admin.houseboat.edit', compact('houseboat'));
    }

    public function update(UpdateHouseboatRequest $request, Houseboat $houseboat): RedirectResponse
    {
        $data = $request->validated();
        $data['highlights'] = array_values(array_filter($request->input('highlights', []), fn ($v) => trim((string) $v) !== ''));

        try {
            foreach (['image', 'page_bg_image', 'banner_image', 'banner_footer_image'] as $field) {
                if ($request->hasFile($field)) {
                    $storedPath = GalleryHelper::storeUploadedFile($request->file($field), 'houseboat');
                    if (!empty($houseboat->$field) && $houseboat->$field !== '0' && Storage::disk('public')->exists($houseboat->$field)) {
                        Storage::disk('public')->delete($houseboat->$field);
                    }
                    $data[$field] = $storedPath;
                }
            }

            $data['gallery'] = GalleryHelper::sync(
                $houseboat->gallery,
                $request->input('delete_images', []),
                $request->file('additional_images', []),
                'houseboat/gallery'
            );
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        unset($data['additional_images'], $data['delete_images']);

        $houseboat->update($data);
        Cache::forget('homepage_curated_data');

        return redirect()->back()->withSuccess('Houseboat updated successfully.');
    }

    public function destroy(Houseboat $houseboat): RedirectResponse
    {
        foreach (['image', 'page_bg_image', 'banner_image', 'banner_footer_image'] as $field) {
            if (!empty($houseboat->$field) && $houseboat->$field !== '0' && Storage::disk('public')->exists($houseboat->$field)) {
                Storage::disk('public')->delete($houseboat->$field);
            }
        }

        GalleryHelper::deleteAll($houseboat->gallery);

        $houseboat->delete();
        Cache::forget('homepage_curated_data');

        return redirect()->route('houseboat.index')
            ->withSuccess('Houseboat deleted successfully.');
    }
}
