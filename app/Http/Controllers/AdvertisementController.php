<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class AdvertisementController extends Controller
{
    public function index(Request $request)
    {
        $companyProfile = $request->user()->companyProfile;

        if (!$companyProfile) {
            abort(403);
        }

        $advertisements = $companyProfile->advertisements()->latest()->get();

        return view('advertisements.index', [
            'advertisements' => $advertisements,
        ]);
    }

    public function store(Request $request)
    {
        $companyProfile = $request->user()->companyProfile;

        if (!$companyProfile) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:4096'],
        ]);

        $limitKey = 'company:'.$companyProfile->id.':ad_post_lock';
        $limitWindow = now()->addHour();

        if (!Cache::add($limitKey, true, $limitWindow)) {
            return back()
                ->withErrors(['ad_limit' => 'You can only post one advertisement per hour.'])
                ->withInput();
        }

        $path = $validated['image']->store('advertisements', 'public');

        $companyProfile->advertisements()->create([
            'title' => $validated['title'] ?? null,
            'image_path' => $path,
            'is_active' => true,
        ]);

        return redirect()->route('company.advertisements.index')
            ->with('status', 'Advertisement posted successfully.');
    }

    public function destroy(Request $request, Advertisement $advertisement)
    {
        $companyProfile = $request->user()->companyProfile;

        if (!$companyProfile || $advertisement->company_profile_id !== $companyProfile->id) {
            abort(403);
        }

        Storage::disk('public')->delete($advertisement->image_path);
        $advertisement->delete();

        return redirect()->route('company.advertisements.index')
            ->with('status', 'Advertisement removed successfully.');
    }
}
