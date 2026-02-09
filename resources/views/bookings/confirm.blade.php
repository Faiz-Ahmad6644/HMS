@extends('layouts.admin')

@section('content')
<div class="container pt-4">
    <h2>Confirm Booking Details</h2>
    <p class="text-muted">Step 2: Review information before saving</p>
    <hr>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">Guest & Room Information</div>
                <div class="card-body">
                    <p><strong>Customer Name:</strong> {{ $customer->name }}</p>
                    <p><strong>Email:</strong> {{ $customer->email }}</p>
                    <p><strong>Phone:</strong> {{ $customer->phone }}</p>
                    <hr>
                    <p><strong>Room Number:</strong> {{ $room->room_number }} ({{ $room->type }})</p>
                    <p><strong>Price per Night:</strong> Rs. {{ number_format($room->price, 0) }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">Stay & Pricing</div>
                <div class="card-body">
                    <p><strong>Check-in:</strong> {{ $checkIn->format('d M, Y') }}</p>
                    <p><strong>Check-out:</strong> {{ $checkOut->format('d M, Y') }}</p>
                    <p><strong>Total Nights:</strong> {{ $nights }}</p>
                    <h4 class="text-success"><strong>Total Price: Rs. {{ number_format($totalPrice, 0) }}</strong></h4>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('bookings.confirmStore') }}" method="POST" class="mt-4">
        @csrf
        {{-- Room and Stay Data --}}
        <input type="hidden" name="room_id" value="{{ $room->id }}">
        <input type="hidden" name="check_in" value="{{ $checkIn->format('Y-m-d') }}">
        <input type="hidden" name="check_out" value="{{ $checkOut->format('Y-m-d') }}">
        <input type="hidden" name="total_price" value="{{ $totalPrice }}">

        {{-- NEW: Guest Data passed as hidden fields instead of an ID --}}
        <input type="hidden" name="customer_name" value="{{ $customer->name }}">
        <input type="hidden" name="customer_email" value="{{ $customer->email }}">
        <input type="hidden" name="customer_phone" value="{{ $customer->phone }}">

        <button type="submit" class="btn btn-success btn-lg px-5">Confirm & Save Booking</button>
        <a href="{{ route('bookings.create') }}" class="btn btn-secondary btn-lg">Go Back</a>
    </form>
</div>
@endsection