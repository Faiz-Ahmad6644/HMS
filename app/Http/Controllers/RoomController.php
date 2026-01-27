<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Amenity; // Added this
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomController extends Controller
{
    /**
     * Display a listing of the rooms for the specific hotel.
     */
    public function index()
    {
        if (Auth::user()->isSuperAdmin()) {
            return redirect()->route('dashboard')->with('error', 'SuperAdmins manage hotels, not individual rooms.');
        }

        // Eager load amenities to display them in the table efficiently
        $rooms = Room::with('amenities')
                     ->where('hotel_id', Auth::user()->hotel_id)
                     ->get();

        return view('rooms.index', compact('rooms'));
    }

    /**
     * Show the form for creating a new room.
     */
    public function create()
    {
        if (Auth::user()->isSuperAdmin()) {
            return redirect()->route('dashboard')->with('error', 'SuperAdmins cannot manage rooms.');
        }

        // Get all available amenities from the new table for the dropdown
        $amenities = Amenity::all();

        return view('rooms.create', compact('amenities'));
    }

    /**
     * Store a newly created room in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
    'room_number' => 'required',
    'type'        => 'required|in:Standard Room,Deluxe Double,Full Service Suite', 
    'price'       => 'required|numeric',
    'floor'       => 'required|integer',
    'amenities'   => 'nullable|array', 
]);

        // 1. Create the room without the amenities column
        $room = Room::create([
            'hotel_id'    => auth()->user()->hotel_id,
            'room_number' => $request->room_number,
            'type'        => $request->type,
            'price'       => $request->price,
            'floor'       => $request->floor,
            'status'      => 'available',
        ]);

        // 2. Link the amenities to the room in the pivot table (amenity_room)
        if ($request->has('amenities')) {
            $room->amenities()->attach($request->amenities);
        }

        return redirect()->route('rooms.index')->with('success', 'Room added successfully!');
    }

    public function updateStatus(Request $request, Room $room)
    {
        if (auth()->user()->hotel_id !== $room->hotel_id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:available,booked,maintenance'
        ]);

        $room->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Room status updated!');
    }

    public function destroy(Room $room)
{
    // Security check: Ensure the admin owns this hotel's room
    if (auth()->user()->hotel_id !== $room->hotel_id) {
        abort(403);
    }

    // This removes the links in the pivot table and deletes the room
    $room->amenities()->detach();
    $room->delete();

    return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
}

public function edit(Room $room)
{
    // Security: Ensure the admin owns this hotel's room
    if (auth()->user()->hotel_id !== $room->hotel_id) {
        abort(403);
    }

    $amenities = Amenity::all();
    
    // This tells the view which amenities are already checked
    $selectedAmenities = $room->amenities->pluck('id')->toArray();

    return view('rooms.edit', compact('room', 'amenities', 'selectedAmenities'));
}

public function update(Request $request, Room $room)
{
    $request->validate([
        'room_number' => 'required',
        'type'        => 'required|in:Standard Room,Deluxe Double,Full Service Suite',
        'price'       => 'required|numeric',
        'floor'       => 'required|integer',
        'amenities'   => 'nullable|array',
    ]);

    $room->update([
        'room_number' => $request->room_number,
        'type'        => $request->type,
        'price'       => $request->price,
        'floor'       => $request->floor,
    ]);

    // This "sync" method is magic—it adds new amenities and removes 
    // ones that were unchecked automatically!
    $room->amenities()->sync($request->amenities);

    return redirect()->route('rooms.index')->with('success', 'Room updated successfully!');
}
}