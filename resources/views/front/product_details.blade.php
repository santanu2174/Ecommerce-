@extends('front.layout.layout')

@section('content')
<div class="container py-4">
	<div class="row">
		<div class="col-md-6 d-flex">
			<style>
				.product-main-image {
					width: 100%;
					max-width: 400px;
					height: 350px;
					object-fit: cover;
					border-radius: 16px;
					box-shadow: 0 2px 12px rgba(0,0,0,0.10);
					background: #f8f9fa;
					margin-bottom: 1rem;
					cursor: pointer;
				}
				.product-gallery-vertical {
					display: flex;
					flex-direction: column;
					gap: 10px;
					margin-right: 18px;
				}
				.product-gallery-thumb {
					width: 60px;
					height: 60px;
					object-fit: cover;
					border-radius: 8px;
					box-shadow: 0 1px 6px rgba(0,0,0,0.08);
					background: #f8f9fa;
					cursor: pointer;
					border: 2px solid transparent;
					transition: border 0.2s;
				}
				.product-gallery-thumb.active {
					border: 2px solid #ffe6b3;
				}
			</style>
			@if(isset($product->product_images) && count($product->product_images))
				<div class="product-gallery-vertical">
					@foreach($product->product_images as $gallery)
						<img src="{{ asset('front/images/products/' . $gallery->image) }}" class="product-gallery-thumb" alt="{{ $product->product_name }} gallery" onclick="document.getElementById('mainProductImage').src=this.src; document.querySelectorAll('.product-gallery-thumb').forEach(e=>e.classList.remove('active')); this.classList.add('active');">
					@endforeach
				</div>
			@endif
			<img src="{{ asset('front/images/products/' . ($product->main_image ?? 'default.jpg')) }}" class="product-main-image" alt="{{ $product->product_name }}" id="mainProductImage">
			<script>
				const img = document.getElementById('mainProductImage');
				let zoomed = false;
				img.addEventListener('click', function() {
					zoomed = !zoomed;
					if (zoomed) {
						img.style.maxWidth = '700px';
						img.style.height = '600px';
						img.style.zIndex = '10';
						img.style.boxShadow = '0 4px 32px rgba(0,0,0,0.18)';
						img.style.transition = 'all 0.2s';
					} else {
						img.style.maxWidth = '400px';
						img.style.height = '350px';
						img.style.zIndex = '1';
						img.style.boxShadow = '0 2px 12px rgba(0,0,0,0.10)';
						img.style.transition = 'all 0.2s';
					}
				});
			</script>
		</div>
	<div class="col-md-6 position-relative">
			<h2 class="fw-bold mb-2">{{ $product->product_name }}</h2>
			<div class="mb-2">
				<span class="price h4">₹{{ $product->final_price }}</span>
				@if($product->product_price > $product->final_price)
					<span class="old-price h5 text-muted ms-2"><del>₹{{ $product->product_price }}</del></span>
				@endif
				@if($product->product_discount > 0)
					<span class="badge bg-success ms-2">{{ $product->product_discount }}% OFF</span>
				@endif
			</div>
			<div class="mb-3">
				<span class="fw-semibold">Brand:</span> {{ $product->brand->name ?? '-' }}<br>
				<span class="fw-semibold">Category:</span> {{ $product->category->name ?? '-' }}
			</div>
			<div class="mb-3">
				<span class="fw-semibold">Description:</span>
				<p>{{ $product->description }}</p>
			</div>
			<div class="mb-3">
				<span class="fw-semibold">Warranty:</span> {{ $product->warranty ?? 'N/A' }}
			</div>
			<div class="mb-3">
				<span class="fw-semibold">Color:</span> {{ $product->product_color ?? 'N/A' }}
			</div>
			<div class="mb-3">
				<span class="fw-semibold">RAM:</span>
				<div class="d-flex gap-3 mt-2">
					<div class="form-check">
						<input class="form-check-input" type="radio" name="ram" id="ram4" value="4GB">
						<label class="form-check-label" for="ram4">4GB</label>
					</div>
					<div class="form-check">
						<input class="form-check-input" type="radio" name="ram" id="ram6" value="6GB">
						<label class="form-check-label" for="ram6">6GB</label>
					</div>
					<div class="form-check">
						<input class="form-check-input" type="radio" name="ram" id="ram8" value="8GB">
						<label class="form-check-label" for="ram8">8GB</label>
					</div>
				</div>
			</div>
			<form id="addToCartForm" action="{{ url('cart/add/' . $product->id) }}" method="GET" class="d-flex gap-3 mt-4">
				<input type="hidden" name="ram" id="selectedRam" value="">
				<button type="submit" class="btn btn-warning fw-bold"><i class="fa fa-shopping-cart"></i> Add to Cart</button>
				<a href="{{ url('cart') }}" class="btn btn-success fw-bold"><i class="fa fa-shopping-cart"></i> Go To Cart</a>
			</form>
			<script>
				document.querySelectorAll('input[name="ram"]').forEach(function(radio) {
					radio.addEventListener('change', function() {
						document.getElementById('selectedRam').value = this.value;
					});
				});
				// Set default RAM value if one is checked
				document.addEventListener('DOMContentLoaded', function() {
					var checked = document.querySelector('input[name="ram"]:checked');
					if (checked) {
						document.getElementById('selectedRam').value = checked.value;
					}
				});
			</script>
			<!-- Wishlist and Compare Icons -->
			<div style="position: absolute; top: 0; right: 0; z-index: 2; display: flex; gap: 16px;">
				<a href="#" id="productWishlistIcon"> <i class="far fa-heart"></i> </a>
				<script>
				document.addEventListener('DOMContentLoaded', function() {
					var icon = document.getElementById('productWishlistIcon');
					if (!icon) return;
					icon.addEventListener('click', function(e) {
						e.preventDefault();
						var payload = {
							product_id: {{ $product->id }},
							product_name: "{{ addslashes($product->product_name) }}",
							product_image: "{{ $product->main_image ?? '' }}",
							product_details: "{{ addslashes($product->description ?? '') }}",
							_token: "{{ csrf_token() }}"
						};
						fetch('{{ url('wishlist/add') }}', {
							method: 'POST',
							headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
							body: JSON.stringify(payload)
						}).then(function(r){ return r.json(); }).then(function(data){
							if (data.status === 'ok') {
								alert('Added to wishlist');
								// Update header count from DB and emit custom event for other listeners
								fetch('{{ url('wishlist/count') }}').then(function(r){ return r.json(); }).then(function(c){
									var cs = document.getElementById('wishlistCount');
									if (cs) cs.textContent = c.count;
									// dispatch a custom event so other windows/tabs update too
									window.dispatchEvent(new Event('wishlist:updated'));
								}).catch(function(){ });
							} else if (data.status === 'exists') {
								alert('Already in wishlist');
							}
						}).catch(function(err){
							console.error(err);
						});
					});
				});
				</script>
				<style>
				.wishlist-animate {
					color: #e74c3c !important;
					animation: heartBeat 0.5s;
				}
				@keyframes heartBeat {
					0% { transform: scale(1); }
					30% { transform: scale(1.3); }
					60% { transform: scale(0.9); }
					100% { transform: scale(1); }
				}
				</style>
				<a href="#" title="Compare" style="color:#444; font-size: 2rem; transition: color 0.2s;"><i class="fas fa-balance-scale"></i></a>
			</div>
		</div>
	</div>
</div>
@endsection
