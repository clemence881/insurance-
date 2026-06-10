@extends('layouts.app')

@section('title', 'Payment Details')
@section('content')
<div class="page-header">
    <h1>💰 Payment #{{ $payment->payment_id }}</h1>
    <div>
        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-secondary">✏️ Edit</a>
        <a href="{{ route('payments.index') }}" class="btn btn-secondary">← Back</a>
    </div>
</div>

<div class="detail-card">
    <div class="detail-header"><h2>Payment Information</h2></div>
    <div class="detail-body">
        <div class="detail-grid">
            <div class="detail-item">
                <label>Client</label>
                <span><a href="{{ route('clients.show', $payment->client) }}">{{ $payment->client->full_name ?? 'N/A' }}</a></span>
            </div>
            <div class="detail-item">
                <label>Policy</label>
                <span><a href="{{ route('policies.show', $payment->policy) }}">{{ $payment->policy->policy_type ?? 'N/A' }}</a></span>
            </div>
            <div class="detail-item">
                <label>Payment Date</label>
                <span>{{ $payment->payment_date->format('d M Y') }}</span>
            </div>
            <div class="detail-item">
                <label>Amount Paid</label>
                <span style="font-size:18px;font-weight:700;color:var(--secondary);">{{ number_format($payment->amount, 0) }} RWF</span>
            </div>
            <div class="detail-item">
                <label>Recorded On</label>
                <span>{{ $payment->created_at->format('d M Y H:i') }}</span>
            </div>
            <div class="detail-item">
                <label>Last Updated</label>
                <span>{{ $payment->updated_at->format('d M Y H:i') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
