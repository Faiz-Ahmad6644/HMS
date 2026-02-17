<!DOCTYPE html>
<html>
<head>
    <title>{{ $reportTitle }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; }
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .summary-table td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        .summary-title { font-weight: bold; color: #555; display: block; }
        .summary-value { font-size: 18px; font-weight: bold; }
        .transactions-table { width: 100%; border-collapse: collapse; }
        .transactions-table th { background-color: #f8f9fa; padding: 10px; border: 1px solid #ddd; text-align: left; }
        .transactions-table td { padding: 8px; border: 1px solid #ddd; }
        .text-success { color: green; }
        .text-danger { color: red; }
        .footer { margin-top: 30px; font-size: 10px; text-align: right; color: #777; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Hotel Management System</h1>
        <h2>{{ $reportTitle }}</h2>
        <p>Generated on: {{ now()->format('d M, Y H:i A') }}</p>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <span class="summary-title">Total Income</span>
                <span class="summary-value">Rs. {{ number_format($totalIncome) }}</span>
            </td>
            <td>
                <span class="summary-title">Total Refunds</span>
                <span class="summary-value">Rs. {{ number_format($totalRefunds) }}</span>
            </td>
            <td>
                <span class="summary-title">Net Profit</span>
                <span class="summary-value" style="color: #007bff;">Rs. {{ number_format($netProfit) }}</span>
            </td>
        </tr>
    </table>

    <h3>Transaction Details</h3>
    <table class="transactions-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Method</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td>{{ $transaction->created_at->format('d M, Y') }}</td>
                <td>{{ $transaction->description }}</td>
                <td>{{ ucfirst($transaction->payment_method) }}</td>
                <td class="{{ $transaction->type == 'credit' ? 'text-success' : 'text-danger' }}">
                    {{ $transaction->type == 'credit' ? '+' : '-' }} Rs. {{ number_format($transaction->amount) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Report processed by: {{ auth()->user()->name }}</p>
    </div>

</body>
</html>