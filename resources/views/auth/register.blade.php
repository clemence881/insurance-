@extends('layouts.app')

@section('title', 'Admin Register')
@section('content')
<div class="login-page">
    <div class="login-card">
        <h2>📝 IMS</h2>
        <p class="subtitle">Insurance Management System — Create Admin Account</p>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" class="form-control" required autofocus
                       placeholder="Choose a username" value="{{ old('username') }}">
                @error('username')
                    <p style="color:var(--error);font-size:12px;margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required
                       placeholder="Min. 6 characters">
                @error('password')
                    <p style="color:var(--error);font-size:12px;margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required
                       placeholder="Repeat your password">
            </div>
            <button type="submit" class="btn btn-primary">Create Account</button>
        </form>
        <p style="text-align:center;margin-top:20px;font-size:14px;color:var(--gray-500);">
            Already have an account?
            <a href="{{ route('login') }}" style="color:var(--primary);font-weight:600;text-decoration:none;">Login here</a>
        </p>
    </div>
</div>
@endsection
