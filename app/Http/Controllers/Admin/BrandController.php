<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Admin\BrandService;
use App\Models\Brand;
use Session;

class BrandController extends Controller
{
    protected $brandService;

    public function __construct(BrandService $brandService)
    {
        $this->brandService = $brandService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Session::put('page','brands');
        $result = $this->brandService->brands();
        if($result['status'] === 'error'){
            return redirect('admin/dashboard')->with('error_message', $result['message']);
        }
        return view('admin.brands.index', [
            'brands' => $result['brands'],
            'brandsModule' => $result['brandsModule']
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Add Brand';
        $admin = auth()->guard('admin')->user();
        if($admin->role !== 'admin') {
            $brandRole = \App\Models\AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'brands'
            ])->first();
            if(!$brandRole || $brandRole->edit_access != 1) {
                return redirect()->route('brands.index')->with('error_message', 'You do not have permission to add brands.');
            }
        }
        return view('admin.brands.add_edit_brand',compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string',
        ]);
        $data = $request->all();
        // Handle image upload from file input or Dropzone
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageBase = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $imageExt = $image->getClientOriginalExtension();
            $imageName = time() . '_' . $imageBase . '.' . $imageExt;
            \Log::info('Brand image upload debug:', [
                'original_name' => $image->getClientOriginalName(),
                'base' => $imageBase,
                'ext' => $imageExt,
                'final_name' => $imageName,
                'target_path' => public_path('front/images/brands')
            ]);
            $image->move(public_path('front/images/brands'), $imageName);
            $data['image'] = $imageName;
        }
        // Handle logo upload from file input or Dropzone
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoBase = pathinfo($logo->getClientOriginalName(), PATHINFO_FILENAME);
            $logoExt = $logo->getClientOriginalExtension();
            $logoName = time() . '_' . $logoBase . '.' . $logoExt;
            \Log::info('Brand logo upload debug:', [
                'original_name' => $logo->getClientOriginalName(),
                'base' => $logoBase,
                'ext' => $logoExt,
                'final_name' => $logoName,
                'target_path' => public_path('front/images/brands')
            ]);
            $logo->move(public_path('front/images/brands'), $logoName);
            $data['logo'] = $logoName;
        }
        $result = $this->brandService->addEditBrand($data);
        if ($result['status'] === 'error') {
            return back()->with('error_message', $result['message'])->withInput();
        }
        return redirect()->route('brands.index')->with('success_message', $result['message']);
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
        $title = 'Edit Brand';
        $admin = auth()->guard('admin')->user();
        if($admin->role !== 'admin') {
            $brandRole = \App\Models\AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'brands'
            ])->first();
            if(!$brandRole || $brandRole->edit_access != 1) {
                return redirect()->route('brands.index')->with('error_message', 'You do not have permission to edit brands.');
            }
        }
        $brand = Brand::findOrFail($id);
        return view('admin.brands.add_edit_brand',compact('title','brand'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $result = $this->brandService->addEditBrand($request->all(), $id);
        if ($result['status'] === 'error') {
            return back()->with('error_message', $result['message'])->withInput();
        }
        return redirect()->route('brands.index')->with('success_message', $result['message']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $admin = auth()->guard('admin')->user();
        if($admin->role !== 'admin') {
            $brandRole = \App\Models\AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'brands'
            ])->first();
            if(!$brandRole || $brandRole->full_access != 1) {
                return redirect()->back()->with('error_message', 'You do not have permission to delete brands.');
            }
        }
        $result = $this->brandService->deleteBrand($id);
        $msgType = isset($result['message']) && str_contains($result['message'], 'permission') ? 'error_message' : 'success_message';
        return redirect()->back()->with($msgType, $result['message']);

    }
}
