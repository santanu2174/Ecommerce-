@extends('front.layout.layout')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">My Wishlist</h2>
    @if(isset($products) && $products->isEmpty())
        <div class="alert alert-info">Your wishlist is empty.</div>
    @else
        <ul class="list-group">
            @foreach($products as $product)
                <li class="list-group-item d-flex align-items-center">
                    <a href="{{ url('product/' . $product->id) }}" style="display:flex; align-items:center; flex:1; text-decoration:none; color:inherit;">
                        <img src="{{ asset('front/images/products/' . ($product->main_image ?? 'default.jpg')) }}" alt="{{ $product->product_name }}" style="width:80px; height:80px; object-fit:cover; margin-right:20px;">
                        <div style="flex:1;">
                            <div class="fw-bold">{{ $product->product_name }}</div>
                            <div class="text-muted">{{ $product->description }}</div>
                        </div>
                    </a>
                    <button class="btn btn-sm btn-danger ms-3" onclick="removeFromWishlist({{ $product->id }})">Remove</button>
                </li>
            @endforeach
        </ul>
    @endif
    <script>
    // Sync wishlist cookie with localStorage for backend access
    function syncWishlistCookie() {
        let wishlist = localStorage.getItem('wishlist') || '[]';
        document.cookie = 'wishlist=' + wishlist + ';path=/';
    }
    syncWishlistCookie();
    window.addEventListener('storage', syncWishlistCookie);
    function removeFromWishlist(id) {
        // If user is authenticated, remove from DB via AJAX
        fetch('{{ url('wishlist/remove') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ product_id: id, _token: '{{ csrf_token() }}' })
        }).then(function(r){ return r.json(); }).then(function(data){
            if (data.status === 'ok' || data.status === 'missing') {
                // Update header count
                var cs = document.getElementById('wishlistCount');
                if (cs) cs.textContent = data.count;
                // Also update localStorage for guests
                try {
                    let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
                    wishlist = wishlist.filter(function(pid){ return pid !== id; });
                    localStorage.setItem('wishlist', JSON.stringify(wishlist));
                } catch(e){}
                // Remove item from DOM
                location.reload();
            }
        }).catch(function(){
            // Fallback: remove from localStorage and reload
            let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
            wishlist = wishlist.filter(function(pid){ return pid !== id; });
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
            syncWishlistCookie();
            location.reload();
        });
    }
    function updateWishlistCount() {
        let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
        // Remove any falsy or non-numeric values
        wishlist = wishlist.filter(function(id) { return Number.isInteger(id) && id > 0; });
        var countSpan = document.getElementById('wishlistCount');
        if (countSpan) countSpan.textContent = wishlist.length;
        // If wishlist is empty, set count to 0
        if (wishlist.length === 0 && countSpan) countSpan.textContent = '0';
    }
    function removeDeletedProductsFromWishlist(existingIds) {
        let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
        wishlist = wishlist.filter(function(id) { return Number.isInteger(id) && id > 0; });
        let filtered = wishlist.filter(function(id) { return existingIds.includes(id); });
        if (filtered.length !== wishlist.length) {
            localStorage.setItem('wishlist', JSON.stringify(filtered));
            updateWishlistCount();
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
    updateWishlistCount();
    // Do NOT remove products from wishlist unless Remove button is clicked
    });
    window.addEventListener('storage', function(e) {
        if (e.key === 'wishlist') updateWishlistCount();
    });
    </script>
</div>
@endsection
