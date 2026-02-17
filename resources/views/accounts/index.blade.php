@extends('layouts.admin')

@section('title', 'Financial Accounts')

@section('content_header')
    <h1>Financial Management Dashboard</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Rs{{ number_format($totalRevenue, 2) }}</h3>
                    <p>Total Revenue (Money In)</p>
                </div>
                <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
            </div>
        </div>
        <div class="col-lg-4 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>Rs{{ number_format($totalRefunds, 2) }}</h3>
                    <p>Total Refunds (Money Out)</p>
                </div>
                <div class="icon"><i class="fas fa-hand-holding-usd"></i></div>
            </div>
        </div>
        <div class="col-lg-4 col-12">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>Rs{{ number_format($netProfit, 2) }}</h3>
                    <p>Net Balance</p>
                </div>
                <div class="icon"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>
    </div>

    <div class="card card-dark">
        <div class="card-header">
            <h3 class="card-title">Recent Transactions</h3>
        </div>
        <div class="card-body p-0">
  <table class="table table-striped">
    <thead>
        <tr>
            @if(auth()->user()->isSuperAdmin()) <th>Hotel</th> @endif
            <th>Date</th>
            <th>Customer</th> <th>Type</th>
            <th>Method</th>
            <th>Amount</th>
            <th>Processed By</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $transaction)
        <tr>
            @if(auth()->user()->isSuperAdmin()) <td>{{ $transaction->hotel->name }}</td> @endif
            <td>{{ $transaction->created_at->format('M d, Y') }}</td>
            
            <td>
                <span class="text-bold">
                    {{ $transaction->customer->name ?? 'Direct Entry' }}
                </span>
            </td>

            <td>
                <span class="badge {{ $transaction->type == 'credit' ? 'badge-success' : 'badge-danger' }}">
                    {{ strtoupper($transaction->type) }}
                </span>
            </td>
            <td>{{ ucfirst($transaction->payment_method) }}</td>
            <td><strong>Rs{{ number_format($transaction->amount, 2) }}</strong></td>
            <td>{{ $transaction->processor->name }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">No transactions recorded yet.</td>
        </tr>
        @endforelse
    </tbody>
</table>
        </div>
    </div>
</div>
@stop