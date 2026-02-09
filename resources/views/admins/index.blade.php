@extends('layouts.admin')

@section('title', 'Hotel Managers')

@section('content_header')
    <h1>Hotel Administrators</h1>
@stop

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="icon fas fa-check"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card card-info card-outline shadow">
        <div class="card-header">
            <h3 class="card-title">List of all Hotel Managers</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Assigned Hotel</th>
                            <th>Status</th>
                            <th>Joined Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($admins as $admin)
                        <tr>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>
                                @if($admin->hotel)
                                    <span class="badge badge-info"><i class="fas fa-hotel"></i> {{ $admin->hotel->name }}</span>
                                @else
                                    <span class="text-muted italic">No Hotel Assigned</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $admin->is_active ? 'success' : 'danger' }}">
                                    {{ $admin->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $admin->created_at->format('d M Y') }}</td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <form action="{{ route('admins.toggle', $admin->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-{{ $admin->is_active ? 'warning' : 'success' }}" 
                                                title="{{ $admin->is_active ? 'Deactivate Account' : 'Activate Account' }}">
                                            <i class="fas fa-{{ $admin->is_active ? 'user-slash' : 'user-check' }}"></i>
                                        </button>
                                    </form>

                                    <button type="button" class="btn btn-sm btn-danger ml-1" 
                                            data-toggle="modal" data-target="#resetModal{{ $admin->id }}" 
                                            title="Manual Password Reset">
                                        <i class="fas fa-key"></i>
                                    </button>
                                </div>

                                <div class="modal fade" id="resetModal{{ $admin->id }}" tabindex="-1" role="dialog" aria-labelledby="resetModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="resetModalLabel">Reset Password for {{ $admin->name }}</h5>
                                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="{{ route('admins.reset-password', $admin->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body text-left">
                                                    <div class="form-group">
                                                        <label>New Password</label>
                                                        <input type="password" name="new_password" class="form-control" placeholder="Enter new password" required minlength="8">
                                                        <small class="text-muted">Minimum 8 characters required.</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">Update Password</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No managers found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $admins->links() }}
        </div>
    </div>
</div>
@endsection