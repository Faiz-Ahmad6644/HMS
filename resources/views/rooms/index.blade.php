@extends('layouts.admin')

@section('title', 'Room Inventory')

@section('content_header')
    <h1>Room Inventory</h1>
@stop

@section('content')
<div class="card shadow">
    <div class="card-header">
        <h3 class="card-title">List of Rooms</h3>
        <div class="card-tools">
            <a href="{{ route('rooms.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add New Room
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Room #</th>
                    <th>Type</th>
                    <th>Floor</th>
                    <th>Price</th>
                    <th class="text-center">Current Status</th>
                    <th>Amenities</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td><strong>{{ $room->room_number }}</strong></td>
                    <td>{{ $room->type }}</td>
                    <td>Floor {{ $room->floor }}</td>
                    <td>Rs. {{ number_format($room->price, 0) }}</td>
                    <td class="text-center">
                        @if($room->status == 'available')
                            <span class="badge badge-success px-3 py-2">Available</span>
                        @elseif($room->status == 'booked')
                            <span class="badge badge-danger px-3 py-2">Booked</span>
                        @else
                            <span class="badge badge-warning px-3 py-2 text-dark">Maintenance</span>
                        @endif
                    </td>
                    
                    <td>
                        @foreach($room->amenities as $amenity)
                            <span class="badge badge-info shadow-sm mb-1" style="font-size: 0.75rem;">
                                {{ $amenity->name }}
                            </span>
                        @endforeach
                    </td>

                    <td class="text-center">
                        <div class="btn-group shadow-sm">
                            {{-- 1. Status Overrides --}}
                            @if($room->status !== 'available')
                                {{-- Quick Fix: Back to Available --}}
                                <form action="{{ route('rooms.updateStatus', $room->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="available">
                                    <button type="submit" class="btn btn-outline-success btn-sm" title="Mark as Available">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @else
                                {{-- Put into Maintenance --}}
                                <form action="{{ route('rooms.updateStatus', $room->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="maintenance">
                                    <button type="submit" class="btn btn-outline-warning btn-sm text-dark" title="Set to Maintenance">
                                        <i class="fas fa-tools"></i>
                                    </button>
                                </form>
                            @endif

                            {{-- 2. Edit Room --}}
                            <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-outline-info btn-sm" title="Edit Room">
                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- 3. Delete Room --}}
                            <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Delete this room permanently?');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Remove Room">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-door-open fa-3x mb-3"></i>
                            <h5>Inventory Empty</h5>
                            <p>No rooms found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop

@section('css')
<style>
    .badge-info { background-color: #17a2b8; }
    table td { vertical-align: middle !important; }
    .btn-group .btn { margin-right: 0; }
    .btn-outline-success:hover { color: #fff; }
</style>
@stop
