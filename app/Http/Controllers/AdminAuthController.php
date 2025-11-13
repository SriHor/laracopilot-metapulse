<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    private $adminUsers = [
        [
            'email' => 'admin@theater.com',
            'password' => 'admin123',
            'name' => 'System Administrator',
            'role' => 'admin'
        ],
        [
            'email' => 'manager@theater.com',
            'password' => 'manager123',
            'name' => 'Theater Manager',
            'role' => 'manager'
        ],
        [
            'email' => 'staff@theater.com',
            'password' => 'staff123',
            'name' => 'Theater Staff',
            'role' => 'staff'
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
        $email = $request->email;
        $password = $request->password;

        foreach ($this->adminUsers as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                session([
                    'admin_logged_in' => true,
                    'admin_user' => $user
                ]);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login');
    }
}