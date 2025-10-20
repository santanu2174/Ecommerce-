<?php

namespace App\Services\Admin;
use App\Models\Category;
use App\Models\AdminsRole;
use illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\laravel\Facades\Image;

class CategoryService{
    public function categories(){
        $admin = Auth::guard('admin')->user();
        $status = "success";
        $message = "";
        $categoriesModule = [];
        $categories = collect();
        if($admin->role == "admin"){
            $categoriesModule = [
                'view_access' => 1,
                'edit_access' => 1,
                'full_access' => 1
            ];
            $categories = Category::with('parentcategory')->get();
        }else{
            $catRole = AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'categories'
            ])->first();
            if(!$catRole){
                $status = 'error';
                $message = 'This feature is restricted for you';
            }else{
                $categoriesModule = $catRole->toArray();
                if($catRole->view_access == 1){
                    $categories = Category::with('parentcategory')->get();
                }else{
                    $status = 'error';
                    $message = 'You do not have permission to view categories.';
                }
            }
        }
        return [
            "categories" => $categories,
            "categoriesModule" => $categoriesModule,
            "status" => $status,
            "message" => $message
        ];
    }
    public function addEditCategory($request){
        $admin = Auth::guard('admin')->user();
        $data = $request->all();
        if($admin->role != "admin"){
            $catRole = AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'categories'
            ])->first();
            if(!$catRole || $catRole->edit_access != 1){
                return "You do not have permission to add or edit categories.";
            }
        }
        if(isset($data["id"]) && $data["id"] !=""){
            $category = Category::find($data['id']);
            $message = "Category Updated Successfully";
        } else{
            //Add category
            $category = new Category;
            $message = "Category Added Successfully";
        }
        $category->parent_id = !empty($data['parent_id']) ? $data['parent_id'] : null;


        if($request->hasFile('category_image')){
            $image_temp = $request->file('category_image');
            if($image_temp->isValid()){
                $manager = new ImageManager(new Driver());
                $image = $manager->read($image_temp);
                $extension = $image_temp->getClientOriginalExtension();
                $imageName = rand(111, 99999) . '.' . $extension;
                $image_path = 'front/images/categories/' . $imageName;
                $image->save($image_path);
                $category->image = $imageName;
            }
        }
        if($request->hasFile('size_chart')){
            $sizechart_temp = $request->file('size_chart');
            if($sizechart_temp->isValid()){
                $manager = new ImageManager(new Driver());
                $image = $manager->read($sizechart_temp);
                $sizechart_extension = $sizechart_temp->getClientOriginalExtension();
                $sizechartimageName = rand(111, 99999) . '.' . $sizechart_extension;
                $sizechart_image_path = 'front/images/sizecharts/' . $sizechartimageName;
                $image->save($sizechart_image_path);
                $category->size_chart = $sizechartimageName;
            }
        }

        $data['category_name'] = str_replace("-", " " , ucwords(strtolower($data['category_name'])));
        $data['url'] = str_replace(" ", "-", strtolower($data['url']));

        $category->name =$data['category_name'];


        if(empty($data['category_discount'])){
            $data['category_discount'] = 0;
        }

        $category->discount =$data['category_discount'];
        $category->description = $data['description'];
        $category->url = $data['url'];
        $category->meta_title = $data['meta_title'];
        $category->meta_description = $data['meta_description'];
        $category->meta_keywords = $data['meta_keywords'];


        if(!empty($data['menu_status'])) {
            $category->menu_status = 1;

        }else{
            $category->menu_status = 0;
        }

        $category->status = 1;

        $category->save();

        return $message;
        


        

    }

    public function deleteCategory($id){
        $admin = Auth::guard('admin')->user();
        if($admin->role == "admin"){
            Category::where('id',$id)->delete();
            $message = 'Category Deleted Successfully';
            return ['message' => $message];
        }
        $catRole = AdminsRole::where([
            'subadmin_id' => $admin->id,
            'module' => 'categories'
        ])->first();
        if($catRole && $catRole->full_access == 1){
            Category::where('id',$id)->delete();
            $message = 'Category Deleted Successfully';
            return ['message' => $message];
        }
        return ['message' => "You do not have permission to delete categories."];
    }
}


