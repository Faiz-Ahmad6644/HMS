@extends('layouts.admin')

@section('content')
<div class="card card-info">
    <div class="card-header">
        <h3 class="card-title">Edit Room #{{ $room->room_number }}</h3>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <form action="{{ route('rooms.update', $room->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label>Room Number</label>
                <input type="text" name="room_number" class="form-control" value="{{ $room->room_number }}" required>
            </div>

            <div class="form-group">
                <label>Room Category</label>
                <select name="type" class="form-control" required>
                    <option value="Standard Room" {{ $room->type == 'Standard Room' ? 'selected' : '' }}>Standard Room</option>
                    <option value="Deluxe Double" {{ $room->type == 'Deluxe Double' ? 'selected' : '' }}>Deluxe Double</option>
                    <option value="Full Service Suite" {{ $room->type == 'Full Service Suite' ? 'selected' : '' }}>Full Service Suite</option>
                </select>
            </div>

            <div class="form-group">
            <label>Floor</label>
            <input type="number" name="floor" class="form-control" value="{{ $room->floor }}" required>
            @error('floor')
            <span class="text-danger">{{ $message }}</span>
            @enderror
            </div>

            <div class="form-group">
                <label>Room Amenities</label>
                <div class="row border rounded p-3 bg-light">
                    @foreach($amenities as $amenity)
                        <div class="col-md-4 mb-2">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" type="checkbox" 
                                       name="amenities[]" 
                                       id="amenity_{{ $amenity->id }}" 
                                       value="{{ $amenity->id }}"
                                       {{ in_array($amenity->id, $selectedAmenities) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="amenity_{{ $amenity->id }}">
                                    {{ $amenity->name }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label>Price per Night</label>
                <input type="number" name="price" class="form-control" value="{{ $room->price }}" step="0.01" required>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-info">Update Room</button>
            <a href="{{ route('rooms.index') }}" class="btn btn-default">Cancel</a>
        </div>
    </form>
</div>
@stop