<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\Payment;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $adminId = auth()->id();
        
        $customerCount = Customer::where('admin_id', $adminId)->count();
        
        $loans = Loan::whereHas('customer', function($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        });
        
        $loanCount = $loans->count();
        
        $today = Carbon::today()->format('Y-m-d');
        $startOfWeek = Carbon::now()->startOfWeek()->format('Y-m-d');
        
        $paymentsQuery = Payment::whereHas('loan.customer', function($q) use ($adminId) {
            $q->where('admin_id', $adminId);
        });
        
        $todayCollection = (clone $paymentsQuery)->whereDate('date', $today)->sum('amount');
        $weekCollection = (clone $paymentsQuery)->whereDate('date', '>=', $startOfWeek)->sum('amount');
        
        $totalProfit = $loans->sum('profit_amount');
        $totalPrincipal = $loans->sum('principal_amount');
        $totalCollected = $paymentsQuery->sum('amount');
        
        $outstanding = $totalPrincipal - $totalCollected;

        return response()->json([
            'customers' => $customerCount,
            'loans' => $loanCount,
            'today_collection' => $todayCollection,
            'week_collection' => $weekCollection,
            'outstanding' => $outstanding,
            'profit' => $totalProfit,
        ]);
    }
}
