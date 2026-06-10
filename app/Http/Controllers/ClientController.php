<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::withCount('policies', 'claims', 'payments')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        Client::create($request->all());

        return redirect()->route('clients.index')
                        ->with('success', 'Client created successfully.');
    }

    public function show(Client $client)
    {
        $client->load(['policies', 'claims', 'payments']);
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'full_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $client->update($request->all());

        return redirect()->route('clients.index')
                        ->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')
                        ->with('success', 'Client deleted successfully.');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $clients = Client::where('full_name', 'like', "%{$query}%")
                        ->orWhere('phone', 'like', "%{$query}%")
                        ->orWhere('address', 'like', "%{$query}%")
                        ->withCount('policies', 'claims', 'payments')
                        ->paginate(10);

        return view('clients.index', compact('clients'));
    }
}
