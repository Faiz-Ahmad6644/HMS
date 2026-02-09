@extends('layouts.admin')

@section('title', 'Manage Hotels')

@section('content_header')
    <h1>All Registered Hotels</h1>
@stop

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted">Manage all hotel properties and their administrators.</p>
        <a href="{{ route('hotels.create') }}" class="btn btn-success">
            <i class="fas fa-plus-circle"></i> Add New Hotel
        </a>
    </div>

    <div class="card card-primary card-outline shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>ID</th>
                            <th>Hotel Name</th>
                            <th>City</th>
                            <th>Admin/Manager</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hotels as $hotel)
                        <tr>
                            <td>{{ $hotel->id }}</td>
                            <td><strong>{{ $hotel->name }}</strong></td>
                            <td>{{ $hotel->city }}</td>
                            <td>
                                @if($hotel->admin)
                                    <span class="text-primary"><i class="fas fa-user-tie"></i> {{ $hotel->admin->name }}</span>
                                @else
                                    <span class="badge badge-warning">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                @if($hotel->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $hotel->created_at->format('M d, Y') }}</td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('hotels.edit', $hotel->id) }}" class="btn btn-sm btn-info" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('hotels.destroy', $hotel->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this hotel? All associated data may be affected.');" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No hotels found in the system.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer clearfix">
            {{ $hotels->links() }}
        </div>
    </div>
</div>
@endsection