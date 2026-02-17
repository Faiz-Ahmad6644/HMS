@extends('layouts.admin')

@section('content')
<div class="container-fluid pt-4">
    <div class="card">
        <div class="card-header bg-dark">
            <h3 class="card-title">General Ledger (All Transactions)</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Ref #</th>
                        <th>Customer</th>
                        <th>Description</th>
                        <th>Type</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $t)
                    <tr>
                        <td>{{ $t->created_at->format('d M, Y') }}</td>
                        <td>#{{ $t->booking_id ?? 'N/A' }}</td>
                        <td>{{ $t->customer->name ?? 'System' }}</td>
                        <td>{{ $t->description }}</td>
                        <td>
                            <span class="badge badge-{{ $t->type == 'credit' ? 'success' : 'danger' }}">
                                {{ strtoupper($t->type) }}
                            </span>
                        </td>
                        <td class="font-weight-bold">Rs. {{ number_format($t->amount) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $transactions->links() }} {{-- This adds pagination buttons --}}
        </div>
    </div>
</div>
@endsection