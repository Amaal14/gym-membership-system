<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

// admin manages the trainers (they are saved in the users table with role = trainer)
class TrainerController extends Controller
{
    public function index()
    {
        $trainers = User::where('role', 'trainer')->orderBy('name')->get();

        return view('trainers.index', compact('trainers'));
    }

    public function create()
    {
        return view('trainers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|min:8',
        ]);

        $data['role'] = 'trainer';
        User::create($data);

        return redirect()->route('trainers.index')->with('success', __('Trainer added'));
    }

    public function edit($id)
    {
        $trainer = User::where('role', 'trainer')->findOrFail($id);

        return view('trainers.edit', compact('trainer'));
    }

    public function update(Request $request, $id)
    {
        $trainer = User::where('role', 'trainer')->findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,'.$id.',user_id',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|min:8',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $trainer->update($data);

        return redirect()->route('trainers.index')->with('success', __('Trainer updated'));
    }

    public function destroy($id)
    {
        User::where('role', 'trainer')->findOrFail($id)->delete();

        return redirect()->route('trainers.index')->with('success', __('Trainer deleted'));
    }
}
