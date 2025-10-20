<?php

namespace App\Services\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\AdminsRole;
use App\Models\ProductsAttribute;
use App\Models\ProductsImage;
use GuzzleHttp\Psr7\Request;
use illuminate\support\Facades\Auth;

class ProductService{

    public function products(){
        $products = Product::with('category')->get();
        

        $productsModuleCount = AdminsRole::where([
            'subadmin_id' => Auth::guard('admin')->user()->id,
            'module' => 'products'
        ])->count();
        $status = "success";
        $message = "";
        $productsModule = [];
        if(Auth::guard('admin')->user()->role == 'admin'){
            $productsModule =  [
                'view_access' => 1,
                'edit_access' => 1,
                'full_access' => 1
            ];
        }elseif($productsModuleCount == 0){
            $status = "error";
            $message = "This feature restricted for you";
        }else{
            $productsModule = AdminsRole::where([
                'subadmin_id' => Auth::guard('admin')->user()->id,
                'module' =>  'products'
            ])->first()->toArray();
        }
        return [
            'products' => $products,
            'productsModule' => $productsModule,
            'status' => $status,
            'message' => $message
        ];
    }

    public function updateProductStatus($data){
        $status = ($data['status'] == 'Active') ? 0:1;
        Product::where('id', $data['product_id'])->update(['status' => $status]);
        return $status;
    }
    public function deleteProduct($id){
        Product::where('id', $id)->delete();
        $message = 'Product deleted successfully';
        return['message' => $message];
    }
    public function addEditProduct($request){
        $data = $request->all();

        if(isset($data['id']) && $data['id'] !==""){
            $product = Product::find($data['id']);
            $message = "Porduct Updated Successfully";
        }else{
            $product = new Product;
            $message = "product added Successfully";
        }

        $product->admin_id = Auth::guard('admin')->user()->id;
        $product->admin_type = Auth::guard('admin')->user()->role;

    $product->category_id = $data['category_id'];
    $product->brand_id = $data['brand_id'] ?? null;
        $product->product_name = $data['product_name'];
        $product->product_code = $data['product_code'];
        $product->product_color = $data['product_color'];
        $product->family_color = $data['family_color'];
        $product->group_code = $data['group_code'];
        $product->product_weight = $data['product_weight'] ?? 0;
        $product->product_price = $data['product_price'];
        $product->product_gst = $data['product_gst'] ?? 0;
        $product->product_discount = $data['product_discount'] ?? 0;
        $product->is_featured = $data['is_featured'] ?? 'No';

        //calculate discount
        if(!empty($data['product_discount']) && $data['product_discount']>0){
            $product->discount_applied_on = 'product';
            $product->product_discount_amount =($data['product_price'] * $data['product_discount']) / 100;
        }else{
            $getCategoryDiscount = Category::select('discount')->where('id', $data['category_id'])->first();
            if($getCategoryDiscount && $getCategoryDiscount->discount>0){
                $product->discount_applied_on = 'category';
                $product->product_discount = $getCategoryDiscount->discount;
                $product->product_discount_amount = ($data['product_price'] * $getCategoryDiscount->discount) / 100;
            }else{
                $product->discount_applied_on = '';
                $product->product_discount_amount = 0;
            }
        }

        $product->final_price = $data['product_price'] - $product->product_discount_amount;

        //optional feilds
        $product->description = $data['description'] ?? '';
        $product->wash_care = $data['wash_care'] ?? '';
        $product->search_keywords = $data['search_keywords'] ?? '';
        $product->meta_title = $data['meta_title'] ?? '';
        $product->meta_keywords = $data['meta_keywords'] ?? '';
        $product->meta_description = $data['meta_description'] ?? '';
        $product->status = 1;

        if(!empty($data['main_image_hidden'])){
            $sourcePath = public_path('temp/'.$data['main_image_hidden']);
            $destinationPath = public_path('front/images/products/'. $data['main_image_hidden']);

            if(file_exists($sourcePath)){
                @copy($sourcePath, $destinationPath);
                @unlink($sourcePath);
            }

            $product->main_image = $data['main_image_hidden'];
        }

        //upload product video
        if(!empty($data['product_video_hidden'])){
            $sourcePath = public_path('temp/'.$data['product_video_hidden']);
            $destinationPath = public_path('front/videos/products/'. $data['product_video_hidden']);

            if(file_exists($sourcePath)){
                @copy($sourcePath, $destinationPath);
                @unlink($sourcePath);
            }

            $product->product_video = $data['product_video_hidden'];
        }
        $product->main_image = $request->main_image ?? $product->main_image;
        $product->product_video = $request->product_video ?? $product->product_video;

        $product->save();

        //upload alternative image
        if(!empty($data['product_images'])){
            $imageFiles = is_array($data['product_images']) ? $data['product_images'] : explode(',', $data['product_images']);

            $imageFiles = array_filter($imageFiles);

            foreach($imageFiles as $index => $filename){
                $sourcePath = public_path('temp/' . $filename);
                $destinationPath = public_path('front/images/products/' . $filename);

                if(file_exists($sourcePath)){
                    @copy($sourcePath, $destinationPath);
                    @unlink($sourcePath);
                }

                ProductsImage::create([
                    'product_id' => $product->id,
                    'image' => $filename,
                    'sort' => $index,
                    'status' => 1
                ]);
            }
        }

        //Add Product Attributes
        $total_stock = 0;
        foreach($data['sku'] as $key => $value) {
            if(!empty($value)&&!empty($data['size'][$key])&&!empty($data['price'][$key])){
                $attrCountSKU = ProductsAttribute::join('products','products.id','=','products_attributes.product_id')->where('sku',$value)->count();
                if($attrCountSKU>0){
                    $message = "SKU already exist. Please another SKU";
                    return redirect()->back()->with('success_message',$message);
                }

                $attrCountSize = ProductsAttribute::join('products','products.id','=','products_attributes.product_id')->where(['product_id'=>$product->id,'size'=>$data['size'][$key]])->count();
                if($attrCountSize>0){
                    $message = "Size already exist. Please another Size";
                    return redirect()->back()->with('success_message',$message);
                }

                if(!empty($data['stock'][$key])){
                    $data['stock'][$key] = 0;
                }
                $attribute = new ProductsAttribute;
                $attribute->product_id = $product->id;
                $attribute->sku = $value;
                $attribute->size = $data['size'][$key];
                $attribute->price = $data['price'][$key];
                if(!empty($data['stock'][$key])){
                    $attribute->stock = $data['stock'][$key];
                }
                $attribute->sort = $data['sort'][$key];
                $attribute->status = 1;
                $attribute->save();
                $total_stock = $total_stock + $data['stock'][$key];
            }
        }

        if(isset($data['id']) && $data['id']!="" && isset($data['attrId'])){
            foreach($data['attrId'] as $key => $attr){
               if(!empty($attr)){
                $update_attr = [
                    'price' => $data['update_price'][$key],
                    'stock' => $data['update_stock'][$key],
                    'sort' => $data['update_sort'][$key]
                ];
                ProductsAttribute::where(['id'=>$data['attrId'][$key]])->update($update_attr);
               }
            }
        }

        //update Product Stock on edit product
        if(isset($data['attrId'])){
            foreach($data['attrId'] as $attrKeyId => $attrIdDetails){
                $proAttrUpdate = ProductsAttribute::find($attrIdDetails);
                $proAttrUpdate->stock = $data['update_stock'][$attrKeyId];
                $total_stock = $total_stock + $data['update_stock'][$attrKeyId];
            }
        }
        Product::where('id',$product->id)->update(['stock'=>$total_stock]);

        return $message;




    }
   public function updateAttributeStatus($data){
    $status = ($data['status'] == "Active") ? 0 : 1;
    ProductsAttribute::where('id', $data['attribute_id'])->update(['status' => $status]);
    return $status;
   }

    public function handleImageUpload($file){
        $imageName = time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('front/images/products'),$imageName);
        return $imageName;
    }

    public function handleVideoUpload($file){
        $videoName = time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('front/images/products'),$videoName);
        return $videoName;
    }

    public function deleteProductMainImage($id){
        $product = Product::select('main_image')->where('id', $id)->first();

        if(!$product || !$product->main_image){
            return "No image found.";
        }
        $image_path = public_path('front/images/products/' . $product->main_image);
        $backup_path = public_path('front/images/products/deleted/' . $product->main_image);

        if(file_exists($image_path)){
            // Move image to backup folder
            @rename($image_path, $backup_path);
        }

        Product::where('id', $id)->update(['main_image' => null]);
        $message = "Product main image has been moved to backup folder!";
        return $message;
    }
    public function deleteProductImage($id){
        $image = ProductsImage::find($id);
        if(!$image){
            return 'Image not found.';
        }
        $image_path = public_path('front/images/products/' . $image->image);
        $backup_path = public_path('front/images/products/deleted/' . $image->image);
        if(file_exists($image_path)){
            // Move image to backup folder
            @rename($image_path, $backup_path);
        }
        $image->delete();
        return 'Product image has been moved to backup folder!';
    }
    public function deleteProductMainVideo($id){
                $productVideo = Product::select('product_video')->where('id', $id)->first();
                $product_video_path = public_path('front/videos/products/' . $productVideo->product_video);
                $backup_path = public_path('front/videos/products/deleted/' . $productVideo->product_video);

                // Move product video to backup folder if exists
                if(file_exists($product_video_path)){
                        @rename($product_video_path, $backup_path);
                }

                //Delete product video name from products table
                Product::where('id', $id)->update(['product_video' => '']);
                $message = "Product video has been moved to backup folder!";
                return $message;
    }

    public function deleteProductAttribute($id){
        ProductsAttribute::where('id', $id)->delete();
        return "Product Attribute has been deleted successfully!";

    }
    public function updateImageSorting(array $sortedImages):void{
        foreach ($sortedImages as $imageData) {
            if(isset($imageData['id']) && isset($imageData['sort'])){
                ProductsImage::where('id',$imageData['id'])->update(['sort' => $imageData['sort']]);
            }
        }
    }



}
