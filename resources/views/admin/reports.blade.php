@extends('layouts.admin')

@section('title', 'Reports - Admin Panel')
@section('page-title', 'Reports & Analytics')
@section('page-description', 'Financial reports and business analytics')

@section('content')
<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="stat-card rounded-2xl p-6 card-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Monthly Revenue</p>
                <p class="text-3xl font-bold text-green-600">₹{{ number_format($reports['monthly_revenue']['current_month']) }}</p>
                <p class="text-sm text-green-600 mt-1">+{{ $reports['monthly_revenue']['growth'] }}% from last month</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-chart-line text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="stat-card rounded-2xl p-6 card-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Total Bookings</p>
                <p class="text-3xl font-bold text-blue-600">{{ $reports['booking_stats']['total_bookings'] }}</p>
                <p class="text-sm text-blue-600 mt-1">{{ $reports['booking_stats']['confirmed'] }} confirmed</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-ticket-alt text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <div class="stat-card rounded-2xl p-6 card-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-medium">Pending Bookings</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $reports['booking_stats']['pending'] }}</p>
                <p class="text-sm text-red-600 mt-1">{{ $reports['booking_stats']['cancelled'] }} cancelled</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Theater Performance -->
<div class="bg-white rounded-2xl card-shadow p-6 mb-8">
    <h3 class="text-xl font-bold text-gray-800 mb-6">Theater Performance</h3>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Theater</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bookings</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Occupancy</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($reports['theater_performance'] as $theater)
                <tr>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $theater['theater'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $theater['bookings'] }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">₹{{ number_format($theater['revenue']) }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-full bg-gray-200 rounded-full h-2 mr-3">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ $theater['occupancy'] }}"></div>
                            </div>
                            <span class="text-sm text-gray-900">{{ $theater['occupancy'] }}</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Revenue Chart -->
<div class="bg-white rounded-2xl card-shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">Revenue Trends</h3>
        <div class="flex space-x-2">
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">Monthly</button>
            <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm">Quarterly</button>
            <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm">Yearly</button>
        </div>
    </div>
    <canvas id="revenueChart" width="800" height="400"></canvas>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Grand Theater', 'Royal Theater', 'Cultural Center'],
            datasets: [{
                label: 'Revenue (₹)',
                data: [125000, 89000, 156000],
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(147, 51, 234, 0.8)'
                ],
                borderColor: [
                    'rgb(59, 130, 246)',
                    'rgb(16, 185, 129)',
                    'rgb(147, 51, 234)'
                ],
                borderWidth: 2,
                borderRadius: 8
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