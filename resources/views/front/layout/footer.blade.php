@push('styles')
<link href="{{ asset('front/css/footer.css') }}" rel="stylesheet">
@endpush
<footer class="site-footer bg-light pt-5 pb-3">
    <div class="container">
        <div class="row text-center text-md-start">
            <div class="col-md-3 mb-4 mb-md-0">
                <h2 class="fw-bold" style="color:#b97a7a;">S<span style="color:#444">ite M</span>akers</h2>
                <p class="mt-3 mb-2">Welcome to <b>SiteMakers</b>, a leading platform where developers come to build powerful Laravel and full-stack web applications.</p>
                <p class="mb-1"><i class="fas fa-map-marker-alt me-2"></i>CP, NEW DELHI, INDIA</p>
                <p class="mb-1"><i class="fas fa-envelope me-2"></i>info@sitemakers.in</p>
                <p><i class="fas fa-phone me-2"></i>+91-99999-99999</p>
            </div>
            <div class="col-md-3 mb-4 mb-md-0">
                <h5 class="fw-bold">Quick Links</h5>
                <ul class="list-unstyled mt-3">
                    <li><a href="#" class="footer-link">About Us</a></li>
                    <li><a href="#" class="footer-link">Contact Us</a></li>
                    <li><a href="#" class="footer-link">FAQ</a></li>
                    <li><a href="#" class="footer-link">Terms & Conditions</a></li>
                    <li><a href="#" class="footer-link">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4 mb-md-0">
                <h5 class="fw-bold">Collection</h5>
                <ul class="list-unstyled mt-3">
                    <li><a href="#" class="footer-link">Clothing</a></li>
                    <li><a href="#" class="footer-link">Electronics</a></li>
                    <li><a href="#" class="footer-link">Appliances</a></li>
                    <li><a href="#" class="footer-link">Accessories</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5 class="fw-bold">Newsletter</h5>
                <form class="mt-3">
                    <input type="email" class="form-control mb-2" placeholder="Your Email">
                    <button type="submit" class="btn w-100" style="background:#d2a6a6;color:#fff;">Subscribe Now</button>
                </form>
            </div>
        </div>
        <div class="row mt-4 align-items-center">
            <div class="col-md-8 text-center text-md-start">
                <small>
                    &copy; <b>SiteMakers</b>. All Rights Reserved. Designed by <b>SiteMakers.in</b><br>
                    Distributed By <span style="color:#b97a7a;">Stack Developers</span>
                </small>
            </div>
            <div class="col-md-4 text-center text-md-end">
                <img src="https://img.icons8.com/color/48/000000/visa.png" height="24" alt="Visa"/>
                <img src="https://img.icons8.com/color/48/000000/mastercard.png" height="24" alt="Mastercard"/>
                <img src="https://img.icons8.com/color/48/000000/paypal.png" height="24" alt="Paypal"/>
                <img src="https://img.icons8.com/color/48/000000/amex.png" height="24" alt="Amex"/>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-12 text-center">
                <a href="#" class="btn btn-sm" style="background:#b97a7a;color:#fff;border-radius:50%;"><i class="fas fa-chevron-up"></i></a>
                <span class="ms-2">Youtube.com/StackDevelopers</span>
            </div>
        </div>
    </div>
</footer>
<style>
.site-footer { font-size: 15px; background: #f7f8fa; }
.site-footer h2, .site-footer h5 { color: #b97a7a; }
.footer-link { color: #444; text-decoration: none; transition: color 0.2s; display: block; margin-bottom: 8px; }
.footer-link:hover { color: #b97a7a; transform: translateX(8px); transition: all 0.3s; }
.site-footer ul { padding-left: 0; }
.site-footer .btn { font-weight: 500; }
</style>
<script>
document.querySelectorAll('.footer-link').forEach(function(link){
    link.addEventListener('click',function(e){
        e.preventDefault();
        link.classList.add('animate__animated','animate__pulse');
        setTimeout(function(){
            link.classList.remove('animate__animated','animate__pulse');
        },600);
    });
});
</script>
