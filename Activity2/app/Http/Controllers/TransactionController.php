<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        return Transaction::with('account')->get();
    }

    public function show(Transaction $transaction)
    {
        return $transaction->load('account');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'type' => 'required|in:Deposit,Withdrawal',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ]);

        return Transaction::create($validated);
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'account_id' => 'sometimes|exists:accounts,id',
            'type' => 'sometimes|in:Deposit,Withdrawal',
            'amount' => 'sometimes|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ]);

        $transaction->update($validated);
        return $transaction;
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return response()->json(['message' => 'Transaction deleted']);
    }
}