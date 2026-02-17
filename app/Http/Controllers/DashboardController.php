<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Transaction; 
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
public function index()
{
    $user = auth()->user();
    $hotelId = $user->hotel_id;

    // 1. Room Status (Wagon Wheel)
    $available = \App\Models\Room::where('hotel_id', $hotelId)->where('status', 'available')->count();
    $booked = \App\Models\Room::where('hotel_id', $hotelId)->where('status', 'booked')->count();
    $maintenance = \App\Models\Room::where('hotel_id', $hotelId)->where('status', 'maintenance')->count();

    // 2. Performance Data (The Correct Path)
    // We look for bookings that belong to rooms belonging to this hotel
    $performanceData = \App\Models\Booking::whereHas('room', function($query) use ($hotelId) {
            $query->where('hotel_id', $hotelId);
        })
        ->where('created_at', '>=', now()->subDays(6))
        ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
        ->groupBy('date')
        ->orderBy('date', 'ASC')
        ->get();

        

    return view('dashboard', compact('available', 'booked', 'maintenance', 'performanceData'));
}
}