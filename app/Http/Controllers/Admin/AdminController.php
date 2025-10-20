<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PasswordRequest;
use App\Models\Admin;
use App\Models\AdminsRole;
use App\Services\Admin\AdminService;
use Illuminate\Http\Request;
use Auth;
use App\Http\Requests\Admin\LoginRequest;
use App\Http\Requests\Admin\SubadminRequest;
use Session;
use Validator;
use Hash;
use App\Http\Requests\Admin\DetailRequest;
use App\Models\ColumnPreference;



class AdminController extends Controller
{
    protected $adminService;

    public function __construct(AdminService $adminService){
        $this->adminService = $adminService;
    }

    
    public function index(){
        Session::put('page', 'dashboard');
        $categoriesCount = \App\Models\Category::get()->count();
        $productsCount = \App\Models\Product::get()->count();
        $brandsCount = \App\Models\Brand::get()->count();
        $usersCount = \App\Models\User::get()->count();
        $cuponsCount = 0;
        $ordersCount = 0;
        $pagesCount = 0;
        $enquiriesCount = 0;
    return view("admin.dashboard")->with(compact(
            'categoriesCount',
            'productsCount',
            'brandsCount',
            'usersCount',
            'cuponsCount',
            'ordersCount',
            'pagesCount',
            'enquiriesCount'
        ));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.login");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LoginRequest $request)
    {
        $data = $request->all();
        

        $loginStatus = $this->adminService->login($data);
       
        if($loginStatus == "success"){
            return redirect()->route('dashboard.index');
        }elseif($loginStatus == "inactive"){
            return redirect()->back()->with('error_message', 'Your account is inactive.please contact the administrator.');

        }
        
        else{
            return redirect()->back()->with('error_message', 'Invalid Email or Password');
        }

        // if(Auth::guard('admin')->
        // attempt(['email'=>$data['email'],'password'=>$data['password']])){
        //     return redirect('admin/dashboard');

        // }else{
        //     return redirect()->back()->with('error_message', 'Invalid email or password');
        // }
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        Session::put('page','update-password');
        return view('admin.update-password');
    }

    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(admin $admin)
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

    public function verifyPassword(Request $request){
        $data = $request->all();
        return $this->adminService->verifyPassword($data);
    }

    public function updatePasswordRequest(PasswordRequest $request){
        if($request->isMethod('post')){
            $data = $request->input();

            $pwdStatus = $this->adminService->updatePassword($data);
            if($pwdStatus['status'] == "success"){
             return redirect()->back()->with('success_message', $pwdStatus['message']);
            }else{
                return redirect()->back()->with('error_message', $pwdStatus['message']);
            }
        }
    }

    public function editDetails(){
        Session::put('page', 'update-details');
        return view('admin.update_details');
    }

    public function updateDetails(DetailRequest $request){
    Session::put('page', 'update-details');
    if($request->isMethod('post')){
        $this->adminService->updateDetails($request);
        return redirect()->back()->with('success_message', 'Admin details have updated successfully');
    }

  }

     public function deleteProfileImage(Request $request){
        $status = $this->adminService->deleteProfileImage($request->admin_id);
        return response()->json($status);
     }

     public function subadmins(){
        Session::put('page', 'subadmins');
        $subadmins = $this->adminService->subadmins();
        return view('admin.subadmins.subadmins')->with(compact('subadmins'));
     }

     public function updateSubadminStatus(Request $request){
        if($request->ajax()){
            $data=$request->all();
            $status= $this->adminService->updateSubadminStatus($data);
            return response()->json(['status'=>$status, 'subadmin_id'=>$data['subadmin_id']]);
        }
     }

     public function deleteSubadmin($id){
    $result = $this->adminService->deleteSubadmin($id);
    return redirect()->back()->with('success_message', $result['message']);
  }

  public function addEditSubadmin($id= null){
    if($id==""){
        $title = "Add Vendor";
        $subadmindata = array();

    }else{
        $title = "Edit Vendor Details";
        $subadmindata = Admin::find($id);
    }
    return view('admin.subadmins.add_edit_subadmin')->with(compact('title','subadmindata'));

  }
  public function addEditSubadminRequest(SubadminRequest $request){
    if($request->isMethod('post')){
        $result = $this->adminService->addEditSubadmin($request);
        return redirect('admin/subadmins')->with('success_message', $result['message']);
    }
  }
  public function updateRole($id){
    $subadminRoles = AdminsRole::where('subadmin_id', $id)->get()->toArray();
    $subadminDetails = Admin::where('id', $id)->first()->toArray();
    $modules = ['categories', 'products', 'orders', 'users', 'brands', 'guest'];
    $title = "Update ".$subadminDetails['name']." Subadmin Roles/Permission";
    return view('admin.subadmins.update_roles')->with(compact('title', 'id', 'subadminRoles','modules'));
  }

  public function updateRoleRequest(Request $request){
    if($request->isMethod('post')){
        $data = $request->all();
        $service = new AdminService();
        $result = $service->updateRole($request);
        return redirect()->back()->with('success_message', $result['message']);
    }
  }

    public function saveColumnOrder(Request $request){
        \Log::info('saveColumnOrder request', $request->all());
        $userId = Auth::guard('admin')->id();
        $tableName = $request->table_key;
        \Log::info('Received table_key in saveColumnOrder', ['table_key' => $tableName]);
        if(!$tableName){
                \Log::error('Table name missing in saveColumnOrder');
                return response()->json(['status'=>'error', 'message'=>'Table name is required'],400);
        }
        \Log::info('Received column_order in saveColumnOrder', ['column_order' => $request->column_order]);
        \Log::info('saveColumnOrder request', $request->all());
        $updateData = [];
        if ($request->has('column_order')) {
            $updateData['column_order'] = is_array($request->column_order) ? json_encode($request->column_order) : $request->column_order;
        }
        if ($request->has('hidden_columns')) {
            \Log::info('Received hidden_columns', ['raw' => $request->hidden_columns]);
            $hidden = $request->hidden_columns;
            // If it's a JSON string, decode to array and re-encode for consistency
            if (is_string($hidden)) {
                $decoded = json_decode($hidden, true);
                if (is_array($decoded)) {
                    $updateData['hidden_columns'] = json_encode($decoded);
                } else {
                    $updateData['hidden_columns'] = $hidden;
                }
            } else if (is_array($hidden)) {
                $updateData['hidden_columns'] = json_encode($hidden);
            }
            \Log::info('Prepared hidden_columns for DB', ['db' => $updateData['hidden_columns'] ?? null]);
        }
        $result = ColumnPreference::updateOrCreate(
            ['admin_id'=> $userId, 'table_name'=> $tableName],
            $updateData
        );
        \Log::info('ColumnPreference updated', ['saved_column_order' => $result->column_order, 'saved_hidden_columns' => $result->hidden_columns, 'result' => $result]);
        return response()->json(['status'=> 'success']);
    }

    
}
