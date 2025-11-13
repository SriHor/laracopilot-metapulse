@extends('layouts.app')

@section('title', 'Theater Event Management System')

@section('content')
<!-- Hero Section -->
<section class="relative gradient-bg py-24 overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
            Experience the Magic of 
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-400">Live Theater</span>
        </h1>
        <p class="text-xl md:text-2xl text-purple-100 mb-8 max-w-3xl mx-auto leading-relaxed">
            Discover extraordinary performances across our premium theaters. Book your seats for unforgettable cultural experiences that inspire and entertain.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('events') }}" class="btn-gradient text-white px-8 py-4 rounded-full text-lg font-semibold hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <i class="fas fa-calendar-alt mr-2"></i>Browse Events
            </a>
            <a href="{{ route('theaters') }}" class="bg-white text-purple-600 px-8 py-4 rounded-full text-lg font-semibold hover:bg-gray-50 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <i class="fas fa-building mr-2"></i>Our Theaters
            </a>
        </div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 text-white opacity-20">
        <i class="fas fa-theater-masks text-6xl animate-pulse"></i>
    </div>
    <div class="absolute bottom-20 right-10 text-white opacity-20">
        <i class="fas fa-music text-4xl animate-bounce"></i>
    </div>
</section>

<!-- Featured Events -->
<section class="py-20 bg-gradient-to-br from-white to-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gradient mb-4">Featured Events</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Don't miss these spectacular performances happening this month</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($data['featured_events'] as $event)
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden card-hover">
                <div class="relative h-64">
                    <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" class="w-full h-full object-cover">
                    <div class="absolute top-4 right-4 bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        ₹{{ number_format($event['price']) }}
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $event['title'] }}</h3>
                    <div class="flex items-center text-gray-600 mb-4">
                        <i class="fas fa-map-marker-alt mr-2 text-purple-500"></i>
                        <span>{{ $event['theater'] }}</span>
                    </div>
                    <div class="flex items-center justify-between text-gray-600 mb-6">
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-2 text-purple-500"></i>
                            <span>{{ date('M d, Y', strtotime($event['date'])) }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock mr-2 text-purple-500"></i>
                            <span>{{ $event['time'] }}</span>
                        </div>
                    </div>
                    <a href="{{ route('booking', $event['id']) }}" class="w-full btn-gradient text-white py-3 px-6 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 text-center block">
                        <i class="fas fa-ticket-alt mr-2"></i>Book Now
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('events') }}" class="btn-gradient text-white px-8 py-4 rounded-full text-lg font-semibold hover:shadow-xl transition-all duration-300">
                View All Events <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-20 gradient-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Where Stories Come Alive</h2>
                <p class="text-xl text-purple-100 mb-8 leading-relaxed">
                    For over two decades, we've been the premier destination for theatrical excellence in the city. Our state-of-the-art theaters host world-class performances, from classical masterpieces to contemporary innovations.
                </p>
                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-yellow-400 mb-2">500+</div>
                        <div class="text-purple-200">Performances</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-yellow-400 mb-2">50K+</div>
                        <div class="text-purple-200">Happy Audiences</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-yellow-400 mb-2">25+</div>
                        <div class="text-purple-200">Awards Won</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-yellow-400 mb-2">3</div>
                        <div class="text-purple-200">Premium Theaters</div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-white mb-6">Why Choose Us?</h3>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4">
                            <i class="fas fa-check-circle text-yellow-400 text-xl"></i>
                            <span class="text-purple-100">Premium seating and acoustics</span>
                        </div>
                        <div class="flex items-center space-x-4">
                            <i class="fas fa-check-circle text-yellow-400 text-xl"></i>
                            <span class="text-purple-100">World-class performances</span>
                        </div>
                        <div class="flex items-center space-x-4">
                            <i class="fas fa-check-circle text-yellow-400 text-xl"></i>
                            <span class="text-purple-100">Easy online booking</span>
                        </div>
                        <div class="flex items-center space-x-4">
                            <i class="fas fa-check-circle text-yellow-400 text-xl"></i>
                            <span class="text-purple-100">Exceptional customer service</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Theaters Showcase -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gradient mb-4">Our Premium Theaters</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Experience the finest in theatrical venues, each designed for optimal viewing and acoustics</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @foreach($data['theaters'] as $theater)
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden card-hover">
                <div class="p-8">
                    <div class="text-center mb-6">
                        <i class="fas fa-building text-6xl text-purple-500 mb-4"></i>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $theater['name'] }}</h3>
                        <p class="text-purple-600 font-semibold">{{ $theater['capacity'] }} Seats</p>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-map-marker-alt mr-3 text-purple-500"></i>
                            <span>{{ $theater['location'] }}</span>
                        </div>
                        <p class="text-gray-600 leading-relaxed">{{ $theater['description'] }}</p>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('theaters') }}" class="w-full btn-gradient text-white py-3 px-6 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 text-center block">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-20 gradient-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">What Our Audiences Say</h2>
            <p class="text-xl text-purple-100 max-w-2xl mx-auto">Hear from theater enthusiasts who've experienced the magic</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-8">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-purple-100 mb-6 italic">"An absolutely magical experience! The acoustics at Grand Theater are phenomenal, and the performance was breathtaking."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-400 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">RS</span>
                    </div>
                    <div>
                        <div class="text-white font-semibold">Rajesh Sharma</div>
                        <div class="text-purple-200">Theater Enthusiast</div>
                    </div>
                </div>
            </div>

            <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-8">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-purple-100 mb-6 italic">"The booking process was seamless, and the customer service exceeded our expectations. Highly recommended!"</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-400 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">PS</span>
                    </div>
                    <div>
                        <div class="text-white font-semibold">Priya Singh</div>
                        <div class="text-purple-200">Arts Patron</div>
                    </div>
                </div>
            </div>

            <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-8">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-purple-100 mb-6 italic">"Every visit is a new adventure. The variety of performances and quality of venues is unmatched in the city."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-400 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">AK</span>
                    </div>
                    <div>
                        <div class="text-white font-semibold">Amit Kumar</div>
                        <div class="text-purple-200">Regular Visitor</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-20 bg-gradient-to-br from-white to-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <div>
                <h2 class="text-4xl md:text-5xl font-bold text-gradient mb-6">Get in Touch</h2>
                <p class="text-xl text-gray-600 mb-8">Have questions about bookings or need assistance? Our dedicated team is here to help make your theater experience perfect.</p>
                
                <div class="space-y-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-phone text-purple-600"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800">Phone</div>
                            <div class="text-gray-600">+91 98765 43210</div>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-envelope text-purple-600"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800">Email</div>
                            <div class="text-gray-600">info@theaterhub.com</div>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-map-marker-alt text-purple-600"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800">Address</div>
                            <div class="text-gray-600">123 Cultural District, Arts Quarter, Mumbai 400001</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Send us a Message</h3>
                <form class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Name</label>
                            <input type="text" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Email</label>
                            <input type="email" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors">
                        </div>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Subject</label>
                        <input type="text" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Message</label>
                        <textarea rows="5" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors"></textarea>
                    </div>
                    <button type="submit" class="w-full btn-gradient text-white py-3 px-6 rounded-lg font-semibold hover:shadow-xl transition-all duration-300">
                        <i class="fas fa-paper-plane mr-2"></i>Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection