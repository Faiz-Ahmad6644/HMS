@extends('layouts.admin') 

@section('content')
<div class="container">
    <div class="pt-4">
        <h2>Create New Booking</h2>
        <hr>
    </div>

    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf
        
        <div class="form-group mb-3">
            <label>Select Room</label>
            <select name="room_id" class="form-control" required>
                <option value="" disabled selected>-- Choose Room --</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}">Room {{ $room->room_number }} ({{ $room->type }})</option>
                @endforeach
            </select>
        </div>
      
            <div class="card card-outline card-info">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Guest Details</h3>
                <div class="ml-auto">
                    <select id="mode_selector" name="guest_type" class="form-control form-control-sm">
                        <option value="existing">Search Existing Guest</option>
                        <option value="new">Add Completely New Guest</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                {{-- Dropdown Section --}}
                <div id="section_existing">
                    <label>Existing Customer</label>
                    <select name="customer_id" id="customer_select" class="form-control select2">
                        <option value="">-- Start typing name --</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->phone }})</option>
                        @endforeach
                    </select>
                </div>

                {{-- New Form Section --}}
                <div id="section_new" style="display:none; padding:15px; background:#f8f9fa; border:1px solid #ddd;">
                    <div class="row">
                        <div class="col-md-4"><label>Name</label><input type="text" name="customer_name" class="form-control"></div>
                        <div class="col-md-4"><label>Email</label><input type="email" name="customer_email" class="form-control"></div>
                        <div class="col-md-4"><label>Phone</label><input type="text" name="customer_phone" class="form-control"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Dates --}}
        <div class="row mt-3">
            <div class="col-md-6"><label>Check-in</label><input type="date" name="check_in" class="form-control" required></div>
            <div class="col-md-6"><label>Check-out</label><input type="date" name="check_out" class="form-control" required></div>
        </div>
        

        <button type="submit" class="btn btn-primary mt-4 w-100">Proceed to Confirmation</button>
    </form>
</div>
@endsection

@push('scripts') {{-- Corrected to match your layout stack --}}
<script>
$(document).ready(function() {
    // 1. Initialize Select2
    $('#customer_select').select2({ theme: 'bootstrap4', width: '100%' });

    // 2. The Toggle Logic
    $('#mode_selector').on('change', function() {
        if ($(this).val() === 'new') {
            $('#section_new').show();
            $('#section_existing').hide();
            // Enable/Disable inputs so Laravel validation doesn't get confused
            $('#section_new input').prop('disabled', false);
            $('#customer_select').prop('disabled', true);
        } else {
            $('#section_new').hide();
            $('#section_existing').show();
            $('#section_new input').prop('disabled', true);
            $('#customer_select').prop('disabled', false);
        }
    });
});
</script>
@endpush