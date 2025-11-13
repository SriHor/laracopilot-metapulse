@extends('layouts.app')

@section('title', 'Book Event - Theater Management')

@section('content')
<!-- Hero Section -->
<section class="gradient-bg py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Book Your Event</h1>
        <p class="text-xl text-purple-100">Secure your seats for an unforgettable experience</p>
    </div>
</section>

<!-- Booking Form -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Event Details -->
            <div class="bg-white rounded-2xl shadow-2xl p-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Event Details</h2>
                <div class="space-y-4">
                    <div>
                        <h3 class="text-2xl font-semibold text-purple-600">{{ $eventData['title'] }}</h3>
                    </div>
                    <div class="flex items-center text-gray-700">
                        <i class="fas fa-building mr-3 text-purple-500"></i>
                        <span class="font-medium">{{ $eventData['theater'] }}</span>
                    </div>
                    <div class="flex items-center text-gray-700">
                        <i class="fas fa-calendar mr-3 text-purple-500"></i>
                        <span>{{ date('F d, Y', strtotime($eventData['date'])) }}</span>
                    </div>
                    <div class="flex items-center text-gray-700">
                        <i class="fas fa-clock mr-3 text-purple-500"></i>
                        <span>{{ $eventData['time'] }}</span>
                    </div>
                    <div class="flex items-center text-gray-700">
                        <i class="fas fa-rupee-sign mr-3 text-purple-500"></i>
                        <span class="font-semibold">₹{{ number_format($eventData['price']) }} per seat</span>
                    </div>
                    <div class="flex items-center text-green-600">
                        <i class="fas fa-check-circle mr-3"></i>
                        <span>{{ $eventData['available_seats'] }} seats available</span>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <div class="bg-white rounded-2xl shadow-2xl p-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Booking Information</h2>
                <form action="{{ route('booking.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $eventData['id'] }}">
                    
                    <!-- Customer Type -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Booking Type</label>
                        <select name="booking_type" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors" onchange="toggleCustomerFields(this.value)">
                            <option value="individual">Individual</option>
                            <option value="organization">Organization</option>
                        </select>
                    </div>

                    <!-- Individual Fields -->
                    <div id="individual-fields">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Full Name</label>
                                <input type="text" name="individual_name" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Aadhar Number</label>
                                <input type="text" name="aadhar_number" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors">
                            </div>
                        </div>
                    </div>

                    <!-- Organization Fields -->
                    <div id="organization-fields" style="display: none;">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Organization Name</label>
                                <input type="text" name="organization_name" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors">
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Contact Person</label>
                                    <input type="text" name="person_name" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">VIP Attending</label>
                                    <select name="vip_attending" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors">
                                        <option value="no">No</option>
                                        <option value="yes">Yes</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Common Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Email</label>
                            <input type="email" name="email" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Phone</label>
                            <input type="tel" name="phone" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Address</label>
                        <input type="text" name="address_line1" placeholder="Address Line 1" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors mb-3">
                        <input type="text" name="address_line2" placeholder="Address Line 2" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">State</label>
                            <input type="text" name="state" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Pincode</label>
                            <input type="text" name="pincode" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Number of Seats</label>
                        <input type="number" name="seats" min="1" max="10" value="1" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors" onchange="updateTotal()">
                    </div>

                    <div class="bg-purple-50 rounded-lg p-4">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-800">Total Amount:</span>
                            <span id="total-amount" class="text-2xl font-bold text-purple-600">₹{{ number_format($eventData['price']) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full btn-gradient text-white py-4 px-6 rounded-xl text-lg font-semibold hover:shadow-xl transition-all duration-300">
                        <i class="fas fa-ticket-alt mr-2"></i>Book Now
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
function toggleCustomerFields(type) {
    const individualFields = document.getElementById('individual-fields');
    const organizationFields = document.getElementById('organization-fields');
    
    if (type === 'individual') {
        individualFields.style.display = 'block';
        organizationFields.style.display = 'none';
    } else {
        individualFields.style.display = 'none';
        organizationFields.style.display = 'block';
    }
}

function updateTotal() {
    const seats = document.querySelector('input[name="seats"]').value;
    const pricePerSeat = {{ $eventData['price'] }};
    const total = seats * pricePerSeat;
    document.getElementById('total-amount').textContent = '₹' + total.toLocaleString();
}
</script>
@endsection