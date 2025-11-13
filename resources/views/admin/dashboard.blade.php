@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview of your business performance')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @foreach($data['stats'] as $stat)
    <div class="admin-card rounded-xl p-6 stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">{{ $stat['title'] }}</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stat['value'] }}</p>
                <p class="text-sm text-green-600 font-medium">{{ $stat['change'] }}</p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-r from-{{ $stat['color'] }}-500 to-{{ $stat['color'] }}-600 rounded-lg flex items-center justify-center">
                @if($stat['color'] == 'blue')
                    <i class="fas fa-users text-white text-xl"></i>
                @elseif($stat['color'] == 'green')
                    <i class="fas fa-shopping-cart text-white text-xl"></i>
                @elseif($stat['color'] == 'purple')
                    <i class="fas fa-dollar-sign text-white text-xl"></i>
                @else
                    <i class="fas fa-box text-white text-xl"></i>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Revenue Chart -->
    <div class="admin-card rounded-xl p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Revenue Overview</h3>
        <div style="width: 100%; height: 300px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Customer Distribution -->
    <div class="admin-card rounded-xl p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Customer Distribution</h3>
        <div style="width: 100%; height: 300px;">
            <canvas id="customerChart"></canvas>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Orders -->
    <div class="admin-card rounded-xl p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Recent Orders</h3>
            <a href="{{ route('admin.orders') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All</a>
        </div>
        <div class="space-y-4">
            @foreach($data['recent_orders'] as $order)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-300">
                <div>
                    <p class="font-medium text-gray-800">{{ $order['id'] }}</p>
                    <p class="text-sm text-gray-600">{{ $order['customer'] }}</p>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-gray-800">{{ $order['amount'] }}</p>
                    <span class="inline-block px-2 py-1 text-xs rounded-full
                        @if($order['status'] == 'Completed') bg-green-100 text-green-800
                        @elseif($order['status'] == 'Processing') bg-blue-100 text-blue-800
                        @elseif($order['status'] == 'Shipped') bg-purple-100 text-purple-800
                        @else bg-yellow-100 text-yellow-800 @endif">
                        {{ $order['status'] }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Top Products -->
    <div class="admin-card rounded-xl p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Top Products</h3>
            <a href="{{ route('admin.products') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All</a>
        </div>
        <div class="space-y-4">
            @foreach($data['top_products'] as $product)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-300">
                <div>
                    <p class="font-medium text-gray-800">{{ $product['name'] }}</p>
                    <p class="text-sm text-gray-600">{{ $product['sales'] }} sales</p>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-gray-800">{{ $product['revenue'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Revenue',
            data: [65000, 72000, 68000, 85000, 91000, 89000],
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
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
                        return '$' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Customer Chart
const customerCtx = document.getElementById('customerChart').getContext('2d');
new Chart(customerCtx, {
    type: 'doughnut',
    data: {
        labels: ['New Customers', 'Returning Customers', 'Premium Customers'],
        datasets: [{
            data: [45, 35, 20],
            backgroundColor: [
                'rgb(34, 197, 94)',
                'rgb(59, 130, 246)',
                'rgb(147, 51, 234)'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endsection