@extends('layouts.app')

@section('title', 'Admin Login')
@section('content')
<div class="login-page">
    <div class="login-card">
        <h2>🔐 IMS</h2>
        <p class="subtitle">Insurance Management System — Admin Login</p>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" class="form-control" required autofocus
                       placeholder="Enter your username">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required
                       placeholder="Enter your password">
            </div>
            <button type="submit" class="btn btn-primary">Login to Dashboard</button>
        </form>
        <p style="text-align:center;margin-top:20px;font-size:14px;color:var(--gray-500);">
            Don't have an account?
            <a href="{{ route('register') }}" style="color:var(--primary);font-weight:600;text-decoration:none;">Register here</a>
        </p>
    </div>
</div>
@endsection
