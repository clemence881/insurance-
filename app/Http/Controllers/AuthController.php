<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::where('username', $request->username)->first();

        if ($admin && password_verify($request->password, $admin->password)) {
            session(['admin_id' => $admin->admin_id, 'admin_username' => $admin->username]);
            return redirect()->route('dashboard')->with('success', 'Welcome, ' . $admin->username . '!');
        }

        return back()->with('error', 'Invalid username or password.');
    }

    public function showRegister()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:admins,username',
            'password' => 'required|min:6|confirmed',
        ]);

        Admin::create([
            'username' => $request->username,
            'password' => password_hash($request->password, PASSWORD_BCRYPT),
        ]);

        return redirect()->route('login')->with('success', 'Account created successfully. You can now login.');
    }

    public function logout()
    {
        session()->forget(['admin_id', 'admin_username']);
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
