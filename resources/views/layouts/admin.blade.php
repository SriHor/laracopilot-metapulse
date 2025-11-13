<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Theater Management')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-gradient { background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 50%, #581c87 100%); }
        .sidebar-gradient { background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%); }
        .card-shadow { box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); }
        .hover-scale { transition: all 0.3s ease; }
        .hover-scale:hover { transform: scale(1.02); }
        .stat-card { background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%); }
        .nav-active { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar-gradient w-64 shadow-2xl">
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-theater-masks text-blue-400 text-2xl"></i>
                    <span class="text-white text-xl font-bold">Admin Panel</span>
                </div>
            </div>

            <nav class="mt-6">
                <div class="px-4 space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 transition-colors duration-200 {{ Request::routeIs('admin.dashboard') ? 'nav-active' : '' }}">
                        <i class="fas fa-chart-pie mr-3"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="{{ route('admin.theaters') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 transition-colors duration-200 {{ Request::routeIs('admin.theaters') ? 'nav-active' : '' }}">
                        <i class="fas fa-building mr-3"></i>
                        <span>Theaters</span>
                    </a>
                    
                    <a href="{{ route('admin.events') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 transition-colors duration-200 {{ Request::routeIs('admin.events') ? 'nav-active' : '' }}">
                        <i class="fas fa-calendar-alt mr-3"></i>
                        <span>Events</span>
                    </a>
                    
                    <a href="{{ route('admin.customers') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 transition-colors duration-200 {{ Request::routeIs('admin.customers') ? 'nav-active' : '' }}">
                        <i class="fas fa-users mr-3"></i>
                        <span>Customers</span>
                    </a>
                    
                    <a href="{{ route('admin.bookings') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 transition-colors duration-200 {{ Request::routeIs('admin.bookings') ? 'nav-active' : '' }}">
                        <i class="fas fa-ticket-alt mr-3"></i>
                        <span>Bookings</span>
                    </a>
                    
                    <a href="{{ route('admin.payments') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 transition-colors duration-200 {{ Request::routeIs('admin.payments') ? 'nav-active' : '' }}">
                        <i class="fas fa-credit-card mr-3"></i>
                        <span>Payments</span>
                    </a>
                    
                    <a href="{{ route('admin.users') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 transition-colors duration-200 {{ Request::routeIs('admin.users') ? 'nav-active' : '' }}">
                        <i class="fas fa-user-shield mr-3"></i>
                        <span>Users</span>
                    </a>
                    
                    <a href="{{ route('admin.reports') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 transition-colors duration-200 {{ Request::routeIs('admin.reports') ? 'nav-active' : '' }}">
                        <i class="fas fa-chart-bar mr-3"></i>
                        <span>Reports</span>
                    </a>
                    
                    <a href="{{ route('admin.settings') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-lg hover:bg-gray-700 transition-colors duration-200 {{ Request::routeIs('admin.settings') ? 'nav-active' : '' }}">
                        <i class="fas fa-cog mr-3"></i>
                        <span>Settings</span>
                    </a>
                </div>
            </nav>

            <div class="absolute bottom-4 left-4 right-4">
                <div class="bg-gray-800 rounded-lg p-4">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-white text-sm font-medium">{{ session('admin_user.name', 'Admin User') }}</p>
                            <p class="text-gray-400 text-xs">{{ session('admin_user.role', 'admin') }}</p>
                        </div>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-lg border-b">
                <div class="flex items-center justify-between px-6 py-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-gray-600 mt-1">@yield('page-description', 'Welcome to the admin panel')</p>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('home') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-external-link-alt mr-2"></i>View Website
                        </a>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Add smooth transitions to all elements
            $('.hover-scale').hover(
                function() { $(this).addClass('transform scale-105'); },
                function() { $(this).removeClass('transform scale-105'); }
            );

            // Auto-refresh dashboard data every 30 seconds
            if (window.location.pathname === '/admin/dashboard') {
                setInterval(function() {
                    // In real application, this would refresh dashboard data
                    console.log('Dashboard data refreshed');
                }, 30000);
            }
        });
    </script>
</body>
</html>