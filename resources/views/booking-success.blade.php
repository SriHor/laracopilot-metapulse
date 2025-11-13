@extends('layouts.app')

@section('title', 'Booking Confirmed - Theater Management')

@section('content')
<section class="py-20 bg-gradient-to-br from-green-50 to-white min-h-screen flex items-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="bg-white rounded-2xl shadow-2xl p-12">
            <div class="mb-8">
                <i class="fas fa-check-circle text-8xl text-green-500 mb-6"></i>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Booking Confirmed!</h1>
                <p class="text-xl text-gray-600">Your theater booking has been successfully confirmed.</p>
            </div>

            <div class="bg-green-50 rounded-lg p-6 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">What's Next?</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <i class="fas fa-envelope text-3xl text-green-600 mb-3"></i>
                        <h3 class="font-semibold text-gray-800 mb-2">Email Confirmation</h3>
                        <p class="text-gray-600 text-sm">Check your email for booking details and payment instructions</p>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-credit-card text-3xl text-green-600 mb-3"></i>
                        <h3 class="font-semibold text-gray-800 mb-2">Payment</h3>
                        <p class="text-gray-600 text-sm">Complete payment to secure your seats</p>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-ticket-alt text-3xl text-green-600 mb-3"></i>
                        <h3 class="font-semibold text-gray-800 mb-2">Get Tickets</h3>
                        <p class="text-gray-600 text-sm">Receive your tickets via email after payment</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}" class="btn-gradient text-white px-8 py-3 rounded-lg font-semibold hover:shadow-xl transition-all duration-300">
                    <i class="fas fa-home mr-2"></i>Back to Home
                </a>
                <a href="{{ route('events') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-300 transition-all duration-300">
                    <i class="fas fa-calendar-alt mr-2"></i>Browse More Events
                </a>
            </div>
        </div>
    </div>
</section>
@endsection