<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Policy;
use App\Models\Claim;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalClients = Client::count();
        $totalPolicies = Policy::count();
        $totalPayments = Payment::sum('amount');
        $pendingClaims = Claim::where('status', 'pending')->count();
        $approvedClaims = Claim::where('status', 'approved')->count();
        $rejectedClaims = Claim::where('status', 'rejected')->count();
        $totalClaims = Claim::count();
        $recentPayments = Payment::with('client', 'policy')
                            ->orderBy('payment_date', 'desc')
                            ->take(5)
                            ->get();
        $recentClaims = Claim::with('client', 'policy')
                            ->orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();

        return view('dashboard.index', compact(
            'totalClients', 'totalPolicies', 'totalPayments',
            'pendingClaims', 'approvedClaims', 'rejectedClaims',
            'totalClaims', 'recentPayments', 'recentClaims'
        ));
    }
}
