@extends('front.layout')
@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4">
                <h5 class="mb-3"><i class="fa fa-map-marker-alt"></i> ADD A NEW ADDRESS</h5>
                <form action="{{ url('address/save') }}" method="POST">
                    @csrf
                    <button type="button" class="btn btn-primary mb-3"><i class="fa fa-location-arrow"></i> Use my current location</button>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <input type="text" name="name" class="form-control" placeholder="Name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="phone" class="form-control" placeholder="10-digit mobile number" required maxlength="10">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <input type="text" name="pincode" class="form-control" placeholder="Pincode" required maxlength="6">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="locality" class="form-control" placeholder="Locality" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="address" class="form-control" placeholder="Address (Area and Street)" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <input type="text" name="city" class="form-control" placeholder="City/District/Town" required>
                        </div>
                        <div class="col-md-6">
                            <select name="state" class="form-control" required>
                                <option value="">--Select State--</option>
                                <option value="West Bengal">West Bengal</option>
                                <option value="Assam">Assam</option>
                                <option value="Bihar">Bihar</option>
                                <option value="Jharkhand">Jharkhand</option>
                                <!-- Add more states as needed -->
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <input type="text" name="landmark" class="form-control" placeholder="Landmark (Optional)">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="alt_phone" class="form-control" placeholder="Alternate Phone (Optional)">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address Type</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="type" id="home" value="HOME" checked>
                            <label class="form-check-label" for="home">Home (All day delivery)</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="type" id="work" value="WORK">
                            <label class="form-check-label" for="work">Work (Delivery between 10 AM - 5 PM)</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-orange fw-bold">SAVE AND DELIVER HERE</button>
                    <a href="{{ url('buy') }}" class="btn btn-link">CANCEL</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection