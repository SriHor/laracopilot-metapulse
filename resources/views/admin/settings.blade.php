@extends('layouts.admin')

@section('title', 'Settings - Admin Panel')
@section('page-title', 'System Settings')
@section('page-description', 'Configure system preferences and settings')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- System Settings -->
    <div class="bg-white rounded-2xl card-shadow p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">System Settings</h3>
        <form class="space-y-6">
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Site Name</label>
                <input type="text" value="{{ $settings['system_settings']['site_name'] }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Admin Email</label>
                <input type="email" value="{{ $settings['system_settings']['admin_email'] }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Booking Advance Days</label>
                    <input type="number" value="{{ $settings['system_settings']['booking_advance_days'] }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Cancellation Hours</label>
                    <input type="number" value="{{ $settings['system_settings']['cancellation_hours'] }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors">
                </div>
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                <i class="fas fa-save mr-2"></i>Save Changes
            </button>
        </form>
    </div>

    <!-- Email Settings -->
    <div class="bg-white rounded-2xl card-shadow p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Email Settings</h3>
        <form class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">SMTP Host</label>
                    <input type="text" value="{{ $settings['email_settings']['smtp_host'] }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">SMTP Port</label>
                    <input type="number" value="{{ $settings['email_settings']['smtp_port'] }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors">
                </div>
            </div>

            <div class="space-y-4">
                <h4 class="font-semibold text-gray-800">Email Notifications</h4>
                
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <div class="font-medium text-gray-800">Booking Confirmation</div>
                        <div class="text-sm text-gray-600">Send email when booking is confirmed</div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" {{ $settings['email_settings']['booking_confirmation'] ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <div class="font-medium text-gray-800">Payment Receipt</div>
                        <div class="text-sm text-gray-600">Send email after payment is received</div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" {{ $settings['email_settings']['payment_receipt'] ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>

                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <div class="font-medium text-gray-800">Event Reminders</div>
                        <div class="text-sm text-gray-600">Send reminders before events</div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" {{ $settings['email_settings']['event_reminders'] ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
            </div>

            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                <i class="fas fa-save mr-2"></i>Update Settings
            </button>
        </form>
    </div>
</div>

<!-- Backup & Maintenance -->
<div class="mt-8 bg-white rounded-2xl card-shadow p-6">
    <h3 class="text-xl font-bold text-gray-800 mb-6">System Maintenance</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center p-6 bg-blue-50 rounded-lg">
            <i class="fas fa-database text-4xl text-blue-600 mb-4"></i>
            <h4 class="font-semibold text-gray-800 mb-2">Database Backup</h4>
            <p class="text-gray-600 text-sm mb-4">Create a backup of all system data</p>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                Create Backup
            </button>
        </div>

        <div class="text-center p-6 bg-green-50 rounded-lg">
            <i class="fas fa-broom text-4xl text-green-600 mb-4"></i>
            <h4 class="font-semibold text-gray-800 mb-2">Clear Cache</h4>
            <p class="text-gray-600 text-sm mb-4">Clear system cache for better performance</p>
            <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                Clear Cache
            </button>
        </div>

        <div class="text-center p-6 bg-purple-50 rounded-lg">
            <i class="fas fa-sync text-4xl text-purple-600 mb-4"></i>
            <h4 class="font-semibold text-gray-800 mb-2">System Update</h4>
            <p class="text-gray-600 text-sm mb-4">Check for system updates</p>
            <button class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                Check Updates
            </button>
        </div>
    </div>
</div>
@endsection