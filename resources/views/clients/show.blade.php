@extends('layouts.app')

@section('title', 'Client Details')
@section('content')
<div class="page-header">
    <h1>👤 {{ $client->full_name }}</h1>
    <div>
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-secondary">✏️ Edit</a>
        <a href="{{ route('clients.index') }}" class="btn btn-secondary">← Back</a>
    </div>
</div>

<div class="detail-card" style="margin-bottom:24px;">
    <div class="detail-header"><h2>Client Information</h2></div>
    <div class="detail-body">
        <div class="detail-grid">
            <div class="detail-item">
                <label>Full Name</label>
                <span>{{ $client->full_name }}</span>
            </div>
            <div class="detail-item">
                <label>Phone</label>
                <span>{{ $client->phone }}</span>
            </div>
            <div class="detail-item" style="grid-column: 1 / -1;">
                <label>Address</label>
                <p>{{ $client->address }}</p>
            </div>
            <div class="detail-item">
                <label>Registered</label>
                <span>{{ $client->created_at->format('d M Y') }}</span>
            </div>
        </div>
    </div>
</div>

<div class="dashboard-sections">
    <div class="table-container">
        <div class="table-header"><h2>Insurance Policies ({{ $client->policies->count() }})</h2></div>
        <table>
            <thead><tr><th>Type</th><th>Coverage</th><th>Premium</th><th>Period</th></tr></thead>
            <tbody>
                @forelse($client->policies as $policy)
                <tr>
                    <td>{{ $policy->policy_type }}</td>
                    <td>{{ number_format($policy->coverage_amount, 0) }} RWF</td>
                    <td>{{ number_format($policy->premium_amount, 0) }} RWF</td>
                    <td>{{ $policy->start_date->format('d M Y') }} - {{ $policy->end_date->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center;color:var(--gray-500);">No policies.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-container">
        <div class="table-header"><h2>Claims ({{ $client->claims->count() }})</h2></div>
        <table>
            <thead><tr><th>Date</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($client->claims as $claim)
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
</div>

<div class="table-container" style="margin-top:24px;">
    <div class="table-header"><h2>Payment History ({{ $client->payments->count() }})</h2></div>
    <table>
        <thead><tr><th>Date</th><th>Policy</th><th>Amount</th></tr></thead>
        <tbody>
            @forelse($client->payments as $payment)
            <tr>
                <td>{{ $payment->payment_date->format('d M Y') }}</td>
                <td>{{ $payment->policy->policy_type ?? 'N/A' }}</td>
                <td>{{ number_format($payment->amount, 0) }} RWF</td>
            </tr>
            @empty
            <tr><td colspan="3" style="text-align:center;color:var(--gray-500);">No payments.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
