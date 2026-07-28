<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        return Account::with('customer')->get();
    }

    public function show(Account $account)
    {
        return $account->load('customer', 'transactions');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'account_number' => 'required|string|unique:accounts,account_number',
            'account_type' => 'required|in:Savings,Checking',
            'balance' => 'nullable|numeric|min:0',
        ]);

        return Account::create($validated);
    }

    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'customer_id' => 'sometimes|exists:customers,id',
            'account_number' => 'sometimes|string|unique:accounts,account_number,' . $account->id,
            'account_type' => 'sometimes|in:Savings,Checking',
            'balance' => 'sometimes|numeric|min:0',
        ]);

        $account->update($validated);
        return $account;
    }

    public function destroy(Account $account)
    {
        $account->delete();
        return response()->json(['message' => 'Account deleted']);
    }
}
