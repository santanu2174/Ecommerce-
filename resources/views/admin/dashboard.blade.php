
@extends('admin.layout.layout')

@section('content')

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6"><h3 class="mb-0">Dashboard</h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        
        @if(Session::has('success_message'))
                                    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                                        <strong>Success:</strong>{{ Session::get('success_message') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                
        @endif
        @if(Session::has('error_message'))
                                    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                                        <strong>Error:</strong>{{ Session::get('error_message') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
        @endif
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              @php
                $categoryCount = \App\Models\Category::count();
                $productCount = \App\Models\Product::count();
                $brandCount = \App\Models\Brand::count();
                $userCount = \App\Models\User::count();
                $orderCount = class_exists('App\\Models\\Order') ? \App\Models\Order::count() : 0;
                $couponCount = class_exists('App\\Models\\Coupon') ? \App\Models\Coupon::count() : 0;
                $enquiryCount = class_exists('App\\Models\\Enquiry') ? \App\Models\Enquiry::count() : 0;
                $pageCount = class_exists('App\\Models\\Page') ? \App\Models\Page::count() : 0;
              @endphp
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3>{{ $pageCount }}</h3>
                    <p>Pages</p>
                  </div>
                  <a href="{{ url('admin/orders/grouped') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">More info <i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3>{{ $categoryCount }}</h3>
                    <p>Categories</p>
                  </div>
                  <a href="{{ url('admin/categories') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">More info <i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-success">
                  <div class="inner">
                    <h3>{{ $productCount }}</h3>
                    <p>Products</p>
                  </div>
                  <a href="{{ url('admin/products') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">More info <i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-warning">
                  <div class="inner">
                    <h3>{{ $brandCount }}</h3>
                    <p>Brands</p>
                  </div>
                  <a href="{{ url('admin/brands') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">More info <i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-info">
                  <div class="inner">
                    <h3>{{ $userCount }}</h3>
                    <p>Users</p>
                  </div>
                  <a href="{{ url('admin/users') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">More info <i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-danger">
                  <div class="inner">
                    <h3>{{ $orderCount }}</h3>
                    <p>Orders</p>
                  </div>
                  <a href="{{ url('admin/orders/grouped') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">More info <i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-secondary">
                  <div class="inner">
                    <h3>{{ $couponCount }}</h3>
                    <p>Coupons</p>
                  </div>
                  <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">More info <i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-dark">
                  <div class="inner">
                    <h3>{{ $enquiryCount }}</h3>
                    <p>Enquiries</p>
                  </div>
                  <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">More info <i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
            <!--begin::Row-->
            
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>

@endsection

