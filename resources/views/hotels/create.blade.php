@extends('layouts.admin') @section('title', 'Add New Hotel')

@section('content_header')
    <h1>Add New Hotel</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card card-success shadow">
                <div class="card-header">
                    <h3 class="card-title">Register a New Hotel Property</h3>
                </div>
                
                <form action="{{ route('hotels.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <h5><i class="fas fa-building text-success"></i> Basic Information</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>Hotel Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>City</label>
                                <input type="text" name="city" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>State</label>
                                <input type="text" name="state" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Country</label>
                                <input type="text" name="country" class="form-control" value="Pakistan">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Address</label>
                            <textarea name="address" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Website</label>
                                <input type="url" name="website" class="form-control" placeholder="https://...">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Logo (Image)</label>
                                <input type="file" name="logo" class="form-control-file">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>

                        <br>
                        <h5><i class="fas fa-user-shield text-success"></i> Manager Login Account</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Manager Name</label>
                                <input type="text" name="admin_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Manager Email</label>
                                <input type="email" name="admin_email" class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-right">
                        <a href="{{ route('hotels.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-success">Save Hotel & Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop