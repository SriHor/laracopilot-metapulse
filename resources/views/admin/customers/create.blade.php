@extends('layouts.admin')

@section('title', 'Add New Customer')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
    <div class="container mx-auto px-6 py-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">
                        Add New Customer
                    </h1>
                    <p class="text-slate-600 mt-2">Create a new customer profile with complete details</p>
                </div>
                <a href="{{ route('admin.customers') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-slate-600 to-slate-700 text-white font-semibold rounded-xl hover:from-slate-700 hover:to-slate-800 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Customers
                </a>
            </div>
        </div>

        <!-- Customer Form -->
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-8 py-6">
                <h2 class="text-2xl font-bold text-white">Customer Information</h2>
                <p class="text-blue-100 mt-1">Please fill in all required fields marked with *</p>
            </div>

            <form action="{{ route('admin.customers.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                
                <!-- Customer ID (Auto-generated) -->
                <div class="mb-8 p-6 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200">
                    <label class="block text-sm font-semibold text-green-800 mb-2">Customer ID (Auto-generated)</label>
                    <div class="flex items-center">
                        <input type="text" name="customer_id" value="{{ $newCustomerId }}" readonly
                               class="flex-1 px-4 py-3 bg-white border-2 border-green-200 rounded-lg text-green-800 font-bold text-lg focus:outline-none cursor-not-allowed">
                        <div class="ml-4 px-4 py-2 bg-green-100 rounded-lg">
                            <span class="text-green-600 font-medium text-sm">✓ Generated</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Customer Name -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Customer Name *</label>
                            <input type="text" name="customer_name" required
                                   class="w-full px-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 text-slate-800"
                                   placeholder="Enter full customer name">
                        </div>

                        <!-- Organization Name -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Organization Name *</label>
                            <input type="text" name="organization_name" required
                                   class="w-full px-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 text-slate-800"
                                   placeholder="Enter organization/company name">
                        </div>

                        <!-- Organization Registration ID Proof -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Organization Registration ID *</label>
                            <input type="text" name="organization_reg_id" required
                                   class="w-full px-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 text-slate-800 mb-3"
                                   placeholder="Enter registration number (e.g., CIN, GSTIN)">
                            
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Upload Registration Proof *</label>
                            <div class="relative">
                                <input type="file" name="organization_reg_proof" accept=".jpg,.jpeg,.png,.pdf" required
                                       class="w-full px-4 py-3 border-2 border-dashed border-slate-300 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <p class="text-xs text-slate-500 mt-2">Accepted formats: JPG, PNG, PDF (Max: 5MB)</p>
                            </div>
                        </div>

                        <!-- Customer ID Proof -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Customer ID Proof Type *</label>
                            <select name="id_proof_type" required
                                    class="w-full px-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 text-slate-800 mb-3">
                                <option value="">Select ID Proof Type</option>
                                <option value="Aadhar">Aadhar Card</option>
                                <option value="PAN">PAN Card</option>
                                <option value="Passport">Passport</option>
                                <option value="Driving License">Driving License</option>
                                <option value="Voter ID">Voter ID</option>
                                <option value="Other">Other Government ID</option>
                            </select>
                            
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Upload ID Proof *</label>
                            <div class="relative">
                                <input type="file" name="customer_id_proof" accept=".jpg,.jpeg,.png,.pdf" required
                                       class="w-full px-4 py-3 border-2 border-dashed border-slate-300 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <p class="text-xs text-slate-500 mt-2">Accepted formats: JPG, PNG, PDF (Max: 5MB)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Address -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Address Line 1 *</label>
                            <input type="text" name="address_line1" required
                                   class="w-full px-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 text-slate-800"
                                   placeholder="Street address, building number">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Address Line 2</label>
                            <input type="text" name="address_line2"
                                   class="w-full px-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 text-slate-800"
                                   placeholder="City, state, postal code">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Email ID *</label>
                            <input type="email" name="email" required
                                   class="w-full px-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 text-slate-800"
                                   placeholder="customer@example.com">
                        </div>

                        <!-- Website -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Website</label>
                            <input type="url" name="website"
                                   class="w-full px-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 text-slate-800"
                                   placeholder="https://www.example.com">
                        </div>

                        <!-- Phone Numbers -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Phone Number *</label>
                            <input type="tel" name="phone" required
                                   class="w-full px-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 text-slate-800"
                                   placeholder="+91 9876543210">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Alternate Phone Number</label>
                            <input type="tel" name="alternate_phone"
                                   class="w-full px-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 text-slate-800"
                                   placeholder="+91 9876543210">
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 mt-10 pt-8 border-t border-slate-200">
                    <button type="button" onclick="window.history.back()"
                            class="px-8 py-3 bg-gradient-to-r from-slate-400 to-slate-500 text-white font-semibold rounded-xl hover:from-slate-500 hover:to-slate-600 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-indigo-800 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Add Customer
                    </button>
                </div>
            </form>
        </div>

        <!-- Help Section -->
        <div class="mt-8 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
            <h3 class="text-lg font-semibold text-blue-800 mb-3">📋 Form Guidelines</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-700">
                <div>
                    <strong>Required Fields:</strong>
                    <ul class="list-disc list-inside mt-1 space-y-1">
                        <li>Customer Name</li>
                        <li>Organization Name</li>
                        <li>Registration ID & Proof</li>
                        <li>ID Proof Type & Upload</li>
                    </ul>
                </div>
                <div>
                    <strong>File Upload Requirements:</strong>
                    <ul class="list-disc list-inside mt-1 space-y-1">
                        <li>Formats: JPG, PNG, PDF only</li>
                        <li>Maximum file size: 5MB</li>
                        <li>Clear, readable documents</li>
                        <li>Valid government IDs only</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // File upload preview
    $('input[type="file"]').change(function() {
        const file = this.files[0];
        if (file) {
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            const maxSize = 5;
            
            if (fileSize > maxSize) {
                alert('File size exceeds 5MB limit. Please choose a smaller file.');
                $(this).val('');
                return;
            }
            
            // Show file selected feedback
            $(this).next('p').html(`✓ Selected: ${file.name} (${fileSize}MB)`).addClass('text-green-600');
        }
    });

    // Form validation
    $('form').submit(function(e) {
        const requiredFields = $(this).find('input[required], select[required]');
        let isValid = true;
        
        requiredFields.each(function() {
            if (!$(this).val()) {
                isValid = false;
                $(this).addClass('border-red-500 ring-red-500/20');
                $(this).focus();
                return false;
            } else {
                $(this).removeClass('border-red-500 ring-red-500/20');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });

    // Phone number formatting
    $('input[type="tel"]').on('input', function() {
        let value = $(this).val().replace(/\D/g, '');
        if (value.length > 10) {
            value = value.substring(0, 10);
        }
        if (value.length > 0 && !value.startsWith('91')) {
            value = '91' + value;
        }
        if (value.length > 2) {
            value = '+' + value.substring(0, 2) + ' ' + value.substring(2);
        }
        $(this).val(value);
    });
});
</script>
@endsection