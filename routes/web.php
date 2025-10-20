
<?php
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;

use Illuminate\Support\Facades\Route;
use Intervention\Image\ImageManager;
use illuminate\Support\Facades\Response;
//front controllers
use App\Http\Controllers\Front\IndexController;

use App\Http\Controllers\Admin\AdminController;
use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\Front\WishlistController;


/*Route::get('/', function () {
    return view('welcome');
});*/

//Router for dynamic Resozing
// Route::get('product-image/{size}/{filename}', function($size, $filename){
//     $sizes = config('image_sizes.product');
//     if (!isset($sizes[$size]['width'])) {
//         abort(404,'invalid size.');
//     }
//     $width = $sizes[$size]['width'];
//     $height = $sizes[$size]['height'];
//     $path = public_path('front/images/products/'.$filename);
//     if(!file_exists($path)){
//         abort(404, 'Image not found.');
// }
//     $manager = new ImageManager(new\Intervention\Image\Drivers\Gd\Driver());
//     $image = $manager->read($path)
//     ->resize($width, $height, function($constraint){
//         $constraint->aspectRatio();
//         $constraint->upsize();
//     });
//     $binary = $image->toJpeg(85);
//     return Response::make($binary)->header('Content-type', 'image/jpeg');

    
// });



// Redirect /admin or /admin/ to /admin/login
Route::redirect('admin', 'admin/login');
Route::redirect('admin/', 'admin/login');

Route::prefix('admin')->group(function (){
    //show log in from
route::get('login', [AdminController::class, 'create'])->name('admin.login');

//handle login from submission
Route::post('login', [AdminController::class, 'store'])->name('admin.login.request');


Route::group(['middleware' => ['admin']],function (){
//show dashboard
Route::resource('dashboard', AdminController::class)->only(['index']);

//update password 
Route::get('update-password', [AdminController::class, 'edit'])->name('admin.update-password');
//verify password route
 Route::post('verify-password', [AdminController::class, 'verifyPassword'])->name('admin.verify.password');
//update password route
 Route::post('admin/update-password', [AdminController::class, 'updatePasswordRequest'])->name('admin.update-password.request');


 //update admin details
 Route::get('update-details', [AdminController::class, 'editDetails'])->name('admin.update-details');
//
Route::post('update-details', [AdminController::class, 'updateDetails'])->name('admin.update-details.request');

//delete profile image
Route::post('delete-profile-image', [AdminController::class, 'deleteProfileImage']);
//sub admin
Route::get('subadmins', [AdminController::class, 'subadmins']);

Route::post('update-subadmin-status', [AdminController::class,'updateSubadminStatus']);

//edit vendor
Route::get('add-edit-subadmin/{id?}',[AdminController::class,'addEditSubadmin']);
Route::post('add-edit-subadmin/request', [AdminController::class, 'addEditSubadminRequest']);
//delete vendor
Route::get('delete-subadmin/{id}', [AdminController::class, 'deleteSubadmin']);
Route::get('/update-role/{id}', [AdminController::class, 'updateRole']);
Route::post('/update-role/request', [AdminController::class, 'updateRoleRequest']);
//categories
Route::resource('categories', CategoryController::class);




//Products
Route::resource('products', ProductController::class);
Route::post('update-product-status',[ProductController::class, 'updateProductStatus']);
Route::post('update-attribute-status', [ProductController::class, 'updateAttributeStatus']);
Route::get('delete-product-attribute/{id}', [ProductController::class, 'deleteProductAttribute']);

Route::post('/product/upload-image', [ProductController::class, 'uploadImage'])->name('product.upload.image');
Route::post('/product/upload-images', [ProductController::class,'uploadImages'])->name('product.upload.images');
Route::post('/product/delete-temp-image', [ProductController::class, 'deleteTempImage'])->name('product.delete.temp.image');
Route::get('delete-product-image/{id?}', [ProductController::class, 'deleteProductImage']);

Route::post('/product/upload-video', [ProductController::class,'uploadVideo'])->name('product.upload.video');
Route::get('delete-product-main-image/{id?}', [ProductController::class, 'deleteProductMainImage']);
Route::get('delete-product-video/{id}',[ProductController::class,'deleteProductVideo']);
Route::post('/products/update-image-sorting', [ProductController::class, 'updateImageSorting'])->name('admin.products.update-image-sorting');

    Route::post('/save-column-order', [AdminController::class, 'saveColumnOrder']);
    //Brands
Route::resource('brands', BrandController::class);
Route::post('brands/{id}/delete-image', [BrandController::class, 'deleteImage'])->name('brands.deleteImage');
Route::post('brands/{id}/delete-logo', [BrandController::class, 'deleteLogo'])->name('brands.deleteLogo');
//banner
Route::resource('admin/banners', App\Http\Controllers\Admin\BannerController::class, ['as' => 'admin']);
// Ensure resource route supports DELETE for banner deletion
Route::post('update-banner-status', [BannerController::class, 'updateBannerStatus']);
Route::post('admin/banners/update-status', [BannerController::class, 'updateBannerStatus'])->name('admin.banners.updateStatus');
Route::get('delete-banner/{id}', [BannerController::class, 'deleteBanner']);
Route::post('admin/banners/toggle-status', [App\Http\Controllers\Admin\BannerController::class, 'toggleBannerStatus'])->name('admin.banners.toggleStatus');








 //admin logout
Route::get('logout', [AdminController::class, 'destroy'])->name('admin.logout');
});
});

Route::namespace('App\Http\Controllers\Front')->group(function(){
    Route::get('/', [IndexController::class, 'index']);
});
Route::get('category/{slug}', [App\Http\Controllers\Front\CategoryController::class, 'show'])->name('front.category.show');
Route::get('brand/{slug}', [App\Http\Controllers\Front\BrandController::class, 'showProducts'])->name('front.brand.products');
Route::get('search', [App\Http\Controllers\Front\ProductController::class, 'search'])->name('product.search');
Route::get('product/{id}', [App\Http\Controllers\Front\ProductController::class, 'show'])->name('front.product.details');
Route::get('contact', function() {
    return view('front.contact');
});
use App\Http\Controllers\Front\RegisterController;
Route::get('register', [RegisterController::class, 'showForm']);
Route::post('register', [RegisterController::class, 'register'])->name('register.submit');
Route::get('login', function() {
    return view('front.login');
});
use App\Http\Controllers\Front\LoginController;
// User login and logout routes
Route::get('login', [LoginController::class, 'showForm']);
Route::post('login', [LoginController::class, 'login']);
Route::get('logout', function() {
    \Auth::logout();
    return redirect('login');
});
// View cart page (protected, dynamic)
Route::get('cart', function() {
    if (!Auth::check()) {
        return redirect('login');
    }
    $cart = Session::get('cart', []);
    return view('front.cart', compact('cart'));
});
// Add to cart route
Route::get('cart/add/{id}', function($id) {
    $product = Product::with('category')->findOrFail($id);
    $cart = Session::get('cart', []);
    $ram = isset($_GET['ram']) ? $_GET['ram'] : 'N/A';
    // Only add product if not already in cart
    if (!isset($cart[$id])) {
        $cart[$id] = [
            'id' => $product->id,
            'name' => $product->name ?? $product->product_name,
            'price' => $product->final_price ?? $product->product_price,
            'details' => $product->description,
            'image' => $product->main_image ?? '',
            'color' => $product->color ?? $product->product_color ?? 'N/A',
            'category' => ($product->category && isset($product->category->name)) ? $product->category->name : 'N/A',
            'ram' => $ram,
        ];
        Session::put('cart', $cart);
        return back()->with('success', 'Product added to cart!');
    } else {
        return back()->with('info', 'Product already in cart!');
    }
});
// Wishlist page route - read from wishlists DB table
use App\Models\Wishlist as WishlistModel;
Route::get('wishlist', function() {
    // Read wishlist entries from database for current user
    $userId = Auth::id();
    $wishlists = $userId ? WishlistModel::where('user_id', $userId)->get() : collect();
    // Map wishlist rows to the shape expected by the view (id, product_name, main_image, description)
    $products = $wishlists->map(function($w) {
        return (object) [
            'id' => $w->product_id,
            'product_name' => $w->product_name,
            'main_image' => $w->product_image,
            'description' => $w->product_details,
        ];
    });
    return view('front.wishlist', compact('products'));
})->middleware('auth');

// Add product to wishlists table (store from product details)
Route::post('wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
Route::get('wishlist/count', [WishlistController::class, 'count'])->name('wishlist.count');
Route::post('wishlist/remove', [WishlistController::class, 'remove'])->name('wishlist.remove');

// My Orders page - only for authenticated users
Route::get('orders', function() {
    if (!Auth::check()) {
        return redirect('login');
    }
    $userId = Auth::id();
    $orders = \App\Models\Order::where('user_id', $userId)->orderBy('created_at', 'desc')->get();
    return view('front.orders', compact('orders'));
})->middleware('auth');

Route::get('buy/{id?}', function($id = null) {
    if (!Auth::check()) {
        return redirect('login')->with('error', 'Please login to continue.');
    }
    $userId = Auth::id();
    $addresses = \App\Models\Address::where('user_id', $userId)->get()->toArray();
    if ($id) {
        // Buy Now for single product - store product ID in session to identify single product buy
        Session::put('single_product_buy', $id);
        $product = Product::findOrFail($id);
        $cartItems = [
            [
                'id' => $product->id,
                'name' => $product->product_name,
                'price' => $product->final_price,
                'discount' => $product->product_discount,
                'image' => $product->main_image,
            ]
        ];
        $cartCount = 1;
        $totalPrice = $product->final_price;
        $totalDiscount = round($product->product_price * $product->product_discount / 100);
    } else {
        // Place Order from cart - remove single product buy flag
        Session::forget('single_product_buy');
        $cart = Session::get('cart', []);
        $cartItems = $cart;
        $cartCount = count($cart);
        $totalPrice = array_sum(array_column($cart, 'price'));
        $totalDiscount = 0;
        if (!empty($cart)) {
            $productIds = array_keys($cart);
            $products = Product::whereIn('id', $productIds)->get();
            foreach ($products as $product) {
                $totalDiscount += round($product->product_price * $product->product_discount / 100);
            }
        }
    }
    $promiseFee = 79;
    $totalPayable = $totalPrice + $promiseFee - $totalDiscount;
    $totalSavings = $totalDiscount;
    return view('front.address', compact('addresses', 'cartItems', 'cartCount', 'totalPrice', 'promiseFee', 'totalPayable', 'totalSavings'));
});
Route::get('address/add', function() {
    return view('front.address_add');
});
use App\Models\Address;
use Illuminate\Http\Request;
Route::post('address/save', function(Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:15',
        'pincode' => 'required|string|max:10',
        'locality' => 'nullable|string|max:255',
        'address' => 'required|string|max:255',
        'city' => 'required|string|max:255',
        'state' => 'required|string|max:255',
        'landmark' => 'nullable|string|max:255',
        'alt_phone' => 'nullable|string|max:15',
        'type' => 'required|string',
    ]);
    $data['user_id'] = Auth::id() ?? 1; // Use logged in user or demo user
    Address::create($data);
    return redirect('buy')->with('success', 'Address saved successfully!');
});
Route::get('address/list', function() {
    $userId = Auth::id() ?? 1;
    $addresses = \App\Models\Address::where('user_id', $userId)->get()->toArray();
    return view('front.address_list', compact('addresses'));
});
Route::get('cart/remove/{id}', function($id) {
    $cart = Session::get('cart', []);
    if(isset($cart[$id])) {
        unset($cart[$id]);
        Session::put('cart', $cart);
    }
    return back()->with('success', 'Item removed from cart!');
});
Route::post('order/summary', function() {
    if (!Auth::check()) {
        return redirect('login');
    }
    $userId = Auth::id();
    $addresses = \App\Models\Address::where('user_id', $userId)->get()->toArray();
    $selectedAddressId = request('address_id');
    if ($selectedAddressId) {
        Session::put('selected_address_id', $selectedAddressId);
    }
    $cart = Session::get('cart', []);
    $cartItems = $cart;
    $cartCount = count($cart);
    $totalPrice = array_sum(array_column($cart, 'price'));
    $totalDiscount = 0;
    if (!empty($cart)) {
        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get();
        foreach ($products as $product) {
            $totalDiscount += round($product->product_price * $product->product_discount / 100);
        }
    }
    $promiseFee = 79;
    $totalPayable = $totalPrice + $promiseFee - $totalDiscount;
    $totalSavings = $totalDiscount;
    $user = Auth::user();
    $selectedAddress = null;
    if ($selectedAddressId) {
        $selectedAddress = \App\Models\Address::find($selectedAddressId);
    }
    return view('front.order_summary', compact('addresses', 'cartItems', 'cartCount', 'totalPrice', 'promiseFee', 'totalPayable', 'totalSavings', 'selectedAddressId', 'user', 'selectedAddress'));
});
Route::get('payment', function() {
    $cart = Session::get('cart', []);
    $cartCount = count($cart);
    $totalPrice = array_sum(array_column($cart, 'price'));
    $promiseFee = 79;
    $totalPayable = $totalPrice + $promiseFee;
    return view('front.payment', compact('cartCount', 'totalPrice', 'promiseFee', 'totalPayable'));
});
Route::post('payment/verify', function(Request $request) {
    $upiId = $request->input('upi_id');
    // Simulate UPI verification
    $validUpis = [
        'test@upi' => 'Sandy Kumar',
        'demo@upi' => 'Priti Dutta',
        'user@upi' => 'Santanu Dutta',
    ];
    if(array_key_exists($upiId, $validUpis)) {
        return redirect('payment')->with('upi_name', $validUpis[$upiId]);
    } else {
        return redirect('payment')->with('upi_error', 'Invalid UPI ID. Please try again.');
    }
});

Route::get('payment/process', function(Request $request) {
    $amount = $request->query('amount');
    $selectedOffer = $request->query('selected_offer', 0);
    return view('front.payment_process', compact('amount', 'selectedOffer'));
});

// Razorpay order creation endpoint used by front-end checkout (AJAX)
use Illuminate\Http\Request as HttpRequest;
Route::post('payment/razorpay/create-order', function(HttpRequest $request) {
    $data = $request->json()->all();
    $amount = isset($data['amount']) ? (int)$data['amount'] : 0; // rupees
    $selectedOffer = isset($data['selected_offer']) ? (int)$data['selected_offer'] : 0;

    // Ensure amount is present
    if (!$amount || $amount <= 0) {
        return response()->json(['error' => 'Invalid amount'], 422);
    }

    // Convert to paise for Razorpay
    $amountPaise = $amount * 100;

    // Check for Razorpay SDK
    if (!class_exists('\Razorpay\Api\Api')) {
        return response()->json([
            'error' => 'Razorpay PHP SDK not installed on server. Run `composer require razorpay/razorpay` and set RAZORPAY_KEY and RAZORPAY_SECRET in .env`'
        ], 501);
    }

    $key = env('RAZORPAY_KEY');
    $secret = env('RAZORPAY_SECRET');
    if (!$key || !$secret) {
        return response()->json(['error' => 'Razorpay keys not configured in .env (RAZORPAY_KEY/RAZORPAY_SECRET)'], 501);
    }

    try {
        $api = new \Razorpay\Api\Api($key, $secret);
        $order = $api->order->create([ 'receipt' => 'rcpt_' . time(), 'amount' => $amountPaise, 'currency' => 'INR' ]);
        return response()->json([ 'id' => $order['id'], 'amount' => $amountPaise, 'currency' => 'INR', 'key' => $key ]);
    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});
use App\Models\Order;
Route::get('payment/success', function(Request $request) {
    $amount = $request->query('amount');
    $selectedOffer = $request->query('selected_offer', 0);
    $user = Auth::user();
    $cart = Session::get('cart', []);
    $selectedAddressId = Session::get('selected_address_id');
    $address = $selectedAddressId ? \App\Models\Address::find($selectedAddressId) : \App\Models\Address::where('user_id', $user->id)->latest()->first();
    
    // Generate a unique order_id for this checkout
    $orderId = 'ORD' . time() . rand(1000,9999);
    
    // Check if this is a single product buy (Buy Now button)
    $singleProductBuy = Session::get('single_product_buy');
    
    // --- Razorpay signature verification (if Razorpay params present) ---
    $rp_payment_id = $request->query('razorpay_payment_id');
    $rp_order_id = $request->query('razorpay_order_id');
    $rp_signature = $request->query('razorpay_signature');

    if ($rp_payment_id || $rp_order_id || $rp_signature) {
        // Local HMAC-SHA256 verification to avoid dependency on Razorpay SDK
        $secret = env('RAZORPAY_SECRET');
        if (!$secret) {
            \Log::warning('Razorpay secret not configured; cannot verify payment signature.');
            return redirect('payment')->with('error', 'Payment verification failed (server not configured).');
        }
        try {
            $payload = $rp_order_id . '|' . $rp_payment_id;
            $expected = hash_hmac('sha256', $payload, $secret);
            if (!hash_equals($expected, $rp_signature)) {
                \Log::error('Razorpay signature mismatch. Expected: ' . $expected . ' Got: ' . $rp_signature);
                return redirect('payment')->with('error', 'Payment verification failed.');
            }
            // verification passed
        } catch (\Exception $e) {
            \Log::error('Razorpay signature verification error: ' . $e->getMessage());
            return redirect('payment')->with('error', 'Payment verification failed.');
        }
    }

    if ($singleProductBuy) {
        // Buy Now for single product - create only one order record
        $product = Product::findOrFail($singleProductBuy);
        $created = Order::create([
            'order_id' => $orderId,
            'user_id' => $user->id,
            'user_name' => $user->name,
            'product_name' => $product->product_name,
            'product_details' => $product->description,
            'product_image' => $product->main_image,
            'product_price' => $product->final_price,
            'discount' => 0,
            'offer_price' => $selectedOffer,
            'address' => $address ? json_encode($address->toArray()) : '',
            'payment_amount' => $amount,
            'payment_status' => 'Success',
            'delivery_status' => 'Pending',
            'quantity' => 1,
        ]);
        // Send delivery request for created order
        \App\Services\DeliveryService::requestDelivery($created);
        Session::forget('single_product_buy');
    } else {
        // Multiple products from cart - group by product ID
        $grouped = [];
        foreach ($cart as $item) {
            $pid = $item['id'];
            if (!isset($grouped[$pid])) {
                $grouped[$pid] = $item;
                $grouped[$pid]['quantity'] = 1;
            } else {
                $grouped[$pid]['quantity'] += 1;
            }
        }
        foreach ($grouped as $item) {
            $product = isset($item['id']) ? \App\Models\Product::find($item['id']) : null;
            $details = isset($item['details']) && $item['details'] ? $item['details'] : ($product ? $product->description : '');
            $image = isset($item['image']) && $item['image'] ? $item['image'] : ($product ? $product->main_image : '');
            $price = isset($item['price']) ? $item['price'] : ($product ? $product->final_price : 0);
            $productName = isset($item['name']) ? $item['name'] : ($product ? $product->product_name : '');
            $created = Order::create([
                'order_id' => $orderId,
                'user_id' => $user->id,
                'user_name' => $user->name,
                'product_name' => $productName,
                'product_details' => $details,
                'product_image' => $image,
                'product_price' => $price,
                'discount' => 0,
                'offer_price' => $selectedOffer,
                'address' => $address ? json_encode($address->toArray()) : '',
                'payment_amount' => $amount,
                'payment_status' => 'Success',
                'delivery_status' => 'Pending',
                'quantity' => $item['quantity'],
            ]);
            // Send delivery request for this order record
            \App\Services\DeliveryService::requestDelivery($created);
        }
    }
    
    // Clear cart after successful order
    Session::forget('cart');
    return view('front.payment_success', compact('amount', 'selectedOffer'));
});

Route::get('admin/orders/grouped', function() {
    $orders = Order::orderBy('created_at', 'desc')->get()->groupBy('order_id');
    return view('admin.orders_grouped', compact('orders'));
});

// Admin Order Actions
Route::get('admin/orders/view/{order_id}', function($order_id) {
    $orders = \App\Models\Order::where('order_id', $order_id)->get();
    return view('admin.order_view', compact('orders', 'order_id'));
})->name('admin.orders.view');

Route::get('admin/orders/edit/{order_id}', function($order_id) {
    $orders = \App\Models\Order::where('order_id', $order_id)->get();
    return view('admin.order_edit', compact('orders', 'order_id'));
})->name('admin.orders.edit');

Route::get('admin/orders/delete/{order_id}', function($order_id) {
    \App\Models\Order::where('order_id', $order_id)->delete();
    return redirect('admin/orders/grouped')->with('success', 'Order deleted successfully!');
})->name('admin.orders.delete');
// My Order Details page (user)
use App\Models\Order as OrderModel;
Route::get('orders/{order_id}/{order?}', function($order_id) {
    $order = OrderModel::where('id', $order_id)->firstOrFail();
    // Optionally, fetch all orders with same order_id for multi-item orders
    $group = OrderModel::where('order_id', $order->order_id)->get();
    return view('front.order_details', compact('order', 'group'));
})->middleware('auth')->name('front.order.details');

