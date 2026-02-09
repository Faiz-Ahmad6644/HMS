@extends('layouts.admin')

@section('content')
<div class="container pt-4">
    <div class="card">
        <div class="card-header">
            <h3>Booking Details #{{ $booking->id }}</h3>
        </div>
        <div class="card-body">
            <p><strong>Customer:</strong> {{ $booking->customer->name }}</p>
            <p><strong>Room:</strong> {{ $booking->room->room_number }}</p>
            <p><strong>Stay:</strong> {{ $booking->check_in }} to {{ $booking->check_out }}</p>
            <p><strong>Total Price:</strong> Rs. {{ number_format($booking->total_price) }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection