<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use App\Models\Customer; 
use App\Models\Amenity;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; 
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmed;
use Illuminate\Http\Request;
use App\Models\Transaction;


class BookingController extends Controller
{
    /**
     * Display a listing of bookings for the logged-in user's hotel.
     */
    public function index()
    {
        $hotelId = auth()->user()->hotel_id;

        $bookings = Booking::whereHas('room', function($query) use ($hotelId) {
                        $query->where('hotel_id', $hotelId);
                    })
                    ->with(['room', 'customer']) 
                    ->latest()
                    ->get();

        return view('bookings.index', compact('bookings'));
    }
  
    /**
     * Show the form for creating a new booking with available rooms and customers.
     */
    public function create()
    {
        $hotelId = auth()->user()->hotel_id;
        
        
        $rooms = Room::where('hotel_id', $hotelId)
                     ->where('status', 'available')
                     ->get();

        // FETCH CUSTOMERS:
        $customers = Customer::where('hotel_id', $hotelId)->get();

        // Pass BOTH to the view
        return view('bookings.create', compact('rooms', 'customers'));
    }

    /**
     * Step 1: Pass data to the confirmation page.
     */
public function store(Request $request)
{
    
    $request->validate([
        'room_id' => 'required|exists:rooms,id',
        'guest_type' => 'required|in:existing,new',
        'customer_id' => 'required_if:guest_type,existing|nullable|exists:customers,id',
        'customer_name' => 'required_if:guest_type,new|nullable|string|max:255',
        'customer_email' => 'required_if:guest_type,new|nullable|email',
        'customer_phone' => 'required_if:guest_type,new|nullable|string|max:20',
        'check_in' => 'required|date',
        'check_out' => 'required|date|after:check_in',
    ]);

    $room = Room::findOrFail($request->room_id);
    $checkIn = \Carbon\Carbon::parse($request->check_in);
    $checkOut = \Carbon\Carbon::parse($request->check_out);
    
    if ($request->guest_type === 'existing') {
        $existing = Customer::where('id', $request->customer_id)
                            ->where('hotel_id', auth()->user()->hotel_id)
                            ->firstOrFail();
        $customer = (object) [
            'id'    => $existing->id,
            'name'  => $existing->name,
            'email' => $existing->email,
            'phone' => $existing->phone,
            'is_new' => false
        ];
    } else {
        $customer = (object) [
            'id'    => null,
            'name'  => $request->customer_name,
            'email' => $request->customer_email,
            'phone' => $request->customer_phone,
            'is_new' => true
        ];
    }

    $nights = $checkIn->diffInDays($checkOut);
    $totalPrice = $nights * $room->price;

    return view('bookings.confirm', compact('room', 'customer', 'checkIn', 'checkOut', 'nights', 'totalPrice'));
}

public function confirmStore(Request $request)
{
    $hotelId = auth()->user()->hotel_id;

    // 1. Find or create the customer
    $customer = Customer::firstOrCreate(
        ['email' => $request->customer_email, 'hotel_id' => $hotelId],
        ['name' => $request->customer_name, 'phone' => $request->customer_phone]
    );

    // 2. Save the Booking
    $booking = Booking::create([
        'room_id'        => $request->room_id,
        'customer_id'    => $customer->id,
        'customer_name'  => $customer->name,
        'customer_phone' => $customer->phone,
        'check_in'       => $request->check_in,
        'check_out'      => $request->check_out,
        'total_price'    => $request->total_price,
        'status'         => 'Confirmed',
    ]);

    // --- STEP 2: AUTO-CREATE LEDGER STARTS HERE ---
    Transaction::create([
        'hotel_id'      => $hotelId,
        'booking_id'    => $booking->id,
        'customer_id'   => $customer->id,
        'amount'        => $request->total_price,
        'type'          => 'credit', 
        'payment_method'=> 'pending', 
        'description'   => 'Automated ledger entry for Booking #' . $booking->id,
        'processed_by'  => auth()->id(),
    ]);
    // --- STEP 2: AUTO-CREATE LEDGER ENDS HERE ---

    // 3. Update Room Status
    Room::find($request->room_id)->update(['status' => 'booked']);

    


    //Email Logic
    try {
        // We use the email from the $customer object we just found/created
        Mail::to($customer->email)->send(new \App\Mail\BookingConfirmed($booking));
    } catch (\Exception $e) {
        // If the email fails (wrong email or no internet), we log it 
        // but don't stop the admin from finishing the booking.
        \Log::error("Email failed: " . $e->getMessage());
    }
    // --- EMAIL LOGIC ENDS HERE ---

    return redirect()->route('bookings.index')->with('success', 'Booking confirmed and email sent!');
}
    /**
     * Cancel/Delete a booking and return room to 'available'.
     */
    public function destroy(Booking $booking)
    {
        $room = $booking->room;

        if ($room && $room->status !== 'available') {
            $room->update(['status' => 'available']);
        }
       
        $message = ($booking->status === 'Checked-out') 
            ? 'Past booking record deleted successfully.' 
            : 'Booking cancelled and room status updated.';

        $booking->delete();

        return redirect()->route('bookings.index')->with('success', $message);
    }


    /**
     * Process manual guest check-out.
     */
    public function checkout($id)
    {
        $booking = Booking::findOrFail($id);

        $room = Room::find($booking->room_id);
        if ($room) {
            $room->update(['status' => 'available']);
        }

        $booking->update(['status' => 'Checked-out']);

        return redirect()->back()->with('success', 'Guest checked out successfully.');
    }

    /**
     * Generate PDF Invoice.
     */
    public function generateInvoice(Booking $booking) 
    {
        $pdf = Pdf::loadView('bookings.invoice', compact('booking'));
        return $pdf->stream('Invoice-' . $booking->id . '.pdf');
    }

    /**
 * Display the specified booking.
 */
public function show(Booking $booking)
{
    // Load the relationships so we can see room and customer info
    $booking->load(['room', 'customer']);
    
    return view('bookings.show', compact('booking'));
}

public function recordPayment(Request $request, $id)
{
    // 1. Find the booking
    $booking = Booking::findOrFail($id);

    // 2. Save the cash payment into the transactions table
    Transaction::create([
        'hotel_id'      => auth()->user()->hotel_id,
        'booking_id'    => $booking->id,
        'customer_id'   => $booking->customer_id,
        'amount'        => $request->amount,
        'type'          => 'credit', 
        'payment_method'=> $request->payment_method, // cash, card, or online
        'description'   => 'Payment received for Booking #' . $booking->id,
        'processed_by'  => auth()->id(),
    ]);

    return redirect()->back()->with('success', 'Payment recorded successfully!');
}


}