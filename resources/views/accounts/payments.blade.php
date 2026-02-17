@extends('layouts.admin')

@section('content')
<div class="container-fluid pt-4">
    <div class="card">
        <div class="card-header bg-success">
            <h3 class="card-title">Payment History (Cash Inflow)</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Booking ID</th>
                        <th>Customer</th>
                        <th>Method</th>
                        <th>Amount Received</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $p)
                    <tr>
                        <td>{{ $p->created_at->format('d M, Y H:i') }}</td>
                        <td>#{{ $p->booking_id }}</td>
                        <td>{{ $p->customer->name }}</td>
                        <td><span class="badge badge-info">{{ ucfirst($p->payment_method) }}</span></td>
                        <td class="text-success font-weight-bold">Rs. {{ number_format($p->amount) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection