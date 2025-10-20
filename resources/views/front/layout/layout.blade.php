<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Website</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('front/css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @include('front.layout.header')

    <!-- <div id="electronicsCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="{{ asset('front/images/electronics1.jpg') }}" class="d-block w-100" alt="Electronics 1">
          <div class="carousel-caption d-none d-md-block">
            <h2 class="fw-bold" style="background: #ffe6b3; color: #222; display:inline-block; padding:0.5em 1em; border-radius:8px;">FLAT 50% SALE</h2>
            <p class="fs-4">MEN T-SHIRTS</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="{{ asset('front/images/electronics2.jpg') }}" class="d-block w-100" alt="Electronics 2">
          <div class="carousel-caption d-none d-md-block">
            <h2 class="fw-bold" style="background: #ffe6b3; color: #222; display:inline-block; padding:0.5em 1em; border-radius:8px;">Latest Electronics</h2>
            <p class="fs-4">Smartphones & Gadgets</p>
          </div>
        </div>
        <div class="carousel-item">
          <img src="{{ asset('front/images/electronics3.jpg') }}" class="d-block w-100" alt="Electronics 3">
          <div class="carousel-caption d-none d-md-block">
            <h2 class="fw-bold" style="background: #ffe6b3; color: #222; display:inline-block; padding:0.5em 1em; border-radius:8px;">Best Deals</h2>
            <p class="fs-4">Laptops & Accessories</p>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#electronicsCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#electronicsCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div> -->
     @yield('content')
    @include('front.layout.footer')
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Font Awesome JS (optional for some icons) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    @stack('scripts')
    <script>
function syncWishlistCookie() {
    let wishlist = localStorage.getItem('wishlist') || '[]';
    document.cookie = 'wishlist=' + wishlist + ';path=/';
}
syncWishlistCookie();
window.addEventListener('storage', function(e) {
    if (e.key === 'wishlist') syncWishlistCookie();
});
    </script>
</body>
</html>