<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // For security, ideally we filter by admin_id from the joined customer
        $loans = Loan::with(['customer', 'payments'])
            ->whereHas('customer', function($q) {
                $q->where('admin_id', auth()->id());
            })
            ->orderBy('id', 'desc')->get();
            
        // Map to flat structure for mobile
        $mapped = $loans->map(function ($loan) {
            $loanArray = $loan->toArray();
            $loanArray['customer_name'] = $loan->customer->name ?? 'Unknown';
            $loanArray['total_paid'] = $loan->payments->sum('amount');
            $loanArray['balance'] = max(0, $loanArray['principal_amount'] - $loanArray['total_paid']);
            
            // Auto-patch historical loans that were fully paid before auto-close logic
            if ($loanArray['balance'] <= 0 && strtolower($loan->status) === 'active') {
                $loan->update(['status' => 'closed']);
                $loanArray['status'] = 'closed';
            }
            
            return $loanArray;
        });

        return response()->json($mapped);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'start_date' => 'required|date',
            'principal' => 'required|numeric',
            'profit_amount' => 'required|numeric',
        ]);

        $customer = \App\Models\Customer::find($validated['customer_id']);
        if ($customer->admin_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized customer access'], 403);
        }

        $loan = Loan::create([
            'customer_id' => $validated['customer_id'],
            'start_date' => $validated['start_date'],
            'principal_amount' => $validated['principal'],
            'profit_amount' => $validated['profit_amount'],
            'profit_model' => 'flat',
            'status' => 'active',
        ]);

        return response()->json($loan, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
