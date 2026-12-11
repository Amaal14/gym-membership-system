<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MembershipController extends Controller
{
    // admin sees all, member sees only hers
    public function index()
    {
        $user = auth()->user();

        $memberships = Membership::with('user')->latest('start_date');

        if ($user->role == 'member') {
            $memberships->where('user_id', $user->user_id);
        }

        return view('memberships.index', ['memberships' => $memberships->get()]);
    }

    // admin only
    public function create()
    {
        $members = User::where('role', 'member')->orderBy('name')->get();

        return view('memberships.create', compact('members'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,user_id',
            'type' => 'required|in:monthly,quarterly,yearly',
            'start_date' => 'required|date',
        ]);

        // end date depends on the membership type
        $data['end_date'] = Carbon::parse($data['start_date'])->addMonths(Membership::$months[$data['type']]);
        $data['status'] = 'active';

        Membership::create($data);

        return redirect()->route('memberships.index')->with('success', __('Membership added'));
    }

    public function edit($id)
    {
        $membership = Membership::findOrFail($id);
        $members = User::where('role', 'member')->orderBy('name')->get();

        return view('memberships.edit', compact('membership', 'members'));
    }

    public function update(Request $request, $id)
    {
        $membership = Membership::findOrFail($id);

        $data = $request->validate([
            'user_id' => 'required|exists:users,user_id',
            'type' => 'required|in:monthly,quarterly,yearly',
            'start_date' => 'required|date',
            'status' => 'required|in:active,expired,cancelled',
        ]);

        // calculate the end date again in case the type or start date changed
        $data['end_date'] = Carbon::parse($data['start_date'])->addMonths(Membership::$months[$data['type']]);

        $membership->update($data);

        return redirect()->route('memberships.index')->with('success', __('Membership updated'));
    }

    public function destroy($id)
    {
        Membership::findOrFail($id)->delete();

        return redirect()->route('memberships.index')->with('success', __('Membership deleted'));
    }
}
