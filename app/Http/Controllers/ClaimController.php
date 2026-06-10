<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Policy;
use App\Models\Claim;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function index()
    {
        $claims = Claim::with('client', 'policy')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
        return view('claims.index', compact('claims'));
    }

    public function create()
    {
        $clients = Client::orderBy('full_name')->get();
        $policies = Policy::orderBy('policy_type')->get();
        return view('claims.create', compact('clients', 'policies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,client_id',
            'policy_id' => 'required|exists:policies,policy_id',
            'claim_date' => 'required|date',
            'claim_amount' => 'required|numeric|min:0',
        ]);

        Claim::create($request->all());

        return redirect()->route('claims.index')
                        ->with('success', 'Claim submitted successfully.');
    }

    public function show(Claim $claim)
    {
        $claim->load('client', 'policy');
        return view('claims.show', compact('claim'));
    }

    public function edit(Claim $claim)
    {
        $clients = Client::orderBy('full_name')->get();
        $policies = Policy::orderBy('policy_type')->get();
        return view('claims.edit', compact('claim', 'clients', 'policies'));
    }

    public function update(Request $request, Claim $claim)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,client_id',
            'policy_id' => 'required|exists:policies,policy_id',
            'claim_date' => 'required|date',
            'claim_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $claim->update($request->all());

        return redirect()->route('claims.index')
                        ->with('success', 'Claim updated successfully.');
    }

    public function destroy(Claim $claim)
    {
        $claim->delete();
        return redirect()->route('claims.index')
                        ->with('success', 'Claim deleted successfully.');
    }

    public function approve($id)
    {
        $claim = Claim::findOrFail($id);
        $claim->update(['status' => 'approved']);
        return redirect()->route('claims.index')
                        ->with('success', 'Claim approved successfully.');
    }

    public function reject($id)
    {
        $claim = Claim::findOrFail($id);
        $claim->update(['status' => 'rejected']);
        return redirect()->route('claims.index')
                        ->with('success', 'Claim rejected.');
    }
}
