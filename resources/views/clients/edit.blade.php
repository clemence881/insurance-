@extends('layouts.app')

@section('title', 'Edit Client')
@section('content')
<div class="page-header">
    <h1>✏️ Edit Client</h1>
    <a href="{{ route('clients.index') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="form-container">
    <form action="{{ route('clients.update', $client) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" name="full_name" id="full_name" class="form-control" value="{{ old('full_name', $client->full_name) }}" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $client->phone) }}" required>
        </div>
        <div class="form-group">
            <label for="address">Address</label>
            <textarea name="address" id="address" class="form-control" required>{{ old('address', $client->address) }}</textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Client</button>
            <a href="{{ route('clients.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
