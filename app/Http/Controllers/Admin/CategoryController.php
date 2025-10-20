<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Services\Admin\CategoryService;
use App\Http\Requests\Admin\CategoryRequest;
use Session;
use App\Models\ColumnPreference;
use Auth;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService){
        $this->categoryService = $categoryService;
    }
    
    public function index()
    {
        Session::Put('page', 'categories');
        $result = $this->categoryService->categories();
        if($result['status'] === 'error'){
            return redirect('admin/dashboard')->with('error_message', $result['message']);
        }
        $categoriesSaveOrder = ColumnPreference::where('admin_id',Auth::guard('admin')->id())
        ->where('table_name','categories')
        ->value('column_order');
        return view('admin.categories.index',[
            'categories' => $result['categories'],
            'categoriesModule' => $result['categoriesModule'],
            'categoriesSavedOrder' => $categoriesSaveOrder,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Add Category';
        $admin = auth()->guard('admin')->user();
        if($admin->role !== 'admin') {
            $catRole = \App\Models\AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'categories'
            ])->first();
            if(!$catRole || $catRole->edit_access != 1) {
                return redirect()->route('categories.index')->with('error_message', 'You do not have permission to add categories.');
            }
        }
        $category = new Category();
        $getCategories = Category::getCategories('Admin');
        return view('admin.categories.add_edit_category', compact('title','getCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        $message = $this->categoryService->addEditCategory($request);
        return redirect()->route('categories.index')->with('success_message', $message);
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
        $title = 'Edit Category';
        $admin = auth()->guard('admin')->user();
        if($admin->role !== 'admin') {
            $catRole = \App\Models\AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'categories'
            ])->first();
            if(!$catRole || $catRole->edit_access != 1) {
                return redirect()->route('categories.index')->with('error_message', 'You do not have permission to edit categories.');
            }
        }
        $category = Category::findOrFail($id);
        $getCategories = Category::getCategories('Admin');
        return view('admin.categories.add_edit_category',compact('title','category','getCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, string $id)
    {
        $request->merge(['id'=>$id]);
        $message = $this->categoryService->addEditCategory($request);
        return redirect()->route('categories.index')->with('success_message',$message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $admin = auth()->guard('admin')->user();
        if($admin->role !== 'admin') {
            $catRole = \App\Models\AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'categories'
            ])->first();
            if(!$catRole || $catRole->full_access != 1) {
                return redirect()->back()->with('error_message', 'You do not have permission to delete categories.');
            }
        }
        $result = $this->categoryService->deleteCategory($id);
        $msgType = isset($result['message']) && str_contains($result['message'], 'permission') ? 'error_message' : 'success_message';
        return redirect()->back()->with($msgType, $result['message']);
    }
}
