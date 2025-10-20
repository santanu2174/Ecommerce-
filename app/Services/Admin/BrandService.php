<?php
namespace App\Services\Admin;

use App\Models\Brand;
use App\Models\AdminsRole;
use illuminate\Support\Facades\Auth;

class BrandService
{
	
    public function brands(){
        $brands = Brand::get();
        $admin = Auth::guard('admin')->user();
        $status = "success";
        $message = "";
        $brandModule = [];
        //Admin has full access
        if($admin->role == "admin"){
            $brandModule = [
                'view_access' => 1,
                'edit_access' => 1,
                'full_access' => 1
            ];



        }else{
            $brandModuleCount = AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'brands'
            ])->count();
            if($brandModuleCount == 0){
                $status = "error";
                $message = "This feature is restricted for you!";

            }else{
                $brandModule = AdminsRole::where([
                    'subadmin_id' => $admin->id,
                    'module' => 'brands'
                ])->first()->toArray();

            }
        }
        return [
            "brands" => $brands,
            "brandsModule" => $brandModule,
            "status" => $status,
            "message" => $message
        ];
    }
    public function deleteBrand($id){
        Brand::where('id', $id)->delete();
        $message = "Brand deleted successfully!";
        return ['message' => $message];
    }

    // Add/Edit Brand logic
    public function addEditBrand($data, $id = null)
    {
        if ($id) {
            $brand = Brand::find($id);
            if (!$brand) {
                return ['status' => 'error', 'message' => 'Brand not found.'];
            }
        } else {
            $brand = new Brand();
        }
        $brand->name = $data['name'] ?? '';
        $brand->url = $data['url'] ?? '';
        $brand->discount = $data['discount'] ?? 0;
        $brand->description = $data['description'] ?? '';
        $brand->meta_title = $data['meta_title'] ?? '';
        $brand->meta_description = $data['meta_description'] ?? '';
        $brand->meta_keywords = $data['meta_keywords'] ?? '';
        $brand->status = $data['status'] ?? 1;
        // Always save image/logo if present in $data
        if (array_key_exists('image', $data) && $data['image']) {
            $brand->image = $data['image'];
        }
        if (array_key_exists('logo', $data) && $data['logo']) {
            $brand->logo = $data['logo'];
        }
        $brand->save();
        return ['status' => 'success', 'message' => $id ? 'Brand updated successfully.' : 'Brand added successfully.', 'brand' => $brand];
    }
}