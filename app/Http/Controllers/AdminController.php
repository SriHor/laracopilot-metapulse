<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $data = [
            'stats' => [
                'total_users' => 1247,
                'active_sessions' => 89,
                'monthly_revenue' => 45678,
                'pending_orders' => 23
            ],
            'recent_activities' => [
                ['action' => 'New user registration', 'user' => 'John Doe', 'time' => '2 minutes ago'],
                ['action' => 'Order completed', 'user' => 'Jane Smith', 'time' => '5 minutes ago'],
                ['action' => 'Payment received', 'user' => 'Mike Johnson', 'time' => '10 minutes ago'],
                ['action' => 'Product updated', 'user' => 'Admin', 'time' => '15 minutes ago']
            ],
            'monthly_sales' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'data' => [12000, 19000, 15000, 25000, 22000, 30000]
            ]
        ];
        
        return view('admin.dashboard', compact('data'));
    }
}