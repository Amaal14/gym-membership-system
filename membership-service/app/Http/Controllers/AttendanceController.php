<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Api;
use Illuminate\Http\Request;

// Pages for the Attendance service
class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $filters = $request->only('member_id', 'date');

        // a member only sees her own visits
        if ($user->role == 'member') {
            $filters = ['member_id' => $user->user_id];
        }

        $records = Api::get('attendance', 'attendance', $filters);
        $names = User::pluck('name', 'user_id');
        $members = User::where('role', 'member')->orderBy('name')->get();

        return view('attendance.index', compact('records', 'names', 'members'));
    }

    // admin: check in a member
    public function store(Request $request)
    {
        $response = Api::post('attendance', 'attendance', $request->only('member_id'));

        if (! $response) {
            return back()->with('error', __('Attendance service is not running'));
        }
        if ($response->status() == 422) {
            return back()->withErrors($response->json('errors'));
        }

        return back()->with('success', __('Check in saved'));
    }

    // admin: check out
    public function checkOut($id)
    {
        $response = Api::put('attendance', "attendance/$id/check-out");

        if (! $response || $response->failed()) {
            return back()->with('error', __('Could not save the check out'));
        }

        return back()->with('success', __('Check out saved'));
    }

    // admin: fix the times of a visit
    public function edit($id)
    {
        $record = Api::get('attendance', "attendance/$id");

        if (! $record) {
            abort(404);
        }

        $member = User::find($record['member_id']);

        return view('attendance.edit', compact('record', 'member'));
    }

    public function update(Request $request, $id)
    {
        $response = Api::put('attendance', "attendance/$id", $request->only('check_in', 'check_out'));

        if (! $response) {
            return back()->with('error', __('Attendance service is not running'))->withInput();
        }
        if ($response->status() == 422) {
            return back()->withErrors($response->json('errors'))->withInput();
        }

        return redirect()->route('attendance.index')->with('success', __('Visit updated'));
    }

    public function destroy($id)
    {
        $response = Api::delete('attendance', "attendance/$id");

        if (! $response || ! $response->successful()) {
            return back()->with('error', __('Could not delete the visit'));
        }

        return back()->with('success', __('Visit deleted'));
    }
}
