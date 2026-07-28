<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        return response()->json(Transaction::with('account')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'type' => 'required|in:deposit,withdrawal',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ]);

        $account = Account::findOrFail($validated['account_id']);

        if ($validated['type'] === 'withdrawal' && $account->balance < $validated['amount']) {
            return response()->json(['message' => 'Insufficient balance'], 422);
        }

        if ($validated['type'] === 'deposit') {
            $account->balance += $validated['amount'];
        } else {
            $account->balance -= $validated['amount'];
        }
        $account->save();

        $transaction = Transaction::create($validated);

        return response()->json($transaction, 201);
    }

    public function show(Transaction $transaction)
    {
        return response()->json($transaction->load('account'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'type' => 'sometimes|in:deposit,withdrawal',
            'amount' => 'sometimes|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ]);

        $account = $transaction->account;

        // Step 1: reverse the OLD transaction's effect on the balance
        if ($transaction->type === 'deposit') {
            $account->balance -= $transaction->amount;
        } else {
            $account->balance += $transaction->amount;
        }

        // Step 2: figure out the NEW values (use existing ones if not provided)
        $newType = $validated['type'] ?? $transaction->type;
        $newAmount = $validated['amount'] ?? $transaction->amount;

        // Step 3: check if withdrawal would now overdraw the account
        if ($newType === 'withdrawal' && $account->balance < $newAmount) {
            return response()->json(['message' => 'Insufficient balance for this update'], 422);
        }

        // Step 4: apply the NEW transaction's effect
        if ($newType === 'deposit') {
            $account->balance += $newAmount;
        } else {
            $account->balance -= $newAmount;
        }
        $account->save();

        // Step 5: save the updated transaction record
        $transaction->update($validated);

        return response()->json($transaction);
    }

    public function destroy(Transaction $transaction)
    {
        $account = $transaction->account;

        // Reverse this transaction's effect on the balance before deleting it
        if ($transaction->type === 'deposit') {
            $account->balance -= $transaction->amount;
        } else {
            $account->balance += $transaction->amount;
        }
        $account->save();

        $transaction->delete();

        return response()->json(['message' => 'Transaction deleted successfully']);
    }
}