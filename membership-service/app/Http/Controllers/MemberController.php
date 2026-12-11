<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // admin and trainer
    public function index()
    {
        $members = User::where('role', 'member')->with('memberships')->orderBy('name')->get();

        return view('members.index', compact('members'));
    }

    // admin only
    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|min:8',
        ]);

        $data['role'] = 'member';
        User::create($data);

        return redirect()->route('members.index')->with('success', __('Member added'));
    }

    public function edit($id)
    {
        $member = User::where('role', 'member')->findOrFail($id);

        return view('members.edit', compact('member'));
    }

    public function update(Request $request, $id)
    {
        $member = User::where('role', 'member')->findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,'.$id.',user_id',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|min:8',
        ]);

        // keep the old password if the field is empty
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $member->update($data);

        return redirect()->route('members.index')->with('success', __('Member updated'));
    }

    public function destroy($id)
    {
        $member = User::where('role', 'member')->findOrFail($id);

        // her memberships are deleted with her (foreign key with cascade).
        // her plans, visits and payments stay in the other services as history.
        $member->delete();

        return redirect()->route('members.index')->with('success', __('Member deleted'));
    }
}
