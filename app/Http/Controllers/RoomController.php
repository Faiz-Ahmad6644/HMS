<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Amenity; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomController extends Controller
{
    public function index()
    {
        if (Auth::user()->isSuperAdmin()) {
            return redirect()->route('dashboard')->with('error', 'SuperAdmins manage hotels, not individual rooms.');
        }

        $rooms = Room::with('amenities')
                     ->where('hotel_id', Auth::user()->hotel_id)
                     ->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        if (Auth::user()->isSuperAdmin()) {
            return redirect()->route('dashboard')->with('error', 'SuperAdmins cannot manage rooms.');
        }

        $amenities = Amenity::all();
        return view('rooms.create', compact('amenities'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required',
            // FIXED: Values now match your Blade file options
            'type'        => 'required|in:Single,Double,Suite', 
            'price'       => 'required|numeric',
            'floor'       => 'required|integer',
            'amenities'   => 'nullable|array', 
        ]);

        $room = Room::create([
            'hotel_id'    => auth()->user()->hotel_id,
            'room_number' => $request->room_number,
            'type'        => $request->type,
            'price'       => $request->price,
            'floor'       => $request->floor,
            'status'      => 'available', // Use 'available' to match your updateStatus logic
        ]);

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
        if (auth()->user()->hotel_id !== $room->hotel_id) {
            abort(403);
        }

        $room->amenities()->detach();
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
    }

    public function edit(Room $room)
    {
        if (auth()->user()->hotel_id !== $room->hotel_id) {
            abort(403);
        }

        $amenities = Amenity::all();
        $selectedAmenities = $room->amenities->pluck('id')->toArray();
        

        return view('rooms.edit', compact('room', 'amenities', 'selectedAmenities'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'room_number' => 'required',
            // FIXED: Values now match your Blade file options
            'type'        => 'required|in:Single,Double,Suite',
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
      

        $room->amenities()->sync($request->amenities);

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully!');
    }

}