@extends('front.layout.layout')

@section('content')
<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->has('email'))
        <div class="alert alert-danger">
            {{ $errors->first('email') }}
        </div>
    @endif
    <h2 class="fw-bold mb-4" style="color:#a97c7c;">Login</h2>
    <div class="row justify-content-center">
        <div class="col-md-7">
            <form method="POST" action="{{ url('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" autocomplete="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Your Password" autocomplete="current-password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Login As</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="login_as" id="customer" value="customer" checked>
                        <label class="form-check-label" for="customer">Customer</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="login_as" id="vendor" value="vendor">
                        <label class="form-check-label" for="vendor">Vendor</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
        </div>
    </div>
</div>
@endsection
