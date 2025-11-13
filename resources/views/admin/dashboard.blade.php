@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview of theater management system')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="stat-card rounded-2xl p-6 card-shadow hover-scale">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Theaters</p>
                <p class="text-3xl font-bold text-gray-800">{{ $data['total_theaters'] }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-building text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="stat-card rounded-2xl p-6 card-shadow hover-scale">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Events</p>
                <p class="text-3xl font-bold text-gray-800">{{ $data['total_events'] }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-calendar-alt text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="stat-card rounded-2xl p-6 card-shadow hover-scale">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Bookings</p>
                <p class="text-3xl font-bold text-gray-800">{{ $data['total_bookings'] }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-ticket-alt text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="stat-card rounded-2xl p-6 card-shadow hover-scale">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Revenue</p>
                <p class="text-3xl font-bold text-gray-800">₹{{ number_format($data['total_revenue']) }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-rupee-sign text-yellow-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Bookings -->
    <div class="bg-white rounded-2xl card-shadow p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Recent Bookings</h3>
        <div class="space-y-4">
            @foreach($data['recent_bookings'] as $booking)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                    <h4 class="font-semibold text-gray-800">{{ $booking['customer'] }}</h4>
                    <p class="text-gray-600 text-sm">{{ $booking['event'] }}</p>
                    <p class="text-gray-500 text-xs">{{ $booking['theater'] }} • {{ $booking['booking_date'] }}</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₹{{ number_format($booking['amount']) }}</p>
                    <span class="px-2 py-1 text-xs rounded-full {{ $booking['status'] === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($booking['status']) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Revenue Chart -->
    <div class="bg-white rounded-2xl card-shadow p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Monthly Revenue</h3>
        <canvas id="revenueChart" width="400" height="300"></canvas>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($data['revenue_chart']['labels']) !!},
            datasets: [{
                label: 'Revenue (₹)',
                data: {!! json_encode($data['revenue_chart']['data']) !!},
                borderColor: 'rgb(147, 51, 234)',
                backgroundColor: 'rgba(147, 51, 234, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: false,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₹' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection