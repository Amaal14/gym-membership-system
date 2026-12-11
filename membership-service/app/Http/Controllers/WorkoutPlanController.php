<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Api;
use Illuminate\Http\Request;

// Pages for the Training service (data comes from its API)
class WorkoutPlanController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $filters = [];

        // a member sees her plans, a trainer sees the plans she made
        if ($user->role == 'member') {
            $filters['member_id'] = $user->user_id;
        } elseif ($user->role == 'trainer') {
            $filters['trainer_id'] = $user->user_id;
        }

        $plans = Api::get('training', 'workout-plans', $filters);
        $names = User::pluck('name', 'user_id');

        return view('workout-plans.index', compact('plans', 'names'));
    }

    public function show($id)
    {
        $plan = $this->findPlan($id);

        $member = User::find($plan['member_id']);
        $trainer = User::find($plan['trainer_id']);

        return view('workout-plans.show', compact('plan', 'member', 'trainer'));
    }

    // admin and trainer
    public function create()
    {
        $members = User::where('role', 'member')->orderBy('name')->get();
        $trainers = User::where('role', 'trainer')->orderBy('name')->get();

        return view('workout-plans.create', compact('members', 'trainers'));
    }

    public function store(Request $request)
    {
        $data = $request->only('member_id', 'trainer_id', 'title', 'goal', 'exercises', 'start_date');

        // a trainer always creates the plan with her own name
        if (auth()->user()->role == 'trainer') {
            $data['trainer_id'] = auth()->id();
        }

        $response = Api::post('training', 'workout-plans', $data);

        if (! $response) {
            return back()->with('error', __('Training service is not running'))->withInput();
        }
        if ($response->status() == 422) {
            return back()->withErrors($response->json('errors'))->withInput();
        }

        return redirect()->route('workout-plans.index')->with('success', __('Workout plan created'));
    }

    // admin and trainer
    public function edit($id)
    {
        $plan = $this->findPlan($id);
        $members = User::where('role', 'member')->orderBy('name')->get();
        $trainers = User::where('role', 'trainer')->orderBy('name')->get();

        return view('workout-plans.edit', compact('plan', 'members', 'trainers'));
    }

    public function update(Request $request, $id)
    {
        $plan = $this->findPlan($id);
        $data = $request->only('member_id', 'trainer_id', 'title', 'goal', 'exercises', 'start_date');

        // a trainer cannot move her plan to another trainer
        if (auth()->user()->role == 'trainer') {
            $data['trainer_id'] = $plan['trainer_id'];
        }

        $response = Api::put('training', "workout-plans/$id", $data);

        if (! $response) {
            return back()->with('error', __('Training service is not running'))->withInput();
        }
        if ($response->status() == 422) {
            return back()->withErrors($response->json('errors'))->withInput();
        }

        return redirect()->route('workout-plans.show', $id)->with('success', __('Workout plan updated'));
    }

    public function destroy($id)
    {
        $this->findPlan($id);

        $response = Api::delete('training', "workout-plans/$id");

        if (! $response || ! $response->successful()) {
            return back()->with('error', __('Could not delete the plan'));
        }

        return redirect()->route('workout-plans.index')->with('success', __('Workout plan deleted'));
    }

    // gets the plan from the Training service and checks that the user can open it
    private function findPlan($id)
    {
        $plan = Api::get('training', "workout-plans/$id");

        if (! $plan) {
            abort(404);
        }

        $user = auth()->user();

        // a member can only open her plan, a trainer only the plans she made
        if ($user->role == 'member' && $plan['member_id'] != $user->user_id) {
            abort(403);
        }
        if ($user->role == 'trainer' && $plan['trainer_id'] != $user->user_id) {
            abort(403);
        }

        return $plan;
    }
}
