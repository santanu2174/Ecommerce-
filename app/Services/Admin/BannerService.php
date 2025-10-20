<?php
namespace App\Services\Admin;
use App\Models\Banner;
use App\Models\AdminsRole;
use illuminate\Support\Facades\Auth;
use illuminate\Support\Facades\File;

class BannerService{
    public function setBannerStatus($id, $status) {
        $banner = \App\Models\Banner::find($id);
        if ($banner) {
            $banner->status = $status ? 1 : 0;
            $banner->save();
            return $banner->status;
        }
        return null;
    }

    public function banners(){
        $admin =Auth::guard('admin')->user();
        $banners =Banner::orderBy('sort','asc')->get();
        $bannersModuleCount = AdminsRole::where([
            'subadmin_id' => $admin->id,
            'module' => 'banners'
        ])->count();

        $bannersModule = [];

        if($admin->role == "admin"){
            $bannersModule = [
                'view_access' => 1,
                'edit_access' => 1,
                'full_access' => 1,
            ];
        }elseif ($bannersModuleCount == 0) {
            return[
                'status' => 'error',
                'message' => 'this feature restricted for you',
            ];
        }else{
            $bannersModule = AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'banners'
            ])->first()->toArray();
        }

        return [
            'status' => 'success',
            'banners' => $banners,
            'bannersModule' => $bannersModule,

        ];
    }

    public function updateBannerStatus($data){
        $status = ($data['status'] == "Active") ? 0:1;
        Banner::where('id',$data['id'])->update(['status' => $status]);
        return $status;
    }

    //delete banner
     public function deleteBanner($id){
        $banner = Banner::findOrFail($id);
        $bannerImagePath = public_path('front/images/banners/'.$banner->image);
        if(File::exists($bannerImagePath)){
            File::delete($bannerImagePath);
        }

        $banner->delete();

        return['status'=>'success','message' => 'Banner Deleted successfully!'];
     }
}