<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    private $adminUsers = [
        [
            'email' => 'admin@business.com',
            'password' => 'admin123',
            'name' => 'System Administrator',
            'role' => 'admin'
        ],
        [
            'email' => 'manager@business.com',
            'password' => 'manager123',
            'name' => 'Business Manager',
            'role' => 'manager'
        ],
        [
            'email' => 'supervisor@business.com',
            'password' => 'supervisor123',
            'name' => 'Operations Supervisor',
            'role' => 'supervisor'
        ]
    ];

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.login', ['credentials' => $this->adminUsers]);
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        foreach ($this->adminUsers as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                session([
                    'admin_logged_in' => true,
                    'admin_user' => $user
                ]);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->with('error', 'Invalid credentials');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('admin.login');
    }
}