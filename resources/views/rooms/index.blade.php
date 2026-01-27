@extends('layouts.admin')

@section('title', 'All Rooms')

@section('content_header')
    <h1>Room Inventory</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">List of Rooms</h3>
        <div class="card-tools">
            <a href="{{ route('rooms.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add New Room
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Room #</th>
                    <th>Type</th>
                    <th>Floor</th>
                    <th>Price</th>
                    <th>Current Status</th>
                    <th>Amenities</th>
                    <th style="width: 250px">Management</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td><strong>{{ $room->room_number }}</strong></td>
                    <td>{{ $room->type }}</td>
                    <td>{{ $room->floor }}</td>
                    <td>Rs. {{ number_format($room->price, 2) }}</td>
                    <td>
                        @if($room->status == 'available')
                            <span class="badge badge-success">Available</span>
                        @elseif($room->status == 'booked')
                            <span class="badge badge-primary">Booked</span>
                        @else
                            <span class="badge badge-danger">Maintenance</span>
                        @endif
                    </td>
                    
                    <td>
                        @if($room->amenities->count() > 0)
                            @foreach($room->amenities as $amenity)
                                <span class="badge badge-info shadow-sm" style="font-size: 0.8rem;">
                                    {{ $amenity->name }}
                                </span>
                            @endforeach
                        @else
                            <small class="text-muted">N/A</small>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex align-items-center">
                            {{-- Status Update Form --}}
                            <form action="{{ route('rooms.updateStatus', $room->id) }}" method="POST" class="mr-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="form-control form-control-sm">
                                    <option value="available" {{ $room->status == 'available' ? 'selected' : '' }}>Set Available</option>
                                    <option value="maintenance" {{ $room->status == 'maintenance' ? 'selected' : '' }}>Set Maintenance</option>
                                    <option value="booked" {{ $room->status == 'booked' ? 'selected' : '' }}>Set Booked</option>
                                </select>
                            </form>

                            <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-info btn-sm mr-2" title="Edit Room">
                            <i class="fas fa-edit"></i>
                            </a>

                            {{-- Delete Form --}}
                            <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this room?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Delete Room">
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
                            <h5>No rooms added yet</h5>
                            <p>Click "Add New Room" to start building your inventory.</p>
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
    .badge-info {
        background-color: #17a2b8;
        margin-right: 2px;
        margin-bottom: 2px;
        display: inline-block;
    }
    table td {
        vertical-align: middle !important;
    }
</style>
@stop