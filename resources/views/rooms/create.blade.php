@extends('layouts.admin')

@section('title', 'Add New Room')

@section('content_header')
    <h1>Add New Room</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Room Details</h3>
            </div>
            
            <form action="{{ route('rooms.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    
                    {{-- Room Number --}}
                    <div class="form-group">
                        <label>Room Number</label>
                        <input type="text" name="room_number" class="form-control" placeholder="e.g. 101" required>
                    </div>

                    {{-- Room Type --}}
                 <div class="form-group">
    <label>Room Category</label>
    <select name="type" class="form-control" required>
        <option value="" disabled selected>Select Category</option>
        <option value="Standard Room">Standard Room</option>
        <option value="Deluxe Double">Deluxe Double</option>
        <option value="Full Service Suite">Full Service Suite</option>
    </select>
</div>

                    {{-- Floor --}}
                    <div class="form-group">
                        <label>Floor</label>
                        <input type="number" name="floor" class="form-control" placeholder="e.g. 1" required>
                    </div>

                    {{-- Amenities Section (Fetching from DB) --}}
                    <div class="form-group">
                        <label>Room Amenities</label>
                        <div class="row border rounded p-3 bg-light">
                            @foreach($amenities as $amenity)
                                <div class="col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input" type="checkbox" 
                                               name="amenities[]" 
                                               id="amenity_{{ $amenity->id }}" 
                                               value="{{ $amenity->id }}">
                                        <label class="custom-control-label" for="amenity_{{ $amenity->id }}" style="cursor: pointer; font-weight: normal;">
                                            {{ $amenity->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <small class="text-muted">Check all that apply to this room.</small>
                    </div>

                    {{-- Price --}}
                    <div class="form-group">
                        <label>Price per Night (Rs.)</label>
                        <input type="number" name="price" class="form-control" step="0.01" placeholder="e.g. 5000" required>
                    </div>

                </div>

                <div class="card-footer text-right">
                    <a href="{{ route('rooms.index') }}" class="btn btn-default float-left">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Room Information</button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    /* Adding a little hover effect to make the amenities easier to select */
    .custom-control-label:hover {
        color: #007bff;
    }
    .bg-light {
        background-color: #f8f9fa !important;
    }
</style>
@stop

@section('js')
<script>
    $(document).ready(function() {
        console.log("Room Creation Form Loaded");
    });
</script>
@stop