@php
    use App\Models\Category;
    use App\Models\Wishlist;
    $categories = Category::where('status', 1)->whereNull('parent_id')->with('subcategories')->get();
    $wishlistCountServer = Auth::check() ? Wishlist::where('user_id', Auth::id())->count() : 0;
@endphp
<header class="site-header">
    <div class="header-top d-flex justify-content-between align-items-center py-2 px-3 bg-light">
        <div>
            <a href="#">FAQs</a> | <a href="#">Help</a> | <a href="#">Support</a>
        </div>
        <div>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
    </div>
    <div class="header-main d-flex align-items-center py-3 px-3">
        <div class="logo me-4">
            
            <span class="fs-3 fw-bold ms-2" style="color:#b97a7a;">Site <span style="color:#444">Makers</span></span>
        </div>
        <form action="{{ url('search') }}" method="GET" class="flex-grow-1 mx-4 d-flex align-items-center">
            @if(!(request()->routeIs('product.search') && request()->has('q')))
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Search for products">
                <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
            </div>
            @endif
            <!-- My Orders removed from the search form and added to header icons below -->
        </form>
        <div class="header-icons ms-auto d-flex align-items-center">
            @if(Auth::check())
                <a href="{{ url('wishlist') }}" id="headerWishlistIcon" class="me-3"><i class="far fa-heart"></i> <span id="wishlistCount">{{ $wishlistCountServer }}</span></a>
                <a href="{{ url('orders') }}" id="headerOrdersLink" class="me-3 text-decoration-none" style="color:#444;"><i class="fas fa-box"></i> My Orders</a>
                <script>
                // Fetch wishlist count from server (DB) for authenticated users, fallback to localStorage for guests
                async function fetchWishlistCountFromDB() {
                    try {
                        const res = await fetch('{{ url('wishlist/count') }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                        if (!res.ok) throw new Error('network');
                        const json = await res.json();
                        return parseInt(json.count) || 0;
                    } catch (e) {
                        return null;
                    }
                }

                function updateWishlistCount() {
                    var countSpan = document.getElementById('wishlistCount');
                    if (!countSpan) return;
                    @if(Auth::check())
                        fetchWishlistCountFromDB().then(function(count){
                            if (count === null) {
                                // fallback to localStorage if request fails
                                let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
                                countSpan.textContent = wishlist.length;
                            } else {
                                countSpan.textContent = count;
                            }
                        });
                    @else
                        let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
                        countSpan.textContent = wishlist.length;
                    @endif
                }

                document.addEventListener('DOMContentLoaded', function() {
                    updateWishlistCount();
                    var icon = document.getElementById('headerWishlistIcon');
                    if (icon) {
                        icon.addEventListener('click', function(e) {
                            // Just navigate to wishlist page
                            e.preventDefault();
                            window.location.href = '/wishlist';
                        });
                    }
                });

                // Update on storage changes and on custom event triggered after DB updates
                window.addEventListener('storage', function(e) {
                    if (e.key === 'wishlist') updateWishlistCount();
                });
                window.addEventListener('wishlist:updated', function() { updateWishlistCount(); });
                </script>
            @endif
            <!-- single server-aware wishlist count updater is defined above; no duplicate fallback script here -->
            @php
                $cartCount = is_array(session('cart')) ? count(session('cart')) : 0;
            @endphp
            <a href="{{ url('cart') }}" class="me-3"><i class="fas fa-shopping-cart"></i> <span>{{ $cartCount }}</span></a>
            @if(Auth::check())
                <span class="me-2">Welcome, {{ Auth::user()->name }}</span>
                <a href="{{ url('logout') }}" class="me-2">Logout</a>
            @else
                <a href="{{ url('login') }}" class="me-2">Login</a>
                <a href="{{ url('register') }}">Register</a>
            @endif
        </div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-light bg-white px-3">
        <ul class="navbar-nav flex-row align-items-center w-100">
            <li class="nav-item dropdown me-3">
                <a class="nav-link dropdown-toggle fw-bold px-4 py-2" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="background:#d2a6a6; color:#222; border-radius:5px;">Categories</a>
                <ul class="dropdown-menu" aria-labelledby="categoriesDropdown">
                    @foreach($categories as $cat)
                        <li class="dropdown-item p-0">
                            <div class="w-100">
                                <a href="{{ url('category/'.$cat->url) }}" class="dropdown-item">{{ $cat->name }}</a>
                                @if($cat->subcategories && $cat->subcategories->count())
                                    <button class="btn btn-sm" style="float:right; background:none; border:none;" onclick="event.stopPropagation(); this.nextElementSibling.classList.toggle('show');">
                                        <span style="font-size:1.2em;">&#9654;</span>
                                    </button>
                                    <ul class="dropdown-menu position-static" style="margin-left:1em;">
                                        @foreach($cat->subcategories as $subcat)
                                            <li class="dropdown-item p-0">
                                                <div class="w-100">
                                                    <a href="{{ url('category/'.$subcat->url) }}" class="dropdown-item">{{ $subcat->name }}</a>
                                                    @if($subcat->subcategories && $subcat->subcategories->count())
                                                        <button class="btn btn-sm" style="float:right; background:none; border:none;" onclick="event.stopPropagation(); this.nextElementSibling.classList.toggle('show');">
                                                            <span style="font-size:1.2em;">&#9654;</span>
                                                        </button>
                                                        <ul class="dropdown-menu position-static" style="margin-left:1em;">
                                                            @foreach($subcat->subcategories as $subsubcat)
                                                                <li><a class="dropdown-item" href="{{ url('category/'.$subsubcat->url) }}">{{ $subsubcat->name }}</a></li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link @if(request()->is('/')) active @endif" href="{{ url('/') }}">Home</a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link @if(request()->is('category/electronics')) active @endif" href="{{ url('category/electronics') }}">Electronics</a>
            </li>
            <li class="nav-item">
                <a class="nav-link @if(request()->is('category/appliance')) active @endif" href="{{ url('category/appliance') }}">Appliances</a>
            </li>
            <li class="nav-item">
                <a class="nav-link @if(request()->is('contact')) active @endif" href="{{ url('contact') }}">Contact</a>
            </li>
        </ul>
    </nav>
    </header>

</header>
<style>
.site-header { box-shadow: 0 2px 8px rgba(0,0,0,0.04); background: #fff; }
.header-top a { color: #444; font-size: 14px; margin-right: 8px; }
.header-main .logo img { vertical-align: middle; }
.header-main .logo span { vertical-align: middle; }
.header-icons a { color: #b97a7a; font-size: 18px; text-decoration: none; }
.navbar-nav .nav-link { color: #222; font-weight: 500; font-size: 16px; }
.navbar-nav .nav-link:hover, .navbar-nav .dropdown-item:hover, .navbar-nav .nav-link.active { color: #fff; background: #b97a7a; border-radius: 5px; }
.dropdown-menu { min-width: 180px; }
</style>

<style>
.dropdown-submenu { position: relative; }
.dropdown-submenu > .dropdown-menu { top: 0; left: 100%; margin-top: -1px; min-width: 180px; display: none; position: absolute; }
.dropdown-submenu > .dropdown-menu.show { display: block; }
.dropdown-submenu > .dropdown-toggle:after { content: "\25B6"; font-size: 0.8em; float: right; margin-left: 8px; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.dropdown-submenu > .dropdown-toggle').forEach(function(toggle) {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            var submenu = this.nextElementSibling;
            var isOpen = submenu.classList.contains('show');
            // Close all other submenus
            document.querySelectorAll('.dropdown-submenu > .dropdown-menu').forEach(function(menu) {
                menu.classList.remove('show');
            });
            // Toggle current submenu
            if (!isOpen) submenu.classList.add('show');
        });
    });
    // Event delegation for closing submenu on outside click
    document.body.addEventListener('click', function(e) {
        document.querySelectorAll('.dropdown-submenu > .dropdown-menu').forEach(function(menu) {
            if (!menu.contains(e.target) && !menu.previousElementSibling.contains(e.target)) {
                menu.classList.remove('show');
            }
        });
    });
});
</script>
