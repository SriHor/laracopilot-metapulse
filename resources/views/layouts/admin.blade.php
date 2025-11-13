<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - BusinessPro')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-gradient { background: linear-gradient(135deg, #1e293b 0%, #334155 100%); }
        .admin-card { background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.7) 100%); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.3); }
        .stat-card { transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
        .btn-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); transition: all 0.3s ease; }
        .btn-gradient:hover { background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); transform: translateY(-2px); box-shadow: 0 10px 20px rgba(59, 130, 246, 0.4); }
        .sidebar-item { transition: all 0.3s ease; }
        .sidebar-item:hover { background: rgba(255,255,255,0.1); transform: translateX(5px); }
        .sidebar-item.active { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3); }
        .glass-effect { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .table-hover tbody tr { transition: all 0.3s ease; }
        .table-hover tbody tr:hover { background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(29, 78, 216, 0.05) 100%); transform: scale(1.01); }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100 min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <div class="sidebar-gradient w-64 min-h-screen shadow-xl">
            <div class="p-6 border-b border-slate-600">
                <h1 class="text-2xl font-bold text-white">BusinessPro</h1>
                <p class="text-slate-300 text-sm mt-1">Admin Panel</p>
            </div>
            
            <nav class="mt-6">
                <div class="px-4 space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.customers') }}" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('admin.customers*') ? 'active' : '' }}">
                        <i class="fas fa-users mr-3"></i>
                        Customers
                    </a>
                    <a href="{{ route('admin.orders') }}" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('admin.orders') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart mr-3"></i>
                        Orders
                    </a>
                    <a href="{{ route('admin.products') }}" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('admin.products') ? 'active' : '' }}">
                        <i class="fas fa-box mr-3"></i>
                        Products
                    </a>
                    <a href="{{ route('admin.analytics') }}" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('admin.analytics') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar mr-3"></i>
                        Analytics
                    </a>
                    <a href="#" onclick="alert('Reports coming soon!')" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg">
                        <i class="fas fa-file-alt mr-3"></i>
                        Reports
                    </a>
                    <a href="{{ route('admin.settings') }}" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                        <i class="fas fa-cog mr-3"></i>
                        Settings
                    </a>
                </div>
                
                <div class="px-4 mt-8">
                    <div class="border-t border-slate-600 pt-4">
                        <a href="{{ route('home') }}" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg">
                            <i class="fas fa-globe mr-3"></i>
                            Back to Website
                        </a>
                        <form action="{{ route('admin.logout') }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg w-full text-left">
                                <i class="fas fa-sign-out-alt mr-3"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <!-- Top Header -->
            <div class="bg-white/90 backdrop-blur-md shadow-lg border-b border-white/20 p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                        <p class="text-gray-600 mt-1">@yield('page-description', 'Welcome to your admin panel')</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Welcome back,</p>
                            <p class="font-semibold text-gray-800">{{ session('admin_user.name', 'Administrator') }}</p>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold">
                            {{ substr(session('admin_user.name', 'A'), 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <div class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Add hover effects to cards
            $('.stat-card').hover(
                function() {
                    $(this).addClass('shadow-xl');
                },
                function() {
                    $(this).removeClass('shadow-xl');
                }
            );

            // Confirm delete actions
            $('.delete-btn').click(function(e) {
                if (!confirm('Are you sure you want to delete this item?')) {
                    e.preventDefault();
                }
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 5000);
        });
    </script>
</body>
</html>