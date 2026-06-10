@extends('layouts.app')

@section('title', 'Record Payment')
@section('content')
<div class="page-header">
    <h1>💰 Record Premium Payment</h1>
    <a href="{{ route('payments.index') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="form-container">
    <form action="{{ route('payments.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="client_id">Client</label>
            <select name="client_id" id="client_id" class="form-control" required>
                <option value="">Select Client</option>
                @foreach($clients as $client)
                <option value="{{ $client->client_id }}" {{ old('client_id') == $client->client_id ? 'selected' : '' }}>
                    {{ $client->full_name }} ({{ $client->phone }})
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="policy_id">Policy</label>
            <select name="policy_id" id="policy_id" class="form-control" required>
                <option value="">Select Policy</option>
                @foreach($policies as $policy)
                <option value="{{ $policy->policy_id }}" {{ old('policy_id') == $policy->policy_id ? 'selected' : '' }}>
                    {{ $policy->policy_type }} - {{ $policy->client->full_name ?? '' }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="payment_date">Payment Date</label>
            <input type="date" name="payment_date" id="payment_date" class="form-control" value="{{ old('payment_date') }}" required>
        </div>
        <div class="form-group">
            <label for="amount">Amount (RWF)</label>
            <input type="number" name="amount" id="amount" class="form-control" step="0.01" value="{{ old('amount') }}" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Record Payment</button>
            <a href="{{ route('payments.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
