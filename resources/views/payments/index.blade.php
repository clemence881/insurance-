@extends('layouts.app')

@section('title', 'Payments')
@section('content')
<div class="page-header">
    <h1>💰 Premium Payments</h1>
    <div class="table-actions">
        <a href="{{ route('payments.create') }}" class="btn btn-primary">+ Record Payment</a>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <h2>All Payments</h2>
        <span style="font-size:13px;color:var(--gray-500);">{{ $payments->total() }} total</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Policy</th>
                <th>Payment Date</th>
                <th>Amount</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            <tr>
                <td>#{{ $payment->payment_id }}</td>
                <td><a href="{{ route('clients.show', $payment->client) }}">{{ $payment->client->full_name ?? 'N/A' }}</a></td>
                <td>{{ $payment->policy->policy_type ?? 'N/A' }}</td>
                <td>{{ $payment->payment_date->format('d M Y') }}</td>
                <td><strong>{{ number_format($payment->amount, 0) }} RWF</strong></td>
                <td>
                    <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form action="{{ route('payments.destroy', $payment) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this payment?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:var(--gray-500);padding:40px;">No payments recorded.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $payments->links() }}</div>
</div>
@endsection
