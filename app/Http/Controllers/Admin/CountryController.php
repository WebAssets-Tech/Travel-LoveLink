<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Http\Requests\StoreCountryRequest;
use App\Http\Requests\UpdateCountryRequest;
use App\Support\GalleryHelper;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class CountryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view-country|create-country|edit-country|delete-country', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-country', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-country', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-country', ['only' => ['destroy']]);
    }

    public function index(): View
    {
        return view('admin.country.index', [
            'countries' => Country::withCount('states')->latest()->paginate(10)
        ]);
    }

    public function create(): View
    {
        return view('admin.country.create');
    }

    public function store(StoreCountryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $images = ['image', 'page_bg_image', 'banner_image', 'banner_footer_image'];

        try {
            $data = array_merge($data, GalleryHelper::storeFieldsFromRequest($request, $images, 'country'));

            if ($request->hasFile('additional_images')) {
                $data['gallery'] = GalleryHelper::sync(
                    null,
                    [],
                    $request->file('additional_images', []),
                    'countrygallery',
                    true
                );
            }
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        Country::create($data);
        Cache::forget('homepage_curated_data');

        return redirect()->back()->withSuccess('New country is added successfully.');
    }

    public function edit(Country $country): View
    {
        return view('admin.country.edit', compact('country'));
    }

    public function update(UpdateCountryRequest $request, Country $country): RedirectResponse
    {
        $data = $request->validated();
        $images = ['image', 'page_bg_image', 'banner_image', 'banner_footer_image'];

        try {
            $data = array_merge($data, GalleryHelper::storeFieldsFromRequest($request, $images, 'country', $country));

            $data['gallery'] = GalleryHelper::sync(
                $country->gallery,
                $request->input('delete_images', []),
                $request->file('additional_images', []),
                'countrygallery',
                true
            );
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
        unset($data['additional_images'], $data['delete_images']);

        $country->update($data);
        Cache::forget('homepage_curated_data');

        return redirect()->back()->withSuccess('Country updated successfully.');
    }

    public function destroy(Country $country): RedirectResponse
    {
        $images = ['image', 'page_bg_image', 'banner_image', 'banner_footer_image'];

        foreach ($images as $image) {
            if (!empty($country->$image)) {
                Storage::disk('public')->delete($country->$image);
            }
        }

        GalleryHelper::deleteAll($country->gallery);

        $country->delete();
        Cache::forget('homepage_curated_data');

        return redirect()->route('country.index')->withSuccess('Country is deleted successfully.');
    }
}