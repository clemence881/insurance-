<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Policy;
use Illuminate\Http\Request;

class PolicyController extends Controller
{
    public function index()
    {
        $policies = Policy::with('client')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
        return view('policies.index', compact('policies'));
    }

    public function create()
    {
        $clients = Client::orderBy('full_name')->get();
        return view('policies.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,client_id',
            'policy_type' => 'required|string|max:50',
            'coverage_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'premium_amount' => 'required|numeric|min:0',
        ]);

        Policy::create($request->all());

        return redirect()->route('policies.index')
                        ->with('success', 'Policy created successfully.');
    }

    public function show(Policy $policy)
    {
        $policy->load('client', 'claims', 'payments');
        return view('policies.show', compact('policy'));
    }

    public function edit(Policy $policy)
    {
        $clients = Client::orderBy('full_name')->get();
        return view('policies.edit', compact('policy', 'clients'));
    }

    public function update(Request $request, Policy $policy)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,client_id',
            'policy_type' => 'required|string|max:50',
            'coverage_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'premium_amount' => 'required|numeric|min:0',
        ]);

        $policy->update($request->all());

        return redirect()->route('policies.index')
                        ->with('success', 'Policy updated successfully.');
    }

    public function destroy(Policy $policy)
    {
        $policy->delete();
        return redirect()->route('policies.index')
                        ->with('success', 'Policy deleted successfully.');
    }
}
