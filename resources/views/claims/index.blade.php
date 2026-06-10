@extends('layouts.app')

@section('title', 'Claims')
@section('content')
<div class="page-header">
    <h1>⚠️ Insurance Claims</h1>
    <div class="table-actions">
        <a href="{{ route('claims.create') }}" class="btn btn-primary">+ Add Claim</a>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <h2>All Claims</h2>
        <span style="font-size:13px;color:var(--gray-500);">{{ $claims->total() }} total</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Policy</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($claims as $claim)
            <tr>
                <td>#{{ $claim->claim_id }}</td>
                <td><a href="{{ route('clients.show', $claim->client) }}">{{ $claim->client->full_name ?? 'N/A' }}</a></td>
                <td>{{ $claim->policy->policy_type ?? 'N/A' }}</td>
                <td>{{ $claim->claim_date->format('d M Y') }}</td>
                <td>{{ number_format($claim->claim_amount, 0) }} RWF</td>
                <td><span class="status-badge {{ $claim->status }}">{{ $claim->status }}</span></td>
                <td style="white-space:nowrap;">
                    <a href="{{ route('claims.show', $claim) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('claims.edit', $claim) }}" class="btn btn-sm btn-secondary">Edit</a>
                    @if($claim->status == 'pending')
                    <form action="{{ route('claims.approve', $claim) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this claim?')">Approve</button>
                    </form>
                    <form action="{{ route('claims.reject', $claim) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Reject this claim?')">Reject</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--gray-500);padding:40px;">No claims found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $claims->links() }}</div>
</div>
@endsection
