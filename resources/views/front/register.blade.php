@extends('front.layout.layout')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4" style="color:#a97c7c;">Register</h2>
    <div class="row justify-content-center">
        <div class="col-md-7">
            <form method="POST" action="{{ route('register.submit') }}">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" required>
                </div>
                <div class="mb-3">
                    <label for="mobile" class="form-label">Mobile Number</label>
                    <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Your Mobile Number" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Create Password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Register As</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="register_as" id="customer" value="customer" checked>
                        <label class="form-check-label" for="customer">Customer</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="register_as" id="vendor" value="vendor">
                        <label class="form-check-label" for="vendor">Vendor</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
        </div>
    </div>
</div>
@endsection
