<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        // In real application, use middleware for authentication
    }

    private function checkAuth()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = [
            'total_theaters' => 3,
            'total_events' => 9,
            'total_bookings' => 156,
            'total_customers' => 89,
            'total_revenue' => 234500,
            'pending_payments' => 12,
            'recent_bookings' => [
                [
                    'id' => 1,
                    'customer' => 'John Doe',
                    'event' => 'Classical Music Concert',
                    'theater' => 'Grand Theater',
                    'booking_date' => '2024-01-15',
                    'status' => 'confirmed',
                    'amount' => 3000
                ],
                [
                    'id' => 2,
                    'customer' => 'Cultural Society',
                    'event' => 'Shakespeare Drama',
                    'theater' => 'Royal Theater',
                    'booking_date' => '2024-01-14',
                    'status' => 'pending',
                    'amount' => 8000
                ]
            ],
            'revenue_chart' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'data' => [45000, 52000, 48000, 61000, 55000, 67000]
            ]
        ];

        return view('admin.dashboard', compact('data'));
    }

    public function theaters()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $theaters = [
            [
                'id' => 1,
                'name' => 'Grand Theater',
                'capacity' => 500,
                'location' => 'Downtown Cultural District',
                'status' => 'active',
                'total_events' => 45,
                'monthly_revenue' => 125000
            ],
            [
                'id' => 2,
                'name' => 'Royal Theater',
                'capacity' => 350,
                'location' => 'Heritage Arts Quarter',
                'status' => 'active',
                'total_events' => 32,
                'monthly_revenue' => 89000
            ],
            [
                'id' => 3,
                'name' => 'Cultural Center',
                'capacity' => 800,
                'location' => 'Modern Arts Complex',
                'status' => 'active',
                'total_events' => 28,
                'monthly_revenue' => 156000
            ]
        ];

        return view('admin.theaters', compact('theaters'));
    }

    public function events()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $events = [
            [
                'id' => 1,
                'title' => 'Classical Music Concert',
                'theater' => 'Grand Theater',
                'date' => '2024-01-20',
                'time' => '19:00',
                'price' => 1500,
                'available_seats' => 450,
                'booked_seats' => 50,
                'status' => 'active'
            ],
            [
                'id' => 2,
                'title' => 'Shakespeare Drama Festival',
                'theater' => 'Royal Theater',
                'date' => '2024-01-21',
                'time' => '18:30',
                'price' => 2000,
                'available_seats' => 320,
                'booked_seats' => 30,
                'status' => 'active'
            ],
            [
                'id' => 3,
                'title' => 'Contemporary Dance Show',
                'theater' => 'Cultural Center',
                'date' => '2024-01-22',
                'time' => '20:00',
                'price' => 1200,
                'available_seats' => 750,
                'booked_seats' => 50,
                'status' => 'active'
            ]
        ];

        return view('admin.events', compact('events'));
    }

    public function customers()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $customers = [
            [
                'id' => 1,
                'organization_name' => 'Cultural Society of Mumbai',
                'individual_name' => null,
                'person_name' => 'Rajesh Kumar',
                'aadhar_number' => '1234-5678-9012',
                'email' => 'rajesh@culturalsociety.org',
                'phone' => '9876543210',
                'address_line1' => '123 Cultural Street',
                'state' => 'Maharashtra',
                'pincode' => '400001',
                'vip_attending' => 'Yes',
                'total_bookings' => 5
            ],
            [
                'id' => 2,
                'organization_name' => null,
                'individual_name' => 'Priya Sharma',
                'person_name' => 'Priya Sharma',
                'aadhar_number' => '9876-5432-1098',
                'email' => 'priya.sharma@email.com',
                'phone' => '9123456789',
                'address_line1' => '456 Arts Avenue',
                'state' => 'Delhi',
                'pincode' => '110001',
                'vip_attending' => 'No',
                'total_bookings' => 2
            ]
        ];

        return view('admin.customers', compact('customers'));
    }

    public function bookings()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $bookings = [
            [
                'id' => 1,
                'booking_date' => '2024-01-15',
                'customer' => 'Cultural Society of Mumbai',
                'event' => 'Classical Music Concert',
                'theater' => 'Grand Theater',
                'seats' => 10,
                'total_amount' => 15000,
                'status' => 'confirmed',
                'payment_status' => 'paid'
            ],
            [
                'id' => 2,
                'booking_date' => '2024-01-14',
                'customer' => 'Priya Sharma',
                'event' => 'Shakespeare Drama',
                'theater' => 'Royal Theater',
                'seats' => 2,
                'total_amount' => 4000,
                'status' => 'pending',
                'payment_status' => 'pending'
            ]
        ];

        return view('admin.bookings', compact('bookings'));
    }

    public function payments()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $payments = [
            [
                'id' => 1,
                'booking_id' => 'BK001',
                'customer' => 'Cultural Society of Mumbai',
                'amount' => 15000,
                'received_date' => '2024-01-15',
                'payment_mode' => 'online',
                'transaction_ref' => 'TXN123456789',
                'status' => 'completed'
            ],
            [
                'id' => 2,
                'booking_id' => 'BK002',
                'customer' => 'Priya Sharma',
                'amount' => 4000,
                'received_date' => '2024-01-16',
                'payment_mode' => 'cash',
                'transaction_ref' => null,
                'status' => 'completed'
            ],
            [
                'id' => 3,
                'booking_id' => 'BK003',
                'customer' => 'Arts Foundation',
                'amount' => 25000,
                'received_date' => '2024-01-17',
                'payment_mode' => 'cheque',
                'cheque_number' => 'CHQ789456',
                'bank_name' => 'State Bank of India',
                'status' => 'pending'
            ]
        ];

        return view('admin.payments', compact('payments'));
    }

    public function users()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $users = [
            [
                'id' => 1,
                'name' => 'System Administrator',
                'email' => 'admin@theater.com',
                'role' => 'admin',
                'status' => 'active',
                'last_login' => '2024-01-18 10:30:00'
            ],
            [
                'id' => 2,
                'name' => 'Theater Manager',
                'email' => 'manager@theater.com',
                'role' => 'manager',
                'status' => 'active',
                'last_login' => '2024-01-17 15:45:00'
            ],
            [
                'id' => 3,
                'name' => 'Theater Staff',
                'email' => 'staff@theater.com',
                'role' => 'staff',
                'status' => 'active',
                'last_login' => '2024-01-16 09:15:00'
            ]
        ];

        return view('admin.users', compact('users'));
    }

    public function reports()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $reports = [
            'monthly_revenue' => [
                'current_month' => 234500,
                'last_month' => 198000,
                'growth' => 18.4
            ],
            'booking_stats' => [
                'total_bookings' => 156,
                'confirmed' => 142,
                'pending' => 12,
                'cancelled' => 2
            ],
            'theater_performance' => [
                [
                    'theater' => 'Grand Theater',
                    'bookings' => 65,
                    'revenue' => 125000,
                    'occupancy' => '85%'
                ],
                [
                    'theater' => 'Royal Theater',
                    'bookings' => 45,
                    'revenue' => 89000,
                    'occupancy' => '78%'
                ],
                [
                    'theater' => 'Cultural Center',
                    'bookings' => 46,
                    'revenue' => 156000,
                    'occupancy' => '72%'
                ]
            ]
        ];

        return view('admin.reports', compact('reports'));
    }

    public function settings()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $settings = [
            'system_settings' => [
                'site_name' => 'Theater Management System',
                'admin_email' => 'admin@theater.com',
                'booking_advance_days' => 30,
                'cancellation_hours' => 24
            ],
            'email_settings' => [
                'smtp_host' => 'smtp.theater.com',
                'smtp_port' => 587,
                'booking_confirmation' => true,
                'payment_receipt' => true,
                'event_reminders' => true
            ]
        ];

        return view('admin.settings', compact('settings'));
    }
}