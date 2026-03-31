<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::where('admin_id', Auth::id())
            ->with(['loans' => function($q) {
                $q->orderBy('start_date', 'desc');
            }])
            ->orderBy('id', 'desc')->get();
        return response()->json($customers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'age' => 'nullable|integer',
        ]);

        $customer = Customer::create([
            'admin_id' => Auth::id(),
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? '',
            'address' => $validated['address'] ?? '',
            'city' => $validated['city'] ?? null,
            'age' => $validated['age'] ?? null,
        ]);

        return response()->json($customer, 201);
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
