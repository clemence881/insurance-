@extends('layouts.app')

@section('title', 'Dashboard')
@section('content')
<div class="page-header">
    <h1>📊 Dashboard</h1>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-card-label">Total Clients</div>
        <div class="stat-card-value">{{ $totalClients }}</div>
        <div class="stat-card-sub">Registered clients</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div class="stat-card-label">Total Policies</div>
        <div class="stat-card-value">{{ $totalPolicies }}</div>
        <div class="stat-card-sub">Active insurance policies</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-card-label">Total Payments</div>
        <div class="stat-card-value">{{ number_format($totalPayments, 0) }} RWF</div>
        <div class="stat-card-sub">Total premiums collected</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⚠️</div>
        <div class="stat-card-label">Claims</div>
        <div class="stat-card-value">
            {{ $pendingClaims }}
            <small style="font-size:14px;color:var(--gray-500);font-weight:400;">pending</small>
        </div>
        <div class="stat-card-sub">
            {{ $approvedClaims }} approved · {{ $rejectedClaims }} rejected
        </div>
    </div>
</div>

<div class="dashboard-sections">
    <div class="table-container">
        <div class="table-header">
            <h2>Recent Payments</h2>
            <a href="{{ route('payments.index') }}" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPayments as $payment)
                <tr>
                    <td>{{ $payment->client->full_name ?? 'N/A' }}</td>
                    <td>{{ number_format($payment->amount, 0) }} RWF</td>
                    <td>{{ $payment->payment_date->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center;color:var(--gray-500);">No payments recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-container">
        <div class="table-header">
            <h2>Recent Claims</h2>
            <a href="{{ route('claims.index') }}" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentClaims as $claim)
                <tr>
                    <td>{{ $claim->client->full_name ?? 'N/A' }}</td>
                    <td>{{ number_format($claim->claim_amount, 0) }} RWF</td>
                    <td><span class="status-badge {{ $claim->status }}">{{ $claim->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center;color:var(--gray-500);">No claims recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
