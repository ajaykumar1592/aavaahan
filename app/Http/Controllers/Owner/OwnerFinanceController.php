<?php

namespace App\Http\Controllers\Owner;

use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class OwnerFinanceController extends OwnerBaseController
{
  public function index()
  {
    // Logic to calculate earnings
    $expenses = 0;
    $totalEarnings = Payment::where('user_id', Auth::id())->where('status', 'successful')->sum('amount');

    return view('owner.finance.earnings', compact('totalEarnings'));
  }

  public function requestPayout(Request $request)
  {
    if ($request->isMethod('post')) {
      $request->validate(['amount' => 'required|numeric|min:100']);

      // PayoutRequest::create([...]);

      return back()->with('success', 'Payout requested.');
    }

    return view('owner.finance.payout_request');
  }

  public function payoutHistory()
  {
    $payouts = []; // PayoutRequest::where('user_id', Auth::id())->get();
    return view('owner.finance.payout_history', compact('payouts'));
  }

  public function taxDocuments()
  {
    return view('owner.finance.tax_documents');
  }

  public function updateBankDetails(Request $request)
  {
    if ($request->isMethod('post')) {
      $request->validate([
        'bank_name' => 'required|string',
        'account_number' => 'required|string',
        'ifsc_code' => 'required|string',
      ]);

      // Save details to UserProfile or BankAccount model

      return back()->with('success', 'Bank details updated.');
    }

    return view('owner.finance.bank_details');
  }
}
