@extends('layouts.app')

@section('title', 'Clients')
@section('content')
<div class="page-header">
    <h1>👥 Clients</h1>
    <div class="table-actions">
        <form action="{{ route('clients.search') }}" method="GET" class="search-form">
            <input type="text" name="q" class="form-control" placeholder="Search clients..." value="{{ request('q') }}">
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
        </form>
        <a href="{{ route('clients.create') }}" class="btn btn-primary">+ Add Client</a>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <h2>All Clients</h2>
        <span style="font-size:13px;color:var(--gray-500);">{{ $clients->total() }} total</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Policies</th>
                <th>Claims</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
            <tr>
                <td>#{{ $client->client_id }}</td>
                <td><strong>{{ $client->full_name }}</strong></td>
                <td>{{ $client->phone }}</td>
                <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $client->address }}</td>
                <td>{{ $client->policies_count }}</td>
                <td>{{ $client->claims_count }}</td>
                <td>
                    <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form action="{{ route('clients.destroy', $client) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this client?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--gray-500);padding:40px;">No clients found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $clients->links() }}</div>
</div>
@endsection
