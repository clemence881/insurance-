@extends('layouts.app')

@section('title', 'Reports')
@section('content')
<div class="page-header">
    <h1>📈 Insurance Reports</h1>
</div>

<div class="form-container" style="margin-bottom:30px;">
    <form action="{{ route('reports.generate') }}" method="POST">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
            <div class="form-group">
                <label for="report_type">Report Type</label>
                <select name="report_type" id="report_type" class="form-control" required>
                    <option value="">Select Type</option>
                    <option value="summary" {{ (isset($type) && $type == 'summary') ? 'selected' : '' }}>Summary Report</option>
                    <option value="clients" {{ (isset($type) && $type == 'clients') ? 'selected' : '' }}>Clients Report</option>
                    <option value="policies" {{ (isset($type) && $type == 'policies') ? 'selected' : '' }}>Policies Report</option>
                    <option value="claims" {{ (isset($type) && $type == 'claims') ? 'selected' : '' }}>Claims Report</option>
                    <option value="payments" {{ (isset($type) && $type == 'payments') ? 'selected' : '' }}>Payments Report</option>
                </select>
            </div>
            <div class="form-group">
                <label for="date_from">Date From</label>
                <input type="date" name="date_from" id="date_from" class="form-control" value="{{ $dateFrom ?? '' }}">
            </div>
            <div class="form-group">
                <label for="date_to">Date To</label>
                <input type="date" name="date_to" id="date_to" class="form-control" value="{{ $dateTo ?? '' }}">
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">📊 Generate Report</button>
        </div>
    </form>
</div>

@if(isset($type))
    @if($type == 'summary')
    <div class="table-container">
        <div class="table-header"><h2>System Summary Report</h2></div>
        <div class="report-summary-grid">
            <div class="report-summary-item">
                <label>Total Clients</label>
                <div class="value">{{ $data['total_clients'] }}</div>
            </div>
            <div class="report-summary-item">
                <label>Total Policies</label>
                <div class="value">{{ $data['total_policies'] }}</div>
            </div>
            <div class="report-summary-item">
                <label>Total Claims</label>
                <div class="value">{{ $data['total_claims'] }}</div>
            </div>
            <div class="report-summary-item">
                <label>Pending Claims</label>
                <div class="value">{{ $data['pending_claims'] }}</div>
            </div>
            <div class="report-summary-item">
                <label>Approved Claims</label>
                <div class="value">{{ $data['approved_claims'] }}</div>
            </div>
            <div class="report-summary-item">
                <label>Rejected Claims</label>
                <div class="value">{{ $data['rejected_claims'] }}</div>
            </div>
            <div class="report-summary-item">
                <label>Total Payments Collected</label>
                <div class="value">{{ number_format($data['total_payments'], 0) }} RWF</div>
            </div>
            <div class="report-summary-item">
                <label>Total Coverage Value</label>
                <div class="value">{{ number_format($data['total_coverage'], 0) }} RWF</div>
            </div>
            <div class="report-summary-item">
                <label>Total Premiums</label>
                <div class="value">{{ number_format($data['total_premiums'], 0) }} RWF</div>
            </div>
        </div>
    </div>
    @else
    <div class="table-container">
        <div class="table-header">
            <h2>{{ ucfirst($type) }} Report</h2>
            @if($dateFrom || $dateTo)
            <span style="font-size:13px;color:var(--gray-500);">
                Period: {{ $dateFrom ?? 'Any' }} to {{ $dateTo ?? 'Any' }}
            </span>
            @endif
        </div>
        @if($type == 'clients')
        <table>
            <thead><tr><th>Name</th><th>Phone</th><th>Policies</th><th>Claims</th><th>Total Paid</th><th>Payments</th></tr></thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ $item->full_name }}</td>
                    <td>{{ $item->phone }}</td>
                    <td>{{ $item->policies_count }}</td>
                    <td>{{ $item->claims_count }}</td>
                    <td>{{ number_format($item->payments_sum_amount ?? 0, 0) }} RWF</td>
                    <td>{{ $item->payments_count ?? 0 }} payments</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:var(--gray-500);">No data.</td></tr>
                @endforelse
            </tbody>
        </table>
        @elseif($type == 'policies')
        <table>
            <thead><tr><th>Client</th><th>Type</th><th>Coverage</th><th>Premium</th><th>Period</th></tr></thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ $item->client->full_name ?? 'N/A' }}</td>
                    <td>{{ $item->policy_type }}</td>
                    <td>{{ number_format($item->coverage_amount, 0) }} RWF</td>
                    <td>{{ number_format($item->premium_amount, 0) }} RWF</td>
                    <td>{{ $item->start_date->format('d M Y') }} - {{ $item->end_date->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:var(--gray-500);">No data.</td></tr>
                @endforelse
            </tbody>
        </table>
        @elseif($type == 'claims')
        <table>
            <thead><tr><th>Client</th><th>Policy</th><th>Date</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ $item->client->full_name ?? 'N/A' }}</td>
                    <td>{{ $item->policy->policy_type ?? 'N/A' }}</td>
                    <td>{{ $item->claim_date->format('d M Y') }}</td>
                    <td>{{ number_format($item->claim_amount, 0) }} RWF</td>
                    <td><span class="status-badge {{ $item->status }}">{{ $item->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:var(--gray-500);">No data.</td></tr>
                @endforelse
            </tbody>
        </table>
        @elseif($type == 'payments')
        <table>
            <thead><tr><th>Client</th><th>Policy</th><th>Date</th><th>Amount</th></tr></thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ $item->client->full_name ?? 'N/A' }}</td>
                    <td>{{ $item->policy->policy_type ?? 'N/A' }}</td>
                    <td>{{ $item->payment_date->format('d M Y') }}</td>
                    <td>{{ number_format($item->amount, 0) }} RWF</td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center;color:var(--gray-500);">No data.</td></tr>
                @endforelse
            </tbody>
        </table>
        @endif
    </div>
    @endif
@else
<div style="text-align:center;padding:60px;color:var(--gray-500);">
    <p style="font-size:48px;margin-bottom:16px;">📊</p>
    <h3>Select a report type and date range above</h3>
    <p>Generate comprehensive reports about clients, policies, claims, and payments.</p>
</div>
@endif
@endsection
