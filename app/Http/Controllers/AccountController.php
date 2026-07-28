<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        return response()->json(Account::with('customer')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'account_number' => 'required|string|unique:accounts,account_number',
            'account_type' => 'required|in:savings,checking',
            'balance' => 'nullable|numeric|min:0',
        ]);

        $account = Account::create($validated);

        return response()->json($account, 201);
    }

    public function show(Account $account)
    {
        return response()->json($account->load(['customer', 'transactions']));
    }

    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'account_type' => 'sometimes|in:savings,checking',
        ]);

        $account->update($validated);

        return response()->json($account);
    }

    public function destroy(Account $account)
    {
        $account->delete();
        return response()->json(['message' => 'Account deleted successfully']);
    }
}