@extends('layouts.admin')

@section('title', 'Add New Customer')

@section('content_header')
    <h1>Register New Guest</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary">
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter guest name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone" class="form-control" placeholder="03xx-xxxxxxx" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email (Optional)</label>
                                <input type="email" name="email" class="form-control" placeholder="guest@example.com">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>CNIC / Passport Number</label>
                        <input type="text" name="id_card_number" class="form-control" placeholder="42xxx-xxxxxxx-x">
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save Customer</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop