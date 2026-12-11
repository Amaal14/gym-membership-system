<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

// REST API so other services or apps can read the members data
class MemberController extends Controller
{
    // GET /api/members
    public function index()
    {
        return User::where('role', 'member')
            ->with('memberships')
            ->orderBy('name')
            ->get(['user_id', 'name', 'email', 'phone']);
    }

    // GET /api/members/{id}
    public function show($id)
    {
        return User::where('role', 'member')->with('memberships')->findOrFail($id, ['user_id', 'name', 'email', 'phone']);
    }
}
