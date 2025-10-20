@extends('front.layout.layout')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4" style="color:#a97c7c;">Contact Us</h2>
    <div class="row">
        <div class="col-md-7">
            <form>
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" placeholder="Your Name">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" placeholder="Your Email">
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control" id="message" rows="5" placeholder="Your Message"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
        <div class="col-md-5">
            <div class="bg-light p-4 rounded shadow-sm">
                <h5 class="fw-bold mb-3">Contact Info</h5>
                <p><strong>Email:</strong> info@sitemakers.com</p>
                <p><strong>Phone:</strong> +91 12345 67890</p>
                <p><strong>Address:</strong> 123, Main Street, City, Country</p>
            </div>
        </div>
    </div>
</div>
@endsection
