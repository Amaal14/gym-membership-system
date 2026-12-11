<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // GET /api/payments?member_id=5
    public function index(Request $request)
    {
        $payments = Payment::query();

        if ($request->filled('member_id')) {
            $payments->where('member_id', $request->member_id);
        }

        return $payments->latest('payment_date')->get();
    }

    // POST /api/payments
    public function store(Request $request)
    {
        return response()->json(Payment::create($this->validatePayment($request)), 201);
    }

    // GET /api/payments/{id}
    public function show(Payment $payment)
    {
        return $payment;
    }

    // PUT /api/payments/{id}  -> for example change the status from pending to paid
    public function update(Request $request, Payment $payment)
    {
        $payment->update($this->validatePayment($request));

        return $payment;
    }

    // DELETE /api/payments/{id}
    public function destroy(Payment $payment)
    {
        $payment->delete();

        return response()->noContent();
    }

    // only the method is saved (cash, card or transfer), never the card details
    private function validatePayment(Request $request)
    {
        return $request->validate([
            'member_id' => 'required|integer',
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'method' => 'required|in:cash,card,transfer',
            'status' => 'required|in:paid,pending',
        ]);
    }

    // GET /api/reports  -> revenue report for the admin (also used by the dashboard)
    public function report()
    {
        // paid amount in each of the last 6 months
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);
            $months[$month->format('Y-m')] = Payment::where('status', 'paid')
                ->whereYear('payment_date', $month->year)
                ->whereMonth('payment_date', $month->month)
                ->sum('amount');
        }

        return [
            'total_paid' => Payment::where('status', 'paid')->sum('amount'),
            'total_pending' => Payment::where('status', 'pending')->sum('amount'),
            'paid_this_month' => Payment::where('status', 'paid')
                ->whereDate('payment_date', '>=', now()->startOfMonth())
                ->sum('amount'),
            'payments_count' => Payment::count(),
            'paid_by_month' => $months,
        ];
    }
}
