<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function toggleBannerStatus(Request $request)
    {
        $bannerService = app(\App\Services\Admin\BannerService::class);
        $status = $bannerService->setBannerStatus($request->id, $request->status);
        return response()->json(['status' => $status]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bannerService = app(\App\Services\Admin\BannerService::class);
        $result = $bannerService->banners();
        if ($result['status'] === 'error') {
            return redirect()->back()->with('error', $result['message']);
        }
        return view('admin.banners.index', [
            'banners' => $result['banners'],
            'bannersModule' => $result['bannersModule'],
        ]);
    }

    public function updateBannerStatus(Request $request)
    {
        $bannerService = app(\App\Services\Admin\BannerService::class);
        $status = $bannerService->updateBannerStatus($request->all());
        return response()->json(['status' => $status]);
    }

    public function deleteBanner($id)
    {
        $bannerService = app(\App\Services\Admin\BannerService::class);
        $result = $bannerService->deleteBanner($id);
        return redirect()->back()->with($result['status'], $result['message']);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Show add banner form
        return view('admin.banners.add_edit_banner');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'type' => 'required|string|max:255',
            'link' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'alt' => 'nullable|string|max:255',
            'sort' => 'required|integer',
            'status' => 'required|in:0,1',
        ]);

        // Handle image upload to public/front/images/banners
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('front/images/banners'), $imageName);
        } else {
            $imageName = null;
        }

        $banner = new \App\Models\Banner();
        $banner->image = $imageName;
        $banner->type = $validated['type'];
        $banner->link = $validated['link'] ?? '';
        $banner->title = $validated['title'];
        $banner->alt = $validated['alt'] ?? '';
        $banner->sort = $validated['sort'];
        $banner->status = $validated['status'];
        $banner->save();

    return redirect()->route('admin.banners.index')->with('success', 'Banner is successfully added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Show edit banner form
        $banner = \App\Models\Banner::findOrFail($id);
        return view('admin.banners.add_edit_banner', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'type' => 'required|string|max:255',
            'link' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'alt' => 'nullable|string|max:255',
            'sort' => 'required|integer',
            'status' => 'required|in:0,1',
        ]);

        $banner = \App\Models\Banner::findOrFail($id);

        // Handle image upload if new image is provided
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('front/images/banners'), $imageName);
            $banner->image = $imageName;
        }

        $banner->type = $validated['type'];
        $banner->link = $validated['link'] ?? '';
        $banner->title = $validated['title'];
        $banner->alt = $validated['alt'] ?? '';
        $banner->sort = $validated['sort'];
        $banner->status = $validated['status'];
        $banner->save();

            return redirect()->route('admin.banners.index')->with('success', 'Banner update Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $banner = \App\Models\Banner::findOrFail($id);
        // Delete image file if exists
        if ($banner->image) {
            $imagePath = public_path('front/images/banners/' . $banner->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $banner->delete();
    return redirect()->back()->with('success', 'Banner deleted successfully!');
    }
}
