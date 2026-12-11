<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\User;
use App\Services\Api;
use Illuminate\Http\Request;

// data for the 3rd party apps. Every answer only has the data that the user's role can see.
class GymController extends Controller
{
    // GET /api/v1/my/membership (member)
    public function membership(Request $request)
    {
        $membership = $request->user()->memberships()->latest('end_date')->first();

        return ['membership' => $membership];
    }

    // GET /api/v1/my/plans -> a member gets her plans, a trainer the plans she made, the admin all
    public function plans(Request $request)
    {
        return $this->fromService('training', 'workout-plans', $this->filterFor($request->user(), 'trainer_id'));
    }

    // GET /api/v1/my/visits
    public function visits(Request $request)
    {
        $user = $request->user();
        $filter = $user->role == 'member' ? ['member_id' => $user->user_id] : [];

        return $this->fromService('attendance', 'attendance', $filter);
    }

    // GET /api/v1/my/payments (member: hers, admin: all)
    public function payments(Request $request)
    {
        $user = $request->user();
        if ($user->role == 'trainer') {
            abort(403, 'Trainers cannot see payments');
        }
        $filter = $user->role == 'member' ? ['member_id' => $user->user_id] : [];

        return $this->fromService('payments', 'payments', $filter);
    }

    // GET /api/v1/stats (admin): the main numbers of the gym
    public function stats()
    {
        return [
            'members' => User::where('role', 'member')->count(),
            'trainers' => User::where('role', 'trainer')->count(),
            'active_memberships' => Membership::where('status', 'active')->count(),
            'training' => Api::get('training', 'stats'),
            'attendance' => Api::get('attendance', 'stats'),
            'payments' => Api::get('payments', 'reports'),
        ];
    }

    private function filterFor($user, $trainerField)
    {
        if ($user->role == 'member') {
            return ['member_id' => $user->user_id];
        }
        if ($user->role == 'trainer') {
            return [$trainerField => $user->user_id];
        }

        return [];
    }

    // gets the data from another service, 503 if it is not running
    private function fromService($service, $url, $filter)
    {
        $data = Api::get($service, $url, $filter);

        if ($data === null) {
            return response()->json(['message' => ucfirst($service).' service is not available'], 503);
        }

        return ['data' => $data];
    }
}
