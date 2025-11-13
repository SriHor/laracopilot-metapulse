@extends('layouts.app')

@section('title', 'BusinessPro - Premium Technology Solutions')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-800 opacity-90"></div>
    <div class="absolute inset-0 bg-black opacity-20"></div>
    
    <!-- Animated Background Elements -->
    <div class="absolute top-20 left-10 w-20 h-20 bg-blue-500 rounded-full opacity-20 animate-float"></div>
    <div class="absolute top-40 right-20 w-16 h-16 bg-purple-500 rounded-full opacity-30 animate-pulse-slow"></div>
    <div class="absolute bottom-20 left-20 w-24 h-24 bg-pink-500 rounded-full opacity-25 animate-float" style="animation-delay: -2s;"></div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="glass-effect rounded-3xl p-12 max-w-4xl mx-auto">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                {{ $data['hero']['title'] }}
            </h1>
            <p class="text-xl md:text-2xl text-gray-200 mb-8 leading-relaxed">
                {{ $data['hero']['subtitle'] }}
            </p>
            
            <div class="flex flex-wrap justify-center gap-4 mb-10">
                @foreach($data['hero']['features'] as $feature)
                <span class="glass-effect px-6 py-3 rounded-full text-white font-medium">
                    <i class="fas fa-check-circle mr-2 text-green-400"></i>{{ $feature }}
                </span>
                @endforeach
            </div>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="btn-gradient px-8 py-4 rounded-xl text-white font-semibold text-lg shadow-lg">
                    {{ $data['hero']['cta'] }}
                </button>
                <button class="glass-effect px-8 py-4 rounded-xl text-white font-semibold text-lg border-2 border-white/30 hover:bg-white/20 transition-all duration-300">
                    Learn More
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-20 bg-gradient-to-r from-gray-900 via-blue-900 to-purple-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($data['stats'] as $stat)
            <div class="text-center">
                <div class="glass-effect rounded-2xl p-6 card-hover">
                    <div class="text-4xl md:text-5xl font-bold text-white mb-2">{{ $stat['value'] }}</div>
                    <div class="text-gray-300 font-medium">{{ $stat['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-20 bg-gradient-to-br from-white via-blue-50 to-indigo-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">Our Premium Services</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Comprehensive technology solutions designed to transform your business and drive unprecedented growth
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($data['services'] as $index => $service)
            <div class="admin-card rounded-2xl p-8 card-hover">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mb-6">
                    @if($service['icon'] == 'rocket')
                        <i class="fas fa-rocket text-2xl text-white"></i>
                    @elseif($service['icon'] == 'cloud')
                        <i class="fas fa-cloud text-2xl text-white"></i>
                    @else
                        <i class="fas fa-chart-line text-2xl text-white"></i>
                    @endif
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">{{ $service['title'] }}</h3>
                <p class="text-gray-600 leading-relaxed mb-6">{{ $service['description'] }}</p>
                <button class="btn-gradient px-6 py-3 rounded-lg text-white font-semibold">
                    Learn More
                </button>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 bg-gradient-to-r from-gray-900 via-blue-900 to-purple-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">About BusinessPro</h2>
                <p class="text-xl text-gray-300 leading-relaxed mb-8">
                    We are a leading technology solutions provider with over 15 years of experience in transforming businesses through innovative digital solutions. Our team of experts is dedicated to delivering exceptional results that drive growth and success.
                </p>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-400 mr-4 text-xl"></i>
                        <span class="text-gray-300 text-lg">Expert team with 15+ years experience</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-400 mr-4 text-xl"></i>
                        <span class="text-gray-300 text-lg">Proven track record of success</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-400 mr-4 text-xl"></i>
                        <span class="text-gray-300 text-lg">24/7 dedicated support</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-400 mr-4 text-xl"></i>
                        <span class="text-gray-300 text-lg">Cutting-edge technology solutions</span>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="glass-effect rounded-3xl p-8">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center">
                            <div class="text-4xl font-bold text-white mb-2">2,500+</div>
                            <div class="text-gray-300">Happy Clients</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-white mb-2">10,000+</div>
                            <div class="text-gray-300">Projects</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-white mb-2">15+</div>
                            <div class="text-gray-300">Years</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-white mb-2">200+</div>
                            <div class="text-gray-300">Team</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-gradient-to-br from-white via-blue-50 to-indigo-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">What Our Clients Say</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Discover why thousands of businesses trust us with their digital transformation
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="admin-card rounded-2xl p-8 card-hover">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold mr-4">
                        JS
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">John Smith</h4>
                        <p class="text-gray-600">CEO, Tech Solutions Inc.</p>
                    </div>
                </div>
                <p class="text-gray-700 leading-relaxed mb-4">
                    "BusinessPro transformed our entire digital infrastructure. Their expertise and dedication are unmatched."
                </p>
                <div class="flex text-yellow-400">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>
            
            <div class="admin-card rounded-2xl p-8 card-hover">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-600 rounded-full flex items-center justify-center text-white font-bold mr-4">
                        SJ
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">Sarah Johnson</h4>
                        <p class="text-gray-600">CTO, Digital Marketing Pro</p>
                    </div>
                </div>
                <p class="text-gray-700 leading-relaxed mb-4">
                    "Outstanding service and incredible results. Our productivity increased by 300% after implementing their solutions."
                </p>
                <div class="flex text-yellow-400">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>
            
            <div class="admin-card rounded-2xl p-8 card-hover">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center text-white font-bold mr-4">
                        MD
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">Mike Davis</h4>
                        <p class="text-gray-600">Founder, Innovation Labs</p>
                    </div>
                </div>
                <p class="text-gray-700 leading-relaxed mb-4">
                    "Professional, reliable, and innovative. BusinessPro exceeded all our expectations and delivered beyond what we imagined."
                </p>
                <div class="flex text-yellow-400">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-20 bg-gradient-to-r from-gray-900 via-blue-900 to-purple-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Get In Touch</h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Ready to transform your business? Contact us today for a free consultation
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 gap-12">
            <div>
                <div class="space-y-8">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-map-marker-alt text-white"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold">Address</h4>
                            <p class="text-gray-300">123 Business Street, New York, NY 10001</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-phone text-white"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold">Phone</h4>
                            <p class="text-gray-300">+1 (555) 123-4567</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-envelope text-white"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold">Email</h4>
                            <p class="text-gray-300">info@businesspro.com</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="glass-effect rounded-2xl p-8">
                <form class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <input type="text" placeholder="Your Name" class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-gray-300 focus:outline-none focus:border-blue-400">
                        </div>
                        <div>
                            <input type="email" placeholder="Your Email" class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-gray-300 focus:outline-none focus:border-blue-400">
                        </div>
                    </div>
                    <div>
                        <input type="text" placeholder="Subject" class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-gray-300 focus:outline-none focus:border-blue-400">
                    </div>
                    <div>
                        <textarea placeholder="Your Message" rows="4" class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-gray-300 focus:outline-none focus:border-blue-400 resize-none"></textarea>
                    </div>
                    <button type="submit" class="btn-gradient w-full py-3 rounded-lg text-white font-semibold text-lg">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection