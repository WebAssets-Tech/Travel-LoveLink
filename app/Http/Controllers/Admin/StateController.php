<?php 
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\State;
use App\Models\Country;
use App\Http\Requests\StoreStateRequest;
use App\Http\Requests\UpdateStateRequest;
use App\Support\GalleryHelper;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class StateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view-state|create-state|edit-state|delete-state', ['only' => ['index', 'show']]);
        $this->middleware('permission:create-state', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-state', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-state', ['only' => ['destroy']]);
    }

    public function index(): View
    {
        return view('admin.state.index', [
            'states' => State::with('country')->orderBy('order', 'asc')->paginate(10)
        ]);
    }

    public function create(): View
    {
        $countries = Country::where('status', 1)->orderBy('name')->get();
        return view('admin.state.create', compact('countries'));
    }

    public function store(StoreStateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $images = ['image', 'page_bg_image', 'banner_image', 'banner_footer_image'];

        try {
            $data = array_merge($data, GalleryHelper::storeFieldsFromRequest($request, $images, 'state'));

            if ($request->hasFile('additional_images')) {
                $data['gallery'] = GalleryHelper::sync(
                    null,
                    [],
                    $request->file('additional_images', []),
                    'stategallery',
                    true
                );
            }
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        State::create($data);
        Cache::forget('homepage_curated_data');

        return redirect()->back()->withSuccess('New state is added successfully.');
    }

    public function edit(State $state): View
    {
        $countries = Country::where('status', 1)->orderBy('name')->get();
        return view('admin.state.edit', compact('state', 'countries'));
    }

    public function update(UpdateStateRequest $request, State $state): RedirectResponse
    {
        $data = $request->validated();
        $images = ['image', 'page_bg_image', 'banner_image', 'banner_footer_image'];

        try {
            $data = array_merge($data, GalleryHelper::storeFieldsFromRequest($request, $images, 'state', $state));

            $data['gallery'] = GalleryHelper::sync(
                $state->gallery,
                $request->input('delete_images', []),
                $request->file('additional_images', []),
                'stategallery',
                true
            );
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
        unset($data['additional_images'], $data['delete_images']);

        $state->update($data);
        Cache::forget('homepage_curated_data');

        return redirect()->back()->withSuccess('State updated successfully.');
    }

    public function destroy(State $state): RedirectResponse
    {
        $images = ['image', 'page_bg_image', 'banner_image', 'banner_footer_image'];

        foreach ($images as $image) {
            if (!empty($state->$image)) {
                Storage::disk('public')->delete($state->$image);
            }
        }

        GalleryHelper::deleteAll($state->gallery);

        $state->delete();
        Cache::forget('homepage_curated_data');

        return redirect()->route('state.index')->withSuccess('State is deleted successfully.');
    }
}
