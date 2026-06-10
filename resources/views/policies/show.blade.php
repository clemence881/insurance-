@extends('layouts.app')

@section('title', 'Policy Details')
@section('content')
<div class="page-header">
    <h1>📋 Policy #{{ $policy->policy_id }}</h1>
    <div>
        <a href="{{ route('policies.edit', $policy) }}" class="btn btn-secondary">✏️ Edit</a>
        <a href="{{ route('policies.index') }}" class="btn btn-secondary">← Back</a>
    </div>
</div>

<div class="detail-card" style="margin-bottom:24px;">
    <div class="detail-header"><h2>Policy Information</h2></div>
    <div class="detail-body">
        <div class="detail-grid">
            <div class="detail-item">
                <label>Client</label>
                <span><a href="{{ route('clients.show', $policy->client) }}">{{ $policy->client->full_name ?? 'N/A' }}</a></span>
            </div>
            <div class="detail-item">
                <label>Policy Type</label>
                <span>{{ $policy->policy_type }}</span>
            </div>
            <div class="detail-item">
                <label>Coverage Amount</label>
                <span>{{ number_format($policy->coverage_amount, 0) }} RWF</span>
            </div>
            <div class="detail-item">
                <label>Premium Amount</label>
                <span>{{ number_format($policy->premium_amount, 0) }} RWF/month</span>
            </div>
            <div class="detail-item">
                <label>Start Date</label>
                <span>{{ $policy->start_date->format('d M Y') }}</span>
            </div>
            <div class="detail-item">
                <label>End Date</label>
                <span>{{ $policy->end_date->format('d M Y') }}</span>
            </div>
        </div>
    </div>
</div>

<div class="dashboard-sections">
    <div class="table-container">
        <div class="table-header"><h2>Claims ({{ $policy->claims->count() }})</h2></div>
        <table>
            <thead><tr><th>Date</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($policy->claims as $claim)
                <tr>
                    <td>{{ $claim->claim_date->format('d M Y') }}</td>
                    <td>{{ number_format($claim->claim_amount, 0) }} RWF</td>
                    <td><span class="status-badge {{ $claim->status }}">{{ $claim->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center;color:var(--gray-500);">No claims.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-container">
        <div class="table-header"><h2>Payments ({{ $policy->payments->count() }})</h2></div>
        <table>
            <thead><tr><th>Date</th><th>Amount</th></tr></thead>
            <tbody>
                @forelse($policy->payments as $payment)
                <tr>
                    <td>{{ $payment->payment_date->format('d M Y') }}</td>
                    <td>{{ number_format($payment->amount, 0) }} RWF</td>
                </tr>
                @empty
                <tr><td colspan="2" style="text-align:center;color:var(--gray-500);">No payments.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
