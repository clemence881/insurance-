@extends('layouts.app')

@section('title', 'Create Client')
@section('content')
<div class="page-header">
    <h1>👤 Create Client</h1>
    <a href="{{ route('clients.index') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="form-container">
    <form action="{{ route('clients.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" name="full_name" id="full_name" class="form-control" value="{{ old('full_name') }}" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" required>
        </div>
        <div class="form-group">
            <label for="address">Address</label>
            <textarea name="address" id="address" class="form-control" required>{{ old('address') }}</textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create Client</button>
            <a href="{{ route('clients.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
