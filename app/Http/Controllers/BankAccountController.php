<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Traits\MessageHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BankAccountController extends Controller
{
    use MessageHelper;
    /**
     * Get all bank accounts for the authenticated user
     */
    public function index()
    {
        $bankAccounts = Auth::user()->bankAccounts()->latest()->get();
        
        return response()->json($bankAccounts);
    }

    /**
     * Store a new bank account
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_name' => 'required|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'iban' => 'required|string|max:34|unique:bank_accounts,iban,NULL,id,user_id,' . Auth::id(),
            'swift_code' => 'nullable|string|max:11',
            'country_code' => 'required|string|size:2',
            'additional_info' => 'nullable|string|max:1000',
        ]);

        $bankAccount = Auth::user()->bankAccounts()->create($validated);

        return response()->json([
            'success' => true,
            'message' => $this->getMessage(Auth::user(), 'bankAccountAddedSuccessfully'),
            'data' => $bankAccount
        ], 201);
    }

    /**
     * Delete a bank account
     */
    public function destroy(BankAccount $bankAccount)
    {
        // Ensure the bank account belongs to the authenticated user
        if ($bankAccount->user_id !== Auth::id()) {
            return $this->jsonMessage(Auth::user(), 'unauthorized', [], 403, false);
        }

        $bankAccount->delete();

        return response()->json([
            'success' => true,
            'message' => $this->getMessage(Auth::user(), 'bankAccountDeletedSuccessfully')
        ]);
    }
}
