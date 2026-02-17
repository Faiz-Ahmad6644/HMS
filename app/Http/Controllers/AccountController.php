<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // 1. Logic: Filter data based on Role
        if ($user->isSuperAdmin()) {
            // Super Admin sees EVERYTHING
            $transactions = Transaction::with(['hotel', 'processor'])->latest()->paginate(15);
            // Financial Summaries for ALL hotels
            $totalRevenue = Transaction::where('type', 'credit')->sum('amount');
            $totalRefunds = Transaction::where('type', 'debit')->sum('amount');
        } else {
            // Hotel Admin sees ONLY their hotel's money
            $transactions = Transaction::where('hotel_id', $user->hotel_id)
                ->with(['processor'])
                ->latest()
                ->paginate(15);

            // Financial Summaries for THIS hotel only
            $totalRevenue = Transaction::where('hotel_id', $user->hotel_id)
                ->where('type', 'credit')
                ->sum('amount');
                
            $totalRefunds = Transaction::where('hotel_id', $user->hotel_id)
                ->where('type', 'debit')
                ->sum('amount');
        }

        $netProfit = $totalRevenue - $totalRefunds;
        return view('accounts.index', compact('transactions', 'totalRevenue', 'totalRefunds', 'netProfit'));
    }
}