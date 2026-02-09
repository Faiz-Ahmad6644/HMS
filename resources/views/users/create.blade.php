@extends('layouts.admin')

@section('title', 'Add New User')

{{-- Select2 CSS --}}
@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css">
    <style>
        .select2-container--bootstrap4 .select2-selection--single {
            height: calc(2.25rem + 2px) !important;
        }
    </style>
@stop

@section('content_header')
    <h1>Add New System User</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary shadow">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-plus mr-2"></i> User Account Details</h3>
                </div>
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Initial Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimum 8 characters" required>
                        </div>
                        
                        <hr>

                        <div class="form-group">
                            <label for="hotel_id">Assign to Hotel</label>
                            <select name="hotel_id" id="hotel_select" class="form-control" required>
                                <option value="">-- Start typing hotel name... --</option>
                                @foreach($hotels as $hotel)
                                    <option value="{{ $hotel->id }}">{{ $hotel->name }} ({{ $hotel->city }})</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Users will only be able to see data for their assigned hotel.</small>
                        </div>

                        <div class="form-group">
                            <label for="role">Designation / Role</label>
                            <select name="role" class="form-control" required>
                                <option value="hotel-admin">Hotel Admin (Full Management Access)</option>
                                <option value="manager">Manager (Daily Operations Access)</option>
                            </select>
                            <small class="text-info">The role determines what parts of the hotel system the user can access.</small>
                        </div>
                    </div>
                    
                    <div class="card-footer text-right">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">Back to List</a>
                        <button type="submit" class="btn btn-primary ml-2">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- Select2 JS and Initialization --}}
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#hotel_select').select2({
                theme: 'bootstrap4',
                placeholder: "-- Start typing hotel name... --",
                allowClear: true
            });
        });
    </script>
@stop