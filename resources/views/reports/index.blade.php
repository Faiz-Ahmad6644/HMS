@extends('layouts.admin')

@section('content')
<div class="container-fluid pt-4">
    <div class="row mb-4">
        <div class="col-sm-6">
            <h1 class="m-0">{{ $reportTitle }}</h1>
        </div>
        <div class="col-sm-6 text-right">
            <div class="btn-group">
                <a href="{{ route('reports.index', ['filter' => 'weekly']) }}" 
                   class="btn btn-{{ $filter == 'weekly' ? 'primary' : 'outline-primary' }}">
                    Weekly
                </a>
                <a href="{{ route('reports.index', ['filter' => 'monthly']) }}" 
                   class="btn btn-{{ $filter == 'monthly' ? 'primary' : 'outline-primary' }}">
                    Monthly
                </a>
                <a href="{{ route('reports.download', request()->all()) }}" class="btn btn-danger">
    <i class="fas fa-file-pdf"></i> Download PDF
</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Rs. {{ number_format($totalIncome) }}</h3>
                    <p>Total Income</p>
                </div>
                <div class="icon"><i class="fas fa-hand-holding-usd"></i></div>
            </div>
        </div>
        <div class="col-lg-4 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>Rs. {{ number_format($totalRefunds) }}</h3>
                    <p>Total Refunds</p>
                </div>
                <div class="icon"><i class="fas fa-undo"></i></div>
            </div>
        </div>
        <div class="col-lg-4 col-12">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>Rs. {{ number_format($netProfit) }}</h3>
                    <p>Net Profit</p>
                </div>
                <div class="icon"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>
    </div>
    <div class="card card-outline card-secondary mb-3">
    <div class="card-body">
        <form action="{{ route('reports.index') }}" method="GET" class="form-inline">
            <label class="mr-2">Custom Range:</label>
            <input type="date" name="start_date" class="form-control mr-2" value="{{ request('start_date') }}">
            <input type="date" name="end_date" class="form-control mr-2" value="{{ request('end_date') }}">
            <button type="submit" class="btn btn-dark">Generate Report</button>
            <a href="{{ route('reports.index') }}" class="btn btn-link">Reset</a>
        </form>
    </div>
</div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Transactions in this Period</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Method</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->created_at->format('d M, Y') }}</td>
                        <td>{{ $transaction->description }}</td>
                        <td><span class="badge badge-info">{{ ucfirst($transaction->payment_method) }}</span></td>
                        <td class="text-{{ $transaction->type == 'credit' ? 'success' : 'danger' }}">
                            {{ $transaction->type == 'credit' ? '+' : '-' }} Rs. {{ number_format($transaction->amount) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">No transactions found for this period.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection