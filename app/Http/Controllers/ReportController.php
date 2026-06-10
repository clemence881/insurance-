<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Policy;
use App\Models\Claim;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:clients,policies,claims,payments,summary',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $type = $request->report_type;
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        switch ($type) {
            case 'clients':
                $data = Client::when($dateFrom, fn($q) => $q->whereDate('created_at', '>=', $dateFrom))
                            ->when($dateTo, fn($q) => $q->whereDate('created_at', '<=', $dateTo))
                            ->withCount('policies', 'claims')
                            ->withSum('payments', 'amount')
                            ->get();
                break;
            case 'policies':
                $data = Policy::with('client')
                            ->when($dateFrom, fn($q) => $q->whereDate('created_at', '>=', $dateFrom))
                            ->when($dateTo, fn($q) => $q->whereDate('created_at', '<=', $dateTo))
                            ->get();
                break;
            case 'claims':
                $data = Claim::with('client', 'policy')
                            ->when($dateFrom, fn($q) => $q->whereDate('claim_date', '>=', $dateFrom))
                            ->when($dateTo, fn($q) => $q->whereDate('claim_date', '<=', $dateTo))
                            ->get();
                break;
            case 'payments':
                $data = Payment::with('client', 'policy')
                            ->when($dateFrom, fn($q) => $q->whereDate('payment_date', '>=', $dateFrom))
                            ->when($dateTo, fn($q) => $q->whereDate('payment_date', '<=', $dateTo))
                            ->get();
                break;
            case 'summary':
                $data = [
                    'total_clients' => Client::count(),
                    'total_policies' => Policy::count(),
                    'total_claims' => Claim::count(),
                    'pending_claims' => Claim::where('status', 'pending')->count(),
                    'approved_claims' => Claim::where('status', 'approved')->count(),
                    'rejected_claims' => Claim::where('status', 'rejected')->count(),
                    'total_payments' => Payment::sum('amount'),
                    'total_coverage' => Policy::sum('coverage_amount'),
                    'total_premiums' => Policy::sum('premium_amount'),
                ];
                break;
        }

        return view('reports.index', compact('type', 'data', 'dateFrom', 'dateTo'));
    }
}
