<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Api;
use Illuminate\Http\Request;

// Pages for the Payments & Reports service
class PaymentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $filters = $user->role == 'member' ? ['member_id' => $user->user_id] : [];

        $payments = Api::get('payments', 'payments', $filters);
        $report = $user->role == 'admin' ? Api::get('payments', 'reports') : null;
        $names = User::pluck('name', 'user_id');

        return view('payments.index', compact('payments', 'report', 'names'));
    }

    // admin only
    public function create()
    {
        $members = User::where('role', 'member')->orderBy('name')->get();

        return view('payments.create', compact('members'));
    }

    public function store(Request $request)
    {
        $response = Api::post('payments', 'payments',
            $request->only('member_id', 'amount', 'payment_date', 'method', 'status'));

        if (! $response) {
            return back()->with('error', __('Payments service is not running'))->withInput();
        }
        if ($response->status() == 422) {
            return back()->withErrors($response->json('errors'))->withInput();
        }

        return redirect()->route('payments.index')->with('success', __('Payment saved'));
    }

    public function edit($id)
    {
        $payment = Api::get('payments', "payments/$id");

        if (! $payment) {
            abort(404);
        }

        $members = User::where('role', 'member')->orderBy('name')->get();

        return view('payments.edit', compact('payment', 'members'));
    }

    public function update(Request $request, $id)
    {
        $response = Api::put('payments', "payments/$id",
            $request->only('member_id', 'amount', 'payment_date', 'method', 'status'));

        if (! $response) {
            return back()->with('error', __('Payments service is not running'))->withInput();
        }
        if ($response->status() == 422) {
            return back()->withErrors($response->json('errors'))->withInput();
        }

        return redirect()->route('payments.index')->with('success', __('Payment updated'));
    }

    public function destroy($id)
    {
        $response = Api::delete('payments', "payments/$id");

        if (! $response || ! $response->successful()) {
            return back()->with('error', __('Could not delete the payment'));
        }

        return redirect()->route('payments.index')->with('success', __('Payment deleted'));
    }
}
