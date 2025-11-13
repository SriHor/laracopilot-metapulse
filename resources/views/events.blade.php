@extends('layouts.app')

@section('title', 'Events - Theater Management')

@section('content')
<!-- Hero Section -->
<section class="gradient-bg py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-white mb-6">Upcoming Events</h1>
        <p class="text-xl text-purple-100 max-w-3xl mx-auto">Discover extraordinary performances happening across our theaters</p>
    </div>
</section>

<!-- Events Grid -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($events as $event)
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden card-hover">
                <div class="relative h-64 bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center">
                    <i class="fas fa-theater-masks text-8xl text-white opacity-50"></i>
                    <div class="absolute top-4 right-4 bg-yellow-400 text-gray-800 px-3 py-1 rounded-full text-sm font-bold">
                        ₹{{ number_format($event['price']) }}
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $event['title'] }}</h3>
                    <div class="flex items-center text-gray-600 mb-4">
                        <i class="fas fa-map-marker-alt mr-2 text-purple-500"></i>
                        <span>{{ $event['theater'] }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-calendar mr-2 text-purple-500"></i>
                            <span class="text-sm">{{ date('M d, Y', strtotime($event['date'])) }}</span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-clock mr-2 text-purple-500"></i>
                            <span class="text-sm">{{ $event['time'] }}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-green-600 font-semibold">{{ $event['available_seats'] }} seats available</span>
                    </div>
                    <p class="text-gray-600 mb-6">{{ $event['description'] }}</p>
                    <a href="{{ route('booking', $event['id']) }}" class="w-full btn-gradient text-white py-3 px-6 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 text-center block">
                        <i class="fas fa-ticket-alt mr-2"></i>Book Now
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection