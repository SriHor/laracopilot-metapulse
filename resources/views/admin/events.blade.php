@extends('layouts.admin')

@section('title', 'Events - Admin Panel')
@section('page-title', 'Events Management')
@section('page-description', 'Manage theater events and performances')

@section('content')
<div class="mb-6">
    <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
        <i class="fas fa-plus mr-2"></i>Add New Event
    </button>
</div>

<div class="bg-white rounded-2xl card-shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Theater</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bookings</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($events as $event)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-theater-masks text-purple-600"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $event['title'] }}</div>
                                <div class="text-sm text-gray-500">ID: {{ $event['id'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $event['theater'] }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">{{ date('M d, Y', strtotime($event['date'])) }}</div>
                        <div class="text-sm text-gray-500">{{ $event['time'] }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">₹{{ number_format($event['price']) }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">{{ $event['booked_seats'] }} booked</div>
                        <div class="text-sm text-gray-500">{{ $event['available_seats'] }} available</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            {{ ucfirst($event['status']) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium">
                        <div class="flex space-x-2">
                            <button class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-green-600 hover:text-green-900">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="text-red-600 hover:text-red-900">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection