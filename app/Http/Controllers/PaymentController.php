<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payment::with('loan.customer')
            ->whereHas('loan.customer', function($q) {
                $q->where('admin_id', auth()->id());
            })
            ->orderBy('id', 'desc')->get();
            
        return response()->json($payments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'amount' => 'required|numeric',
            'date' => 'required|date',
        ]);

        $loanCheck = \App\Models\Loan::with('customer')->find($validated['loan_id']);
        if (!$loanCheck || $loanCheck->customer->admin_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized loan access'], 403);
        }

        $payment = Payment::create([
            'loan_id' => $validated['loan_id'],
            'amount' => $validated['amount'],
            'date' => $validated['date'],
            'sync_status' => 1,
        ]);

        // Auto-close loan if fully paid
        $loan = clone \App\Models\Loan::with('payments')->find($validated['loan_id']);
        if ($loan) {
            $totalPaid = $loan->payments->sum('amount');
            if ($totalPaid >= $loan->principal_amount) {
                $loan->update(['status' => 'closed']);
            }
        }

        return response()->json($payment, 201);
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
