<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Policy;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('client', 'policy')
                        ->orderBy('payment_date', 'desc')
                        ->paginate(10);
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $clients = Client::orderBy('full_name')->get();
        $policies = Policy::orderBy('policy_type')->get();
        return view('payments.create', compact('clients', 'policies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,client_id',
            'policy_id' => 'required|exists:policies,policy_id',
            'payment_date' => 'required|date',
            'amount' => 'required|numeric|min:0',
        ]);

        Payment::create($request->all());

        return redirect()->route('payments.index')
                        ->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load('client', 'policy');
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $clients = Client::orderBy('full_name')->get();
        $policies = Policy::orderBy('policy_type')->get();
        return view('payments.edit', compact('payment', 'clients', 'policies'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,client_id',
            'policy_id' => 'required|exists:policies,policy_id',
            'payment_date' => 'required|date',
            'amount' => 'required|numeric|min:0',
        ]);

        $payment->update($request->all());

        return redirect()->route('payments.index')
                        ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')
                        ->with('success', 'Payment deleted successfully.');
    }
}
