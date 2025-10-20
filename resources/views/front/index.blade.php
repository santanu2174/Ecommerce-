@extends('front.layout.layout')

@section('content')

@if(session('success'))
  <div class="alert alert-success">
    {{ session('success') }}
  </div>
@endif
<div id="bannerCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
  <div class="carousel-inner">
    @php
      $sliderBanners = $banners->filter(function($banner) { return $banner->type === 'Slider'; })->values();
    @endphp
    @foreach($sliderBanners as $key => $banner)
      <div class="carousel-item @if($key == 0) active @endif">
        <a href="{{ $banner->link ?? '#' }}" @if(!empty($banner->link)) target="_blank" @endif>
          <img src="{{ asset('front/images/banners/' . $banner->image) }}" class="d-block w-100" alt="{{ $banner->alt ?? $banner->title }}">
        </a>
        <div class="carousel-caption d-none d-md-block">
          @if(!empty($banner->title))
            <h2 class="fw-bold" style="background: #ffe6b3; color: #222; display:inline-block; padding:0.5em 1em; border-radius:8px;">{{ $banner->title }}</h2>
          @endif
          @if(!empty($banner->type))
            <p class="fs-4">{{ $banner->type }}</p>
          @endif
        </div>
      </div>
    @endforeach
    
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
<!-- Products Category Heading -->
<div class="container mb-4">
  <div class="row">
    <div class="col-12 text-center">
      <a href="{{ url('products') }}" class="text-decoration-none">
        <h2 class="fw-bold mb-4" style="display:inline-block; color:#222; border-bottom:3px solid #ffe6b3; padding-bottom:8px; cursor:pointer;">Products</h2>
      </a>
    </div>
  </div>
</div>


<!-- Feature Highlights Row -->
<div class="container mb-4">
  <div class="row justify-content-center text-center">
    <div class="col-md-3 col-6 mb-3">
      <div class="p-3 border rounded bg-white h-100">
        <i class="fa fa-check" style="color:#d4a5a5; font-size:2rem;"></i>
        <div class="fw-bold mt-2" style="color:#222;">Quality Product</div>
      </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
      <div class="p-3 border rounded bg-white h-100">
        <i class="fa fa-truck" style="color:#d4a5a5; font-size:2rem;"></i>
        <div class="fw-bold mt-2" style="color:#222;">Free Shipping</div>
      </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
      <div class="p-3 border rounded bg-white h-100">
        <i class="fa fa-exchange-alt" style="color:#d4a5a5; font-size:2rem;"></i>
        <div class="fw-bold mt-2" style="color:#222;">14-Day Return</div>
      </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
      <div class="p-3 border rounded bg-white h-100">
        <i class="fa fa-phone" style="color:#d4a5a5; font-size:2rem;"></i>
        <div class="fw-bold mt-2" style="color:#222;">24/7 Support</div>
      </div>
    </div>
  </div>
</div>

<!-- Product Categories Grid -->
<div class="container mb-5">
<style>
  .category-card {
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    background: #fff;
    border: 1px solid #f3f3f3;
    transition: box-shadow 0.2s, transform 0.2s;
    cursor: pointer;
    margin-bottom: 1.5rem;
  }
  .category-card:hover {
    box-shadow: 0 6px 24px rgba(0,0,0,0.16);
    transform: translateY(-4px) scale(1.03);
    border-color: #ffe6b3;
  }
  .category-card .card-body {
    padding: 2rem 1.2rem 1.5rem 1.2rem;
  }
  .category-card .fw-bold {
    font-size: 1.25rem;
    color: #222;
    margin-bottom: 0.5rem;
  }
</style>
<style>
  .brand-card {
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    background: #fff;
    border: 1px solid #f3f3f3;
    transition: box-shadow 0.2s, transform 0.2s;
    cursor: pointer;
    margin-bottom: 1.5rem;
  }
  .brand-card:hover {
    box-shadow: 0 6px 24px rgba(0,0,0,0.16);
    transform: translateY(-4px) scale(1.03);
    border-color: #ffe6b3;
  }
  .brand-card .card-body {
    padding: 2rem 1.2rem 1.5rem 1.2rem;
  }
  .brand-card .fw-bold {
    font-size: 1.25rem;
    color: #222;
    margin-bottom: 0.5rem;
  }
  .brand-card .text-muted {
    font-size: 1.05rem;
    color: #888;
  }
  .brands-section-bg {
    background: rgb(245, 248, 255);
    border-radius: 18px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.08);
    padding-top: 2.5rem;
    padding-bottom: 2.5rem;
    position: relative;
  }
</style>
@php
  $brands = \App\Models\Brand::where('status', 1)->get();
@endphp
@if($brands->count())
<div class="container mb-5 brands-section-bg">
  <div class="row">
    <div class="col-12 text-center mb-4">
      <h2 class="fw-bold" style="display:inline-block; color:#222; border-bottom:3px solid #ffe6b3; padding-bottom:8px;">
        <span style="border-bottom:2px solid #222; padding-bottom:2px;">Brands</span>
      </h2>
    </div>
  </div>
  <div class="row justify-content-center">
    @foreach($brands as $brand)
      <div class="col-md-3 col-sm-6 mb-4">
  <a href="{{ url('brand/' . $brand->url) }}" class="text-decoration-none">
          <div class="brand-card h-100 text-center">
            <div class="card-body">
              <h5 class="fw-bold mb-2">{{ $brand->name }}</h5>
              <p class="text-muted">{{ Str::limit($brand->description, 80) }}</p>
            </div>
          </div>
        </a>
      </div>
    @endforeach
  </div>
</div>
@endif
  <div class="row justify-content-center">
    <!-- Example category box, repeat for each category -->
    <div class="col-md-3 col-sm-6 mb-4">
  <a href="{{ url('category/electronics') }}" class="text-decoration-none">
  <div class="card category-card h-100">
          <img src="{{ asset('front/images/electronics1.jpg') }}" class="card-img-top" alt="Electronics">
          <div class="card-body text-center">
            <!-- Product count removed as per user request -->
            <h5 class="fw-bold mb-0">Electronics</h5>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-3 col-sm-6 mb-4">
  <a href="{{ url('category/appliance') }}" class="text-decoration-none">
  <div class="card category-card h-100">
          <img src="{{ asset('front/images/electronics2.jpg') }}" class="card-img-top" alt="Appliances">
          <div class="card-body text-center">
            <!-- Product count removed as per user request -->
            <h5 class="fw-bold mb-0">Appliances</h5>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-3 col-sm-6 mb-4">
      <a href="{{ url('products?category=accessories') }}" class="text-decoration-none">
  <div class="card category-card h-100">
          <img src="{{ asset('front/images/electronics3.jpg') }}" class="card-img-top" alt="Accessories">
          <div class="card-body text-center">
            <!-- Product count removed as per user request -->
            <h5 class="fw-bold mb-0">Accessories</h5>
          </div>
        </div>
      </a>
    </div>
    <!-- Add more categories as needed -->
  </div>
</div>

<!-- Featured Products Section -->
 <!-- New Arrivals Section -->
    <div class="container mb-5">
      <div class="row">
        <div class="col-12 text-center mb-4">
          <h2 class="fw-bold" style="display:inline-block; color:#222; border-bottom:3px solid #ffe6b3; padding-bottom:8px;">
            <span style="border-bottom:2px solid #222; padding-bottom:2px;">New Arrivals</span>
          </h2>
        </div>
      </div>
      <div id="newArrivalsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
          @php
            $chunkSize = 3;
            $chunks = $newArrivals->chunk($chunkSize);
          @endphp
          @foreach($chunks as $chunkIndex => $chunk)
            <div class="carousel-item @if($chunkIndex == 0) active @endif">
              <div class="row justify-content-center">
                @foreach($chunk as $product)
                  <div class="col-md-4 col-sm-6 mb-4">
                    <div class="featured-product-card h-100">
                      <a href="{{ url('product/' . $product->id) }}">
                        <img src="{{ asset('front/images/products/' . ($product->main_image ?? 'default.jpg')) }}" class="card-img-top w-100" alt="{{ $product->product_name }}">
                      </a>
                      <div class="card-body text-center">
                        <h5 class="fw-bold mb-2">{{ $product->product_name }}</h5>
                        <div class="mb-2">
                          <span class="price">₹{{ $product->final_price }}</span>
                          @if($product->product_price > $product->final_price)
                            <span class="old-price">₹{{ $product->product_price }}</span>
                          @endif
                          @if($product->product_discount > 0)
                            <span class="badge bg-success ms-2">{{ $product->product_discount }}% OFF</span>
                          @endif
                        </div>
                        <div class="d-flex justify-content-center gap-3">
                          <a href="{{ url('product/' . $product->id) }}" class="text-decoration-none">
                            <i class="fa fa-eye"></i> View Detail
                          </a>
                          <a href="{{ url('cart/add/' . $product->id) }}" class="text-decoration-none">
                            <i class="fa fa-shopping-cart"></i> Add To Cart
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#newArrivalsCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#newArrivalsCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
<style>
  .featured-product-card {
    transition: box-shadow 0.2s, transform 0.2s;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    background: #fff;
    overflow: hidden;
    border: 1px solid #f3f3f3;
  }
  .featured-product-card:hover {
    box-shadow: 0 6px 24px rgba(0,0,0,0.16);
    transform: translateY(-4px) scale(1.03);
    border-color: #ffe6b3;
  }
  .featured-product-card img {
    border-radius: 16px 16px 0 0;
    object-fit: cover;
    height: 220px;
    background: #f8f8f8;
  }
  .featured-product-card .card-body {
    padding: 1.2rem 1rem 1rem 1rem;
  }
  .featured-product-card .fw-bold {
    font-size: 1.1rem;
    color: #222;
    margin-bottom: 0.5rem;
  }
  .featured-product-card .mb-2 {
    margin-bottom: 0.7rem;
  }
  .featured-product-card .price {
    font-size: 1.3rem;
    color: #d4a500;
    font-weight: bold;
    margin-right: 8px;
  }
  .featured-product-card .old-price {
    color: #888;
    text-decoration: line-through;
    font-size: 1rem;
    margin-right: 8px;
  }
  .featured-product-card .badge {
    font-size: 0.95rem;
    padding: 0.35em 0.7em;
    border-radius: 8px;
  }
  .featured-product-card .d-flex a {
    font-size: 0.98rem;
    color: #444;
    transition: color 0.2s;
  }
  .featured-product-card .d-flex a:hover {
    color: #d4a500;
    text-decoration: underline;
  }
</style>
<div class="container mb-5">
  <div class="row">
    <div class="col-12 text-center mb-4">
      <h2 class="fw-bold" style="display:inline-block; color:#222; border-bottom:3px solid #ffe6b3; padding-bottom:8px;">
        <span style="border-bottom:2px solid #222; padding-bottom:2px;">Featured Products</span>
      </h2>
    </div>
  </div>
  <div class="row justify-content-center">
    @foreach($featuredProducts as $product)
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="featured-product-card h-100">
          <a href="{{ url('product/' . $product->id) }}">
            <img src="{{ asset('front/images/products/' . ($product->main_image ?? 'default.jpg')) }}" class="card-img-top w-100" alt="{{ $product->product_name }}">
          </a>
          <div class="card-body text-center">
            <h5 class="fw-bold mb-2">{{ $product->product_name }}</h5>
            <div class="mb-2">
              <span class="price">₹{{ $product->final_price }}</span>
              @if($product->product_price > $product->final_price)
                <span class="old-price">₹{{ $product->product_price }}</span>
              @endif
              @if($product->product_discount > 0)
                <span class="badge bg-success ms-2">{{ $product->product_discount }}% OFF</span>
              @endif
            </div>
            <div class="d-flex justify-content-center gap-3">
              <a href="{{ url('product/' . $product->id) }}" class="text-decoration-none">
                <i class="fa fa-eye"></i> View Detail
              </a>
              <a href="{{ url('cart/add/' . $product->id) }}" class="text-decoration-none">
                <i class="fa fa-shopping-cart"></i> Add To Cart
              </a>
            </div>
          </div>
        </div>
      </div>
    @endforeach
     <!-- <div class="col-md-3 col-sm-6 mb-4">
      <div class="card shadow-sm h-100">
        <a href="{{ url('product/4') }}">
          <img src="{{ asset('front/images/electronics1.jpg') }}" class="card-img-top" alt="Product Name">
        </a>
        <div class="card-body text-center">
          <h5 class="fw-bold mb-2">Product Name</h5>
          <div class="mb-2">
            <span class="fw-bold" style="font-size:1.2rem; color:#222;">₹1000</span>
            <span class="text-muted" style="text-decoration:line-through; margin-left:8px;">₹1500</span>
          </div>
          <div class="d-flex justify-content-center gap-3">
            <a href="{{ url('product/4') }}" class="text-decoration-none text-secondary">
              <i class="fa fa-eye"></i> View Detail
            </a>
            <a href="{{ url('cart/add/4') }}" class="text-decoration-none text-secondary">
              <i class="fa fa-shopping-cart"></i> Add To Cart
            </a>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="card shadow-sm h-100">
        <a href="{{ url('product/4') }}">
          <img src="{{ asset('front/images/electronics1.jpg') }}" class="card-img-top" alt="Product Name">
        </a>
        <div class="card-body text-center">
          <h5 class="fw-bold mb-2">Product Name</h5>
          <div class="mb-2">
            <span class="fw-bold" style="font-size:1.2rem; color:#222;">₹1000</span>
            <span class="text-muted" style="text-decoration:line-through; margin-left:8px;">₹1500</span>
          </div>
          <div class="d-flex justify-content-center gap-3">
            <a href="{{ url('product/4') }}" class="text-decoration-none text-secondary">
              <i class="fa fa-eye"></i> View Detail
            </a>
            <a href="{{ url('cart/add/4') }}" class="text-decoration-none text-secondary">
              <i class="fa fa-shopping-cart"></i> Add To Cart
            </a>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="card shadow-sm h-100">
        <a href="{{ url('product/4') }}">
          <img src="{{ asset('front/images/electronics1.jpg') }}" class="card-img-top" alt="Product Name">
        </a>
        <div class="card-body text-center">
          <h5 class="fw-bold mb-2">Product Name</h5>
          <div class="mb-2">
            <span class="fw-bold" style="font-size:1.2rem; color:#222;">₹1000</span>
            <span class="text-muted" style="text-decoration:line-through; margin-left:8px;">₹1500</span>
          </div>
          <div class="d-flex justify-content-center gap-3">
            <a href="{{ url('product/4') }}" class="text-decoration-none text-secondary">
              <i class="fa fa-eye"></i> View Detail
            </a>
            <a href="{{ url('cart/add/4') }}" class="text-decoration-none text-secondary">
              <i class="fa fa-shopping-cart"></i> Add To Cart
            </a>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="card shadow-sm h-100">
        <a href="{{ url('product/4') }}">
          <img src="{{ asset('front/images/electronics1.jpg') }}" class="card-img-top" alt="Product Name">
        </a>
        <div class="card-body text-center">
          <h5 class="fw-bold mb-2">Product Name</h5>
          <div class="mb-2">
            <span class="fw-bold" style="font-size:1.2rem; color:#222;">₹1000</span>
            <span class="text-muted" style="text-decoration:line-through; margin-left:8px;">₹1500</span>
          </div>
          <div class="d-flex justify-content-center gap-3">
            <a href="{{ url('product/4') }}" class="text-decoration-none text-secondary">
              <i class="fa fa-eye"></i> View Detail
            </a>
            <a href="{{ url('cart/add/4') }}" class="text-decoration-none text-secondary">
              <i class="fa fa-shopping-cart"></i> Add To Cart
            </a>
          </div>
        </div>
      </div>
    </div> -->

    <!-- Logo Section -->
<!-- Logo Section -->
@php
  $logoBanners = $banners->filter(function($banner) { return $banner->type === 'Logo'; })->values();
@endphp
@if($logoBanners->count())
@php
  $fixBannerBg = $banners->where('type', 'Fix')->first();
@endphp
<div class="container mb-5" @if($fixBannerBg) style="background: url('{{ asset('front/images/banners/' . $fixBannerBg->image) }}') center/cover no-repeat; border-radius: 18px; box-shadow: 0 2px 16px rgba(0,0,0,0.08); padding-top: 2.5rem; padding-bottom: 2.5rem; position: relative;" @endif>
  <div class="row justify-content-center text-center">
    @foreach($logoBanners as $logo)
      <div class="col-md-2 col-4 mb-3">
        <div class="p-3 border rounded bg-white h-100">
          <img src="{{ asset('front/images/banners/' . $logo->image) }}" alt="{{ $logo->alt ?? 'Logo' }}" style="max-width:80px;">
        </div>
      </div>
    @endforeach
  </div>
</div>
@endif
  </div>
</div>


    @endsection
