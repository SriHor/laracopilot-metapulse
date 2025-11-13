@extends('layouts.app')

@section('title', 'Theaters - Theater Management')

@section('content')
<!-- Hero Section -->
<section class="gradient-bg py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-white mb-6">Our Theaters</h1>
        <p class="text-xl text-purple-100 max-w-3xl mx-auto">Experience world-class performances in our premium venues</p>
    </div>
</section>

<!-- Theaters Grid -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @foreach($theaters as $theater)
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden card-hover">
                <div class="relative h-64 bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                    <i class="fas fa-building text-8xl text-white opacity-50"></i>
                </div>
                <div class="p-8">
                    <h3 class="text-3xl font-bold text-gray-800 mb-2">{{ $theater['name'] }}</h3>
                    <div class="flex items-center text-purple-600 font-semibold mb-4">
                        <i class="fas fa-users mr-2"></i>
                        <span>{{ $theater['capacity'] }} Seats</span>
                    </div>
                    <div class="flex items-center text-gray-600 mb-6">
                        <i class="fas fa-map-marker-alt mr-2 text-purple-500"></i>
                        <span>{{ $theater['location'] }}</span>
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">{{ $theater['description'] }}</p>
                    
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-800 mb-3">Facilities:</h4>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($theater['facilities'] as $facility)
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span>{{ $facility }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-purple-50 rounded-lg p-4 mb-6">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700 font-medium">Upcoming Events</span>
                            <span class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-semibold">{{ $theater['upcoming_events'] }}</span>
                        </div>
                    </div>

                    <a href="{{ route('events') }}" class="w-full btn-gradient text-white py-3 px-6 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 text-center block">
                        <i class="fas fa-calendar-alt mr-2"></i>View Events
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection