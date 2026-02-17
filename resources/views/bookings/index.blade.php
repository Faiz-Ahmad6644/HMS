@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 pt-3">
        <h2>All Reservations</h2>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Booking
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Customer</th>
                            <th>Contact</th> 
                            <th>Room</th>
                            <th>Stay Dates</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>{{ $booking->customer_name ?? ($booking->customer->name ?? 'Guest') }}</td>
                                <td>{{ $booking->customer_phone ?? ($booking->customer->phone ?? 'N/A') }}</td>
                                <td>
                                    Room {{ $booking->room->room_number }} 
                                    <br><small class="text-muted">{{ $booking->room->type }}</small>
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($booking->check_in)->format('d M') }} - 
                                    {{ \Carbon\Carbon::parse($booking->check_out)->format('d M, Y') }}
                                </td>
                                <td>Rs {{ number_format($booking->total_price) }}</td>
                                <td>
                                    @php
                                        $badgeClass = 'badge-warning'; // Default
                                        if($booking->status == 'Confirmed') $badgeClass = 'badge-success';
                                        if($booking->status == 'Checked-out') $badgeClass = 'badge-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }} px-3 py-2">
                                        {{ $booking->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center" style="gap: 10px;">
                                        
                                        {{-- FIX: Check for 'Confirmed' instead of 'Booked' --}}
                                        @if($booking->status == 'Confirmed')
                                            <form action="{{ route('bookings.checkout', $booking->id) }}" method="POST" onsubmit="return confirm('Is the guest checking out?');">
                                                @csrf
                                                <button type="submit" class="btn btn-warning btn-sm shadow-sm" style="width: 100px;">
                                                    <i class="fas fa-sign-out-alt"></i> Check-out
                                                </button>
                                            </form>
                                        @endif

                                        @if($booking->status == 'Checked-out')
                                            <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Delete this record?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm shadow-sm" style="width: 100px;">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-info btn-sm">
    <i class="fas fa-eye"></i> View Details
</a>

                                        {{-- Invoice Button --}}
                                        <a href="{{ route('bookings.invoice', $booking->id) }}" class="btn btn-primary btn-sm shadow-sm" target="_blank">
                                            <i class="fas fa-file-invoice"></i> Invoice
                                        </a>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No bookings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection