@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-info shadow">
                <div class="card-header">
                    <h3 class="card-title">Edit Hotel: {{ $hotel->name }}</h3>
                </div>
                <form action="{{ route('hotels.update', $hotel->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Hotel Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $hotel->name }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>City</label>
                                <input type="text" name="city" class="form-control" value="{{ $hotel->city }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Address</label>
                            <textarea name="address" class="form-control" rows="2">{{ $hotel->address }}</textarea>
                        </div>
                        <div class="custom-control custom-switch mt-3">
                            <input type="checkbox" name="is_active" class="custom-control-input" id="activeSwitch" {{ $hotel->is_active ? 'checked' : '' }}>
                            <label class="custom-control-label" for="activeSwitch">Hotel is Active</label>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <a href="{{ route('hotels.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-info">Update Hotel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection