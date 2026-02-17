@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Dashboard</li>
@stop



@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-check"></i> Success!</h5>
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle"></i> Your Information</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <strong><i class="fas fa-user mr-1"></i> Name</strong>
                            <p class="text-muted">{{ auth()->user()->name }}</p>
                        </div>
                        <div class="col-md-3">
                            <strong><i class="fas fa-envelope mr-1"></i> Email</strong>
                            <p class="text-muted">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="col-md-3">
                            <strong><i class="fas fa-user-shield mr-1"></i> Role</strong>
                            <p class="text-muted">
                                @if(auth()->user()->isSuperAdmin())
                                    <span class="badge badge-danger">Super Admin</span>
                                @elseif(auth()->user()->isHotelAdmin())
                                    <span class="badge badge-primary">Hotel Admin</span>
                                @else
                                    <span class="badge badge-secondary">User</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-3">
                            <strong><i class="fas fa-hotel mr-1"></i> Hotel</strong>
                            <p class="text-muted">
                                @if(auth()->user()->hotel)
                                    {{ auth()->user()->hotel->name }}
                                @else
                                    <span class="badge badge-warning">Not Assigned</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->isSuperAdmin())
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ \App\Models\Hotel::count() }}</h3>
                    <p>Total Hotels</p>
                </div>
                <div class="icon"><i class="fas fa-hotel"></i></div>
                <a href="{{route('hotels.index')}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ \App\Models\Hotel::active()->count() }}</h3>
                    <p>Active Hotels</p>
                </div>
                <div class="icon"><i class="fas fa-check-circle"></i></div>
                <a href="{{route('hotels.index', ['status' => 'active'])}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ \App\Models\User::hotelAdmins()->count() }}</h3>
                    <p>Hotel Admins</p>
                </div>
                <div class="icon"><i class="fas fa-user-shield"></i></div>
                <a href="{{route('admins.index')}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ \App\Models\User::count() }}</h3>
                    <p>Total Users</p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
                <a href="{{route('users.index')}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Hotels</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Hotel Name</th>
                                <th>City</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(\App\Models\Hotel::latest()->take(5)->get() as $hotel)
                            <tr>
                                <td>{{ $hotel->id }}</td>
                                <td>{{ $hotel->name }}</td>
                                <td>{{ $hotel->city }}</td>
                                <td>{!! $hotel->is_active ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>' !!}</td>
                                <td>{{ $hotel->created_at->format('M d, Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Performance Charts (Only for Hotel Admins) --}}
    @if(auth()->user()->isHotelAdmin())
    <div class="row">
        <div class="col-md-4">
            <div class="card card-outline card-info">
                <div class="card-header"><h3 class="card-title">Room Status</h3></div>
                <div class="card-body"><canvas id="wagonWheel" style="height: 250px;"></canvas></div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header"><h3 class="card-title">7 Day Performance</h3></div>
                <div class="card-body"><canvas id="revenueChart" style="height: 250px;"></canvas></div>
            </div>
        </div>
    </div>
    @endif
@stop

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(function () {
        @if(auth()->user()->isHotelAdmin())
            // Line Chart
            const rawData = @json($performanceData ?? []);
            if(rawData.length > 0) {
                new Chart(document.getElementById('revenueChart'), {
                    type: 'line',
                    data: {
                        labels: rawData.map(i => i.date),
                        datasets: [{ label: 'Bookings', data: rawData.map(i => i.total), borderColor: '#007bff', fill: true }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            }

            // Doughnut Chart
            new Chart(document.getElementById('wagonWheel'), {
                type: 'doughnut',
                data: {
                    labels: ['Available', 'Booked', 'Maintenance'],
                    datasets: [{
                        data: [{{ $available ?? 0 }}, {{ $booked ?? 0 }}, {{ $maintenance ?? 0 }}],
                        backgroundColor: ['#28a745', '#dc3545', '#ffc107']
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        @endif
    });
</script>
@endpush