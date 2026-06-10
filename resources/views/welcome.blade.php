@extends('layouts.app')

@section('title', 'Insurance Management System')
@section('content')
<div class="home-page">
    <div class="home-header">
        <div class="home-logo">
            <h1>IMS</h1>
            <p>Insurance Management System</p>
        </div>
    </div>

    <div class="home-hero">
        <h1>Insurance Management System</h1>
        <p>Streamlining insurance operations in Huye District with a centralized digital platform</p>
    </div>

    <div class="home-grid">
        <div class="home-card">
            <div class="home-card-icon">📋</div>
            <h3>Policy Management</h3>
            <p>Create, update, and manage insurance policies with comprehensive coverage details and premium tracking.</p>
        </div>
        <div class="home-card">
            <div class="home-card-icon">💰</div>
            <h3>Premium Payments</h3>
            <p>Record and track premium payments efficiently, ensuring timely and accurate payment processing.</p>
        </div>
        <div class="home-card">
            <div class="home-card-icon">⚠️</div>
            <h3>Claims Processing</h3>
            <p>Submit, review, approve, or reject insurance claims with full transparency and audit trail.</p>
        </div>
        <div class="home-card">
            <div class="home-card-icon">📊</div>
            <h3>Reports & Analytics</h3>
            <p>Generate comprehensive reports on policies, payments, claims, and overall business performance.</p>
        </div>
    </div>

    <div class="home-cta">
        <a href="{{ route('login') }}" class="btn-login">
            🔐 Admin Login
        </a>
    </div>

    <div class="home-footer">
        <p>© {{ date('Y') }} Insurance Management System — Huye District, Rwanda</p>
    </div>
</div>
@endsection
