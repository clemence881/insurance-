@extends('layouts.app')

@section('title', 'Edit Claim')
@section('content')
<div class="page-header">
    <h1>✏️ Edit Claim</h1>
    <a href="{{ route('claims.index') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="form-container">
    <form action="{{ route('claims.update', $claim) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label for="client_id">Client</label>
            <select name="client_id" id="client_id" class="form-control" required>
                @foreach($clients as $client)
                <option value="{{ $client->client_id }}" {{ old('client_id', $claim->client_id) == $client->client_id ? 'selected' : '' }}>
                    {{ $client->full_name }} ({{ $client->phone }})
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="policy_id">Policy</label>
            <select name="policy_id" id="policy_id" class="form-control" required>
                @foreach($policies as $policy)
                <option value="{{ $policy->policy_id }}" {{ old('policy_id', $claim->policy_id) == $policy->policy_id ? 'selected' : '' }}>
                    {{ $policy->policy_type }} - {{ $policy->client->full_name ?? '' }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="claim_date">Claim Date</label>
            <input type="date" name="claim_date" id="claim_date" class="form-control" value="{{ old('claim_date', $claim->claim_date->format('Y-m-d')) }}" required>
        </div>
        <div class="form-group">
            <label for="claim_amount">Claim Amount (RWF)</label>
            <input type="number" name="claim_amount" id="claim_amount" class="form-control" step="0.01" value="{{ old('claim_amount', $claim->claim_amount) }}" required>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control" required>
                <option value="pending" {{ old('status', $claim->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ old('status', $claim->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ old('status', $claim->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Claim</button>
            <a href="{{ route('claims.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
