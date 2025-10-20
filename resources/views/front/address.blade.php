@extends('front.layout')
@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <span>2</span> DELIVERY ADDRESS
                </div>
                <div class="card-body">
                    <form action="{{ url('order/summary') }}" method="POST">
                        @csrf
                        @foreach($addresses as $address)
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="address_id" id="address{{ $address['id'] }}" value="{{ $address['id'] }}" {{ $loop->first ? 'checked' : '' }}>
                                <label class="form-check-label" for="address{{ $address['id'] }}">
                                    <strong>{{ $address['name'] }}</strong>
                                    <span class="badge bg-secondary ms-2">{{ $address['type'] }}</span>
                                    <span class="ms-2">{{ $address['phone'] }}</span><br>
                                    {{ $address['address'] }}, {{ $address['city'] }}, {{ $address['state'] }} - <strong>{{ $address['pincode'] }}</strong>
                                </label>
                            </div>
                        @endforeach
                        <button type="submit" class="btn btn-warning mt-2">DELIVER HERE</button>
                    </form>
                    <div class="mt-3">
                        <a href="{{ url('address/list') }}">View all {{ count($addresses) }} addresses</a> |
                        <a href="{{ url('address/add') }}">Add a new address</a>
                    </div>
                </div>
            </div>
        </div>
        {{-- Price details removed as per request --}}
    </div>
</div>
@endsection