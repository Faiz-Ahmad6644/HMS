@extends('layouts.admin')

@section('title', 'System Users')

@section('content_header')
    <h1>System User Directory</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-dark shadow">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-users-cog mr-2"></i> All Registered Accounts</h3>
            
            <div class="card-tools">
                <a href="{{ route('users.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus-circle"></i> Add New User
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>User Name</th>
                            <th>Email Address</th>
                            <th>Role</th>
                            <th>Linked Property</th>
                            <th>Account Status</th>
                            <th>Joined Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @php
                                    // 1. Check Spatie Package first
                                    $roleName = $user->getRoleNames()->first();
                                    
                                    // 2. If Spatie is empty, check the database 'role' column
                                    if (!$roleName) {
                                        $roleName = $user->role;
                                    }
                                    
                                    // 3. Fallback
                                    if (!$roleName) {
                                        $roleName = 'hotel-admin';
                                    }
                                @endphp
                                
                                <span class="badge {{ ($roleName == 'super-admin') ? 'badge-danger' : 'badge-primary' }}">
                                    {{ strtoupper(str_replace(['-', '_'], ' ', $roleName)) }}
                                </span>
                            </td>
                            <td>
                                @if($user->hotel)
                                    <span class="text-info"><i class="fas fa-building fa-sm"></i> {{ $user->hotel->name }}</span>
                                @else
                                    <span class="text-muted small">N/A (System Level)</span>
                                @endif
                            </td>
                            <td>
                                @if($user->is_active)
                                    <span class="text-success"><i class="fas fa-check-circle"></i> Active</span>
                                @else
                                    <span class="text-danger"><i class="fas fa-times-circle"></i> Inactive</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="text-center">
                                <div class="btn-group">
                                    {{-- Edit Button --}}
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning" title="Edit User">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    {{-- Impersonate Button (Only if Super Admin and not self) --}}
                                    @if(auth()->user()->isSuperAdmin() && $user->id !== auth()->id())
                                        <a href="{{ route('admin.impersonate', $user->id) }}" class="btn btn-sm btn-info ml-1" title="Login As User">
                                            <i class="fas fa-user-secret"></i>
                                        </a>
                                    @endif
                                    
                                    {{-- Delete Button (Prevent self-deletion) --}}
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger ml-1" title="Delete User">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <p class="text-muted">No other users found in the system.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer clearfix">
            <div class="float-right">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection