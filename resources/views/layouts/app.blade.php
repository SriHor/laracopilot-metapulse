<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Business Solutions - Premium Technology Services')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
        .text-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .btn-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); transition: all 0.3s ease; }
        .btn-gradient:hover { background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%); transform: translateY(-2px); box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4); }
        .animate-float { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        .animate-pulse-slow { animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        .glass-effect { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white/90 backdrop-blur-md shadow-lg border-b border-white/20 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-gradient">BusinessPro</h1>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="{{ route('home') }}" class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium transition-all duration-300 hover:bg-indigo-50 rounded-lg">Home</a>
                        <a href="#services" class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium transition-all duration-300 hover:bg-indigo-50 rounded-lg">Services</a>
                        <a href="#about" class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium transition-all duration-300 hover:bg-indigo-50 rounded-lg">About</a>
                        <a href="#contact" class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium transition-all duration-300 hover:bg-indigo-50 rounded-lg">Contact</a>
                        <a href="{{ route('admin.login') }}" class="btn-gradient text-white px-4 py-2 rounded-lg text-sm font-medium">Admin Panel</a>
                    </div>
                </div>
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="text-gray-700 hover:text-indigo-600 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="md:hidden hidden bg-white/95 backdrop-blur-md border-t border-gray-200">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-indigo-600 block px-3 py-2 text-base font-medium transition-colors duration-300">Home</a>
                <a href="#services" class="text-gray-700 hover:text-indigo-600 block px-3 py-2 text-base font-medium transition-colors duration-300">Services</a>
                <a href="#about" class="text-gray-700 hover:text-indigo-600 block px-3 py-2 text-base font-medium transition-colors duration-300">About</a>
                <a href="#contact" class="text-gray-700 hover:text-indigo-600 block px-3 py-2 text-base font-medium transition-colors duration-300">Contact</a>
                <a href="{{ route('admin.login') }}" class="btn-gradient text-white block px-3 py-2 text-base font-medium rounded-lg mt-2">Admin Panel</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-gradient">BusinessPro</h3>
                    <p class="text-gray-300 leading-relaxed">Transforming businesses with innovative technology solutions and premium services.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-white">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Home</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">About Us</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Services</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Portfolio</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Blog</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-white">Services</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Digital Transformation</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Cloud Solutions</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Data Analytics</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Consulting</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Support</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-white">Contact</h4>
                    <div class="space-y-2">
                        <p class="text-gray-300 flex items-center"><i class="fas fa-map-marker-alt mr-2"></i>123 Business St, NY 10001</p>
                        <p class="text-gray-300 flex items-center"><i class="fas fa-phone mr-2"></i>+1 (555) 123-4567</p>
                        <p class="text-gray-300 flex items-center"><i class="fas fa-envelope mr-2"></i>info@businesspro.com</p>
                        <p class="text-gray-300 flex items-center"><i class="fas fa-clock mr-2"></i>Mon-Fri 9AM-6PM</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400">&copy; {{ date('Y') }} BusinessPro. All rights reserved.</p>
                <p class="text-gray-400 mt-2 md:mt-0">Made with ❤️ by LaraCopilot</p>
            </div>
        </div>
    </footer>

    <script>
        $(document).ready(function() {
            // Mobile menu toggle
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

            // Add scroll effect to navbar
            $(window).scroll(function() {
                if ($(this).scrollTop() > 50) {
                    $('nav').addClass('shadow-xl').removeClass('shadow-lg');
                } else {
                    $('nav').addClass('shadow-lg').removeClass('shadow-xl');
                }
            });
        });
    </script>
</body>
</html>