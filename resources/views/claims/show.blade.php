@extends('layouts.app')

@section('title', 'Claim Details')
@section('content')
<div class="page-header">
    <h1>⚠️ Claim #{{ $claim->claim_id }}</h1>
    <div>
        <a href="{{ route('claims.edit', $claim) }}" class="btn btn-secondary">✏️ Edit</a>
        <a href="{{ route('claims.index') }}" class="btn btn-secondary">← Back</a>
    </div>
</div>

<div class="detail-card">
    <div class="detail-header">
        <h2>Claim Information</h2>
        <span class="status-badge {{ $claim->status }}" style="font-size:14px;">{{ $claim->status }}</span>
    </div>
    <div class="detail-body">
        <div class="detail-grid">
            <div class="detail-item">
                <label>Client</label>
                <span><a href="{{ route('clients.show', $claim->client) }}">{{ $claim->client->full_name ?? 'N/A' }}</a></span>
            </div>
            <div class="detail-item">
                <label>Policy</label>
                <span><a href="{{ route('policies.show', $claim->policy) }}">{{ $claim->policy->policy_type ?? 'N/A' }}</a></span>
            </div>
            <div class="detail-item">
                <label>Claim Date</label>
                <span>{{ $claim->claim_date->format('d M Y') }}</span>
            </div>
            <div class="detail-item">
                <label>Claim Amount</label>
                <span>{{ number_format($claim->claim_amount, 0) }} RWF</span>
            </div>
            <div class="detail-item">
                <label>Submitted</label>
                <span>{{ $claim->created_at->format('d M Y H:i') }}</span>
            </div>
            <div class="detail-item">
                <label>Last Updated</label>
                <span>{{ $claim->updated_at->format('d M Y H:i') }}</span>
            </div>
        </div>
    </div>
</div>

@if($claim->status == 'pending')
<div style="margin-top:20px;display:flex;gap:10px;">
    <form action="{{ route('claims.approve', $claim) }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-success" onclick="return confirm('Approve this claim?')">✅ Approve Claim</button>
    </form>
    <form action="{{ route('claims.reject', $claim) }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-danger" onclick="return confirm('Reject this claim?')">❌ Reject Claim</button>
    </form>
</div>
@endif
@endsection
