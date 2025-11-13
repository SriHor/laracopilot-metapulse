@extends('layouts.admin')

@section('title', 'Payments - Admin Panel')
@section('page-title', 'Payment Management')
@section('page-description', 'Manage payments and financial transactions')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div class="flex space-x-4">
        <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
            <i class="fas fa-plus mr-2"></i>Record Payment
        </button>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
            <i class="fas fa-download mr-2"></i>Export Report
        </button>
    </div>
    <div class="flex space-x-4">
        <select class="px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500">
            <option>All Payments</option>
            <option>Cash</option>
            <option>Online</option>
            <option>Cheque</option>
        </select>
        <input type="date" class="px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500">
    </div>
</div>

<div class="bg-white rounded-2xl card-shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment ID</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Mode</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transaction Details</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($payments as $payment)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">#PAY{{ str_pad($payment['id'], 4, '0', STR_PAD_LEFT) }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $payment['booking_id'] }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-user text-green-600 text-sm"></i>
                            </div>
                            <div class="text-sm font-medium text-gray-900">{{ $payment['customer'] }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-gray-900">₹{{ number_format($payment['amount']) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            {{ $payment['payment_mode'] === 'cash' ? 'bg-green-100 text-green-800' : 
                               ($payment['payment_mode'] === 'online' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($payment['payment_mode']) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($payment['payment_mode'] === 'online')
                            <div class="text-sm text-gray-900">{{ $payment['transaction_ref'] ?? 'N/A' }}</div>
                        @elseif($payment['payment_mode'] === 'cheque')
                            <div class="text-sm text-gray-900">{{ $payment['cheque_number'] ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500">{{ $payment['bank_name'] ?? 'N/A' }}</div>
                        @else
                            <div class="text-sm text-gray-500">Cash Payment</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $payment['received_date'] }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $payment['status'] === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($payment['status']) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium">
                        <div class="flex space-x-2">
                            <button class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-green-600 hover:text-green-900">
                                <i class="fas fa-receipt"></i>
                            </button>
                            <button class="text-purple-600 hover:text-purple-900">
                                <i class="fas fa-print"></i>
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