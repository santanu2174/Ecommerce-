<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ColumnPreference;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Services\Admin\ProductService;
use App\Http\Requests\Admin\ProductRequest;
use Session;
use Auth;


class ProductController extends Controller
{
    protected $prductService;


    public function __construct(ProductService $prductService){
        $this->prductService = $prductService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Session::put('page', 'products');
        $result = $this->prductService->products();
        if($result['status'] == "error"){
            return redirect('admin/dashboard')->with('error_message', $result['message']);
        }
         $productsSavedOrder = ColumnPreference::where('admin_id',Auth::guard('admin')->id())
         ->where('table_name','products')
         ->value('column_order');

        return view('admin.products.index', [
            'products' => $result['products'],
            'productsModule' => $result['productsModule'],
            'productsSavedOrder' => $productsSavedOrder
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $title = 'Add Product';
    $getCategories = Category::getCategories('Admin');
    $brands = \App\Models\Brand::all();
    return view('admin.products.add_edit_product', compact('title','getCategories','brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $message = $this->prductService->addEditProduct($request);
        return redirect()->route('products.index')->with('success_message', $message);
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
    $title = 'Edit Product';
    $product = Product::with('product_images', 'attributes')->findOrFail($id);
    $getCategories = Category::getCategories('Admin');
    $brands = \App\Models\Brand::all();
    return view('admin.products.add_edit_product', compact('title', 'product', 'getCategories', 'brands'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, string $id)
    {
        $request->merge(['id' => $id]);
        $message = $this->prductService->addEditProduct($request);
        return redirect()->route('products.index')->with('success_message', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $result = $this->prductService->deleteProduct($id);
        return redirect()->back()->with('success_message', $result['message']);
    }
    public function updateProductStatus(Request $request){
        if($request->ajax()){
            $data = $request->all();
            $status = $this->prductService->updateProductStatus($data);
            return response()->json(['status' => $status, 'product_id' => $data['product_id']]);
        }
    }
    public function uploadImage(Request $request){
        if($request->hasFile('file')){
            $fileName = $this->prductService->handleImageUpload($request->file('file'));
            return response()->json(['fileName' => $fileName]);
        }
        return response()->json(['error' => 'No file uploaded'],400);
    }

    public function uploadImages(Request $request){
        if($request->hasFile('file')){
            $fileName = $this->prductService->handleImageUpload($request->file('file'));
            return response()->json(['fileName' => $fileName]);
        }
        $file = $request->file('file');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('temp'), $filename);
        return response()->json([
            'fileName' => $filename,
            'success' => true
        ]);
    }
    public function deleteProductImage($id){
        $message = $this->prductService->deleteProductImage($id);
        return redirect()->back()->with('success_message', $message);
    }


    public function uploadVideo(Request $request){
        if($request->hasFile('file')){
            $fileName = $this->prductService->handleVideoUpload($request->file('file'));
            return response()->json(['fileName' => $fileName]);
        }
        return response()->json(['error' => 'No file uploaded'],400);
    }
    public function updateAttributeStatus(Request $request){
        if($request->ajax()){
            $data = $request->all();
            $status = $this->prductService->updateAttributeStatus($data);
            return response()->json(['status' => $status, 'attribute_id' => $data['attribute_id']]);
        }
    }

    public function deleteProductMainImage($id){
        $message = $this->prductService->deleteProductMainImage($id);
        return redirect()->back()->with('success_message', $message);
    }

    public function deleteProductVideo($id){
        $message = $this->prductService->deleteProductMainVideo($id);
        return redirect()->back()->with('success_message', $message);
    }
    public function deleteProductAttribute($id){
        $message = $this->prductService->deleteProductAttribute($id);
        return redirect()->back()->with('success_message', $message);
    }
    public function updateImageSorting(Request $request){
        $this->prductService->updateImageSorting($request->sorted_images);
        return response()->json(['status' => 'success']);
    }
    
}
