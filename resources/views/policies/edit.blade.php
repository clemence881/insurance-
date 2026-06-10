@extends('layouts.app')

@section('title', 'Edit Policy')
@section('content')
<div class="page-header">
    <h1>✏️ Edit Policy</h1>
    <a href="{{ route('policies.index') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="form-container">
    <form action="{{ route('policies.update', $policy) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label for="client_id">Client</label>
            <select name="client_id" id="client_id" class="form-control @error('client_id') is-invalid @enderror" required>
                @foreach($clients as $client)
                <option value="{{ $client->client_id }}" {{ old('client_id', $policy->client_id) == $client->client_id ? 'selected' : '' }}>
                    {{ $client->full_name }} ({{ $client->phone }})
                </option>
                @endforeach
            </select>
            @error('client_id')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="policy_type">Policy Type</label>
            <select name="policy_type" id="policy_type" class="form-control @error('policy_type') is-invalid @enderror" required>
                <option value="Health" {{ old('policy_type', $policy->policy_type) == 'Health' ? 'selected' : '' }}>Health Insurance</option>
                <option value="Life" {{ old('policy_type', $policy->policy_type) == 'Life' ? 'selected' : '' }}>Life Insurance</option>
                <option value="Auto" {{ old('policy_type', $policy->policy_type) == 'Auto' ? 'selected' : '' }}>Auto Insurance</option>
                <option value="Property" {{ old('policy_type', $policy->policy_type) == 'Property' ? 'selected' : '' }}>Property Insurance</option>
                <option value="Travel" {{ old('policy_type', $policy->policy_type) == 'Travel' ? 'selected' : '' }}>Travel Insurance</option>
            </select>
            @error('policy_type')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="coverage_amount">Coverage Amount (RWF)</label>
            <input type="number" name="coverage_amount" id="coverage_amount" class="form-control @error('coverage_amount') is-invalid @enderror" step="0.01" value="{{ old('coverage_amount', $policy->coverage_amount) }}" required>
            @error('coverage_amount')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="premium_amount">Premium Amount (RWF/month)</label>
            <input type="number" name="premium_amount" id="premium_amount" class="form-control @error('premium_amount') is-invalid @enderror" step="0.01" value="{{ old('premium_amount', $policy->premium_amount) }}" required>
            @error('premium_amount')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="start_date">Start Date</label>
            <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', $policy->start_date->format('Y-m-d')) }}" required>
            @error('start_date')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="end_date">End Date</label>
            <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', $policy->end_date->format('Y-m-d')) }}" required>
            @error('end_date')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Policy</button>
            <a href="{{ route('policies.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
