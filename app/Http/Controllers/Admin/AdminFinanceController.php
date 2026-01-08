<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Payment;

class AdminFinanceController extends AdminBaseController
{
  public function index(Request $request)
  {
    $query = Payment::with(['user', 'booking']);

    if ($request->has('status')) {
      $query->where('status', $request->status);
    }

    $transactions = $query->latest()->paginate(15);

    return view('admin.finance.transactions', compact('transactions'));
  }

  public function payouts()
  {
    // Placeholder for payouts logic, e.g. PayoutRequest model
    $payouts = [];
    return view('admin.finance.payouts', compact('payouts'));
  }

  public function processPayout(Request $request)
  {
    // Logic to process payout
    return back()->with('success', 'Payout processed.');
  }

  public function commission(Request $request)
  {
    if ($request->isMethod('post')) {
      // Save commission settings to DB or config
      // Setting::set('platform_commission', $request->commission);
      return back()->with('success', 'Commission settings updated.');
    }

    return view('admin.finance.commission');
  }

  public function reports()
  {
    // Generate financial reports
    // $revenueByMonth = Payment::successful()->selectRaw(...)->groupBy(...)->get();
    $reports = [];
    return view('admin.finance.reports', compact('reports'));
  }

  public function processRefund(Request $request, $id)
  {
    $payment = Payment::findOrFail($id);

    if ($payment->initiateRefund()) {
      return back()->with('success', 'Refund initiated.');
    }

    return back()->with('error', 'Refund failed.');
  }
}
