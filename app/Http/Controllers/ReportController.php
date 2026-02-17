<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;

class ReportController extends Controller
{
public function index(Request $request)
{
    $hotelId = auth()->user()->hotel_id;
    $filter = $request->get('filter', 'weekly');
    
    // Check if user picked custom dates
    $customStart = $request->get('start_date');
    $customEnd = $request->get('end_date');

    if ($customStart && $customEnd) {
        $startDate = Carbon::parse($customStart)->startOfDay();
        $endDate = Carbon::parse($customEnd)->endOfDay();
        $reportTitle = "Report: " . $startDate->format('d M') . " to " . $endDate->format('d M, Y');
        $filter = 'custom';
    } elseif ($filter == 'monthly') {
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
        $reportTitle = "Monthly Report (" . Carbon::now()->format('F Y') . ")";
    } else {
        $startDate = Carbon::now()->subDays(7);
        $endDate = Carbon::now();
        $reportTitle = "Weekly Report (Last 7 Days)";
    }

    $transactions = Transaction::where('hotel_id', $hotelId)
        ->whereBetween('created_at', [$startDate, $endDate])
        ->latest()
        ->get();

    $totalIncome = $transactions->where('type', 'credit')->sum('amount');
    $totalRefunds = $transactions->where('type', 'debit')->sum('amount');
    $netProfit = $totalIncome - $totalRefunds;

    return view('reports.index', compact('transactions', 'totalIncome', 'totalRefunds', 'netProfit', 'reportTitle', 'filter'));
}

public function downloadPDF(Request $request)
{
    $hotelId = auth()->user()->hotel_id;
    
    // 1. Re-calculate the dates based on the current filters
    $filter = $request->get('filter', 'weekly');
    $customStart = $request->get('start_date');
    $customEnd = $request->get('end_date');

    if ($customStart && $customEnd) {
        $startDate = \Carbon\Carbon::parse($customStart)->startOfDay();
        $endDate = \Carbon\Carbon::parse($customEnd)->endOfDay();
        $reportTitle = "Custom Report: " . $startDate->format('d M') . " to " . $endDate->format('d M, Y');
    } elseif ($filter == 'monthly') {
        $startDate = \Carbon\Carbon::now()->startOfMonth();
        $endDate = \Carbon\Carbon::now()->endOfMonth();
        $reportTitle = "Monthly Report - " . \Carbon\Carbon::now()->format('F Y');
    } else {
        $startDate = \Carbon\Carbon::now()->subDays(7);
        $endDate = \Carbon\Carbon::now();
        $reportTitle = "Weekly Report - Last 7 Days";
    }

    // 2. Fetch the data
    $transactions = Transaction::where('hotel_id', $hotelId)
        ->whereBetween('created_at', [$startDate, $endDate])
        ->get();

    $totalIncome = $transactions->where('type', 'credit')->sum('amount');
    $totalRefunds = $transactions->where('type', 'debit')->sum('amount');
    $netProfit = $totalIncome - $totalRefunds;

    // 3. Load the PDF view
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', compact(
        'transactions', 'totalIncome', 'totalRefunds', 'netProfit', 'reportTitle'
    ));

    return $pdf->download('Report-' . now()->format('Y-m-d') . '.pdf');
}

// Show everything (Debts and Credits)
public function ledger()
{
    $transactions = Transaction::where('hotel_id', auth()->user()->hotel_id)
        ->with(['customer', 'booking']) // Load relationships for names
        ->latest()
        ->paginate(20);

    return view('accounts.ledger', compact('transactions'));
}

// Show only actual cash/card/online payments
public function payments()
{
    $payments = Transaction::where('hotel_id', auth()->user()->hotel_id)
        ->where('payment_method', '!=', 'pending') // Ignore the 'pending' ledger entries
        ->with(['customer', 'booking'])
        ->latest()
        ->paginate(20);

    return view('accounts.payments', compact('payments'));
}


}
