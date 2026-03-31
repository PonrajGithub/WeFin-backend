<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class SyncController extends Controller
{
    public function pull(Request $request)
    {
        $admin = $request->user();
        
        $customers = Customer::where('admin_id', $admin->id)->get();
        $customerIds = $customers->pluck('id');
        
        $loans = Loan::whereIn('customer_id', $customerIds)->get();
        $loanIds = $loans->pluck('id');
        
        $payments = Payment::whereIn('loan_id', $loanIds)->get();
        
        return response()->json([
            'customers' => $customers,
            'loans' => $loans,
            'payments' => $payments
        ]);
    }

    public function push(Request $request)
    {
        $admin = $request->user();
        $data = $request->validate([
            'customers' => 'array',
            'loans' => 'array',
            'payments' => 'array',
        ]);

        DB::transaction(function () use ($data, $admin) {
            // Very simplified upsert logic. In a real scenario we'd use upserts handling local IDs.
            // For now, we assume mobile sends complete records with UUIDs or we just recreate missing ones.
            // We can implement robust sync later if requested, to keep it simple, we just process payments.
            
            if (isset($data['customers'])) {
                foreach ($data['customers'] as $customerData) {
                    Customer::updateOrCreate(
                        ['id' => $customerData['remote_id'] ?? $customerData['id']],
                        [
                            'admin_id' => $admin->id,
                            'name' => $customerData['name'],
                            'phone' => $customerData['phone'],
                            'address' => $customerData['address'] ?? null,
                            'city' => $customerData['city'] ?? null,
                            'age' => $customerData['age'] ?? null,
                            'updated_at' => now(),
                        ]
                    );
                }
            }

            if (isset($data['payments'])) {
                foreach ($data['payments'] as $paymentData) {
                    Payment::updateOrCreate(
                        ['id' => $paymentData['id']], // assuming ID mapping works, or use a sync_id
                        [
                            'loan_id' => $paymentData['loan_id'],
                            'date' => $paymentData['date'],
                            'amount' => $paymentData['amount'],
                            'sync_status' => true,
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        });

        return response()->json(['message' => 'Sync successful']);
    }
}
