@extends('layouts.app')

@section('title', 'Policies')
@section('content')
<div class="page-header">
    <h1>📋 Insurance Policies</h1>
    <div class="table-actions">
        <form action="{{ route('policies.index') }}" method="GET" class="search-form">
            <input type="text" name="q" class="form-control" placeholder="Search policies..." value="{{ request('q') }}">
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
        </form>
        <a href="{{ route('policies.create') }}" class="btn btn-primary">+ Add Policy</a>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <h2>All Policies</h2>
        <span style="font-size:13px;color:var(--gray-500);">{{ $policies->total() }} total</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Type</th>
                <th>Coverage</th>
                <th>Premium</th>
                <th>Period</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($policies as $policy)
            <tr>
                <td>#{{ $policy->policy_id }}</td>
                <td><a href="{{ route('clients.show', $policy->client) }}">{{ $policy->client->full_name ?? 'N/A' }}</a></td>
                <td>{{ $policy->policy_type }}</td>
                <td>{{ number_format($policy->coverage_amount, 0) }} RWF</td>
                <td>{{ number_format($policy->premium_amount, 0) }} RWF/mo</td>
                <td>{{ $policy->start_date->format('d M Y') }} - {{ $policy->end_date->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('policies.show', $policy) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('policies.edit', $policy) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form action="{{ route('policies.destroy', $policy) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this policy?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--gray-500);padding:40px;">No policies found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $policies->links() }}</div>
</div>
@endsection
