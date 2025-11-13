<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Theater Event Management System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .btn-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .btn-gradient:hover { background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%); }
        .text-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-white min-h-screen">
    <!-- Navigation -->
    <nav class="gradient-bg shadow-2xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3">
                        <i class="fas fa-theater-masks text-white text-3xl"></i>
                        <span class="text-white text-2xl font-bold">TheaterHub</span>
                    </a>
                </div>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-white hover:text-purple-200 transition-colors duration-300 font-medium">Home</a>
                    <a href="{{ route('events') }}" class="text-white hover:text-purple-200 transition-colors duration-300 font-medium">Events</a>
                    <a href="{{ route('theaters') }}" class="text-white hover:text-purple-200 transition-colors duration-300 font-medium">Theaters</a>
                    <a href="{{ route('admin.login') }}" class="bg-white text-purple-600 px-6 py-2 rounded-full font-semibold hover:bg-purple-50 transition-colors duration-300">Admin Panel</a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-white">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="md:hidden hidden bg-purple-800 bg-opacity-95">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="text-white block px-3 py-2 text-base font-medium hover:bg-purple-700 rounded">Home</a>
                <a href="{{ route('events') }}" class="text-white block px-3 py-2 text-base font-medium hover:bg-purple-700 rounded">Events</a>
                <a href="{{ route('theaters') }}" class="text-white block px-3 py-2 text-base font-medium hover:bg-purple-700 rounded">Theaters</a>
                <a href="{{ route('admin.login') }}" class="text-white block px-3 py-2 text-base font-medium hover:bg-purple-700 rounded">Admin Panel</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-900 to-gray-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-theater-masks text-purple-400 text-2xl"></i>
                        <span class="text-xl font-bold">TheaterHub</span>
                    </div>
                    <p class="text-gray-300 leading-relaxed">Premier theater event management platform connecting audiences with extraordinary cultural experiences across the city.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-purple-400 hover:text-purple-300 transition-colors"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-purple-400 hover:text-purple-300 transition-colors"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-purple-400 hover:text-purple-300 transition-colors"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-purple-400 hover:text-purple-300 transition-colors"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-purple-400">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors">Home</a></li>
                        <li><a href="{{ route('events') }}" class="text-gray-300 hover:text-white transition-colors">Events</a></li>
                        <li><a href="{{ route('theaters') }}" class="text-gray-300 hover:text-white transition-colors">Theaters</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">About Us</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-purple-400">Services</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Event Booking</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Group Reservations</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">VIP Packages</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Corporate Events</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors">Season Passes</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-purple-400">Contact</h3>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-map-marker-alt text-purple-400"></i>
                            <span class="text-gray-300">123 Cultural District, Arts Quarter, Mumbai 400001</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-purple-400"></i>
                            <span class="text-gray-300">+91 98765 43210</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-purple-400"></i>
                            <span class="text-gray-300">info@theaterhub.com</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-12 pt-8 text-center">
                <p class="text-gray-300">© {{ date('Y') }} TheaterHub. All rights reserved.</p>
                <p class="text-gray-400 mt-2">Made with ❤️ by LaraCopilot</p>
            </div>
        </div>
    </footer>

    <script>
        $(document).ready(function() {
            $('#mobile-menu-btn').click(function() {
                $('#mobile-menu').toggleClass('hidden');
            });

            // Smooth scrolling for anchor links
            $('a[href^="#"]').on('click', function(event) {
                var target = $(this.getAttribute('href'));
                if( target.length ) {
                    event.preventDefault();
                    $('html, body').stop().animate({
                        scrollTop: target.offset().top - 80
                    }, 1000);
                }
            });

            // Add scroll effect to navigation
            $(window).scroll(function() {
                if ($(window).scrollTop() > 100) {
                    $('nav').addClass('shadow-2xl');
                } else {
                    $('nav').removeClass('shadow-2xl');
                }
            });
        });
    </script>
</body>
</html>