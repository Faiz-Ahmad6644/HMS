@extends('layouts.admin')

@section('content')
<div class="container pt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Booking Details #{{ $booking->id }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <p><strong>Customer:</strong> {{ $booking->customer->name }}</p>
                            <p><strong>Room:</strong> {{ $booking->room->room_number }}</p>
                            <p><strong>Stay:</strong> {{ $booking->check_in }} to {{ $booking->check_out }}</p>
                        </div>
                        <div class="col-sm-6 text-right">
                             <h4 class="text-muted">Total: Rs. {{ number_format($booking->total_price) }}</h4>
                             <h4 class="text-success">Paid: Rs. {{ number_format($booking->getTotalPaid()) }}</h4>
                             <hr>
                             <h3 class="text-danger">Balance: Rs. {{ number_format($booking->getRemainingBalance()) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Back to List</a>
                    @if($booking->getRemainingBalance() > 0)
                        <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#paymentModal">
                            <i class="fas fa-cash-register"></i> Record Payment
                        </button>
                    @else
                        <span class="badge badge-success float-right p-2">Fully Paid</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Payment History</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Method</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($booking->transactions()->where('payment_method', '!=', 'pending')->get() as $payment)
                            <tr>
                                <td>{{ $payment->created_at->format('d M') }}</td>
                                <td>{{ ucfirst($payment->payment_method) }}</td>
                                <td>Rs. {{ number_format($payment->amount) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center">No payments recorded yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('bookings.record-payment', $booking->id) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white">Record Payment</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Amount (Rs.)</label>
                        <input type="number" name="amount" class="form-control" value="{{ $booking->getRemainingBalance() }}" max="{{ $booking->getRemainingBalance() }}" required>
                    </div>
                    <div class="form-group">
                        <label>Payment Method</label>
                        <select name="payment_method" class="form-control">
                            <option value="cash">Cash</option>
                            <option value="card">Credit/Debit Card</option>
                            <option value="online">Online Transfer</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Payment</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection