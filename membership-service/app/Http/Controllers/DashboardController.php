<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\User;
use App\Services\Api;
use Illuminate\Support\Carbon;

// The home page: every role has her own dashboard
class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role == 'admin') {
            return $this->admin();
        }

        if ($user->role == 'trainer') {
            return $this->trainer($user);
        }

        return $this->member($user);
    }

    // admin: numbers from the 4 services
    private function admin()
    {
        // Membership service: our own database
        $membership = [
            'members' => User::where('role', 'member')->count(),
            'trainers' => User::where('role', 'trainer')->count(),
            'active' => Membership::where('status', 'active')->count(),
            'expired' => Membership::where('status', 'expired')->count(),
            'by_type' => Membership::selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type'),
        ];

        // memberships that end in the next 14 days
        $endingSoon = Membership::with('user')
            ->where('status', 'active')
            ->whereBetween('end_date', [today(), today()->addDays(14)])
            ->orderBy('end_date')
            ->get();

        // the other services: from their APIs (null if a service is not running)
        $training = Api::get('training', 'stats');
        $attendance = Api::get('attendance', 'stats');
        $payments = Api::get('payments', 'reports');
        $latestPayments = collect(Api::get('payments', 'payments') ?? [])->take(5);

        $names = User::pluck('name', 'user_id');

        return view('dashboard.admin', compact('membership', 'endingSoon', 'training', 'attendance',
            'payments', 'latestPayments', 'names'));
    }

    // trainer: her plans (Training service) and the gym today (Attendance service)
    private function trainer($user)
    {
        $plans = Api::get('training', 'workout-plans', ['trainer_id' => $user->user_id]);
        $attendance = Api::get('attendance', 'stats');

        $plansPerMonth = [];
        if ($plans !== null) {
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->startOfMonth()->subMonths($i)->format('Y-m');
                $plansPerMonth[$month] = collect($plans)->filter(fn ($p) => str_starts_with($p['start_date'], $month))->count();
            }
        }

        $names = User::pluck('name', 'user_id');

        return view('dashboard.trainer', compact('plans', 'attendance', 'plansPerMonth', 'names'));
    }

    // member: her membership, her plan, her visits and her payments
    private function member($user)
    {
        $membership = $user->memberships()->latest('end_date')->first();
        $daysLeft = $membership ? max(0, (int) today()->diffInDays($membership->end_date, false)) : 0;

        $plan = collect(Api::get('training', 'workout-plans', ['member_id' => $user->user_id]) ?? [])->first();
        $visits = Api::get('attendance', 'attendance', ['member_id' => $user->user_id]);

        // the balance comes from the Payments service through SOAP (XML)
        $balance = Api::soap('payments', 'GetMemberBalance', ['memberId' => $user->user_id]);

        // visits in each of the last 8 weeks
        $visitsPerWeek = [];
        if ($visits !== null) {
            for ($i = 7; $i >= 0; $i--) {
                $start = now()->startOfWeek()->subWeeks($i);
                $visitsPerWeek[$start->format('m-d')] = collect($visits)
                    ->filter(fn ($v) => Carbon::parse($v['check_in'])->between($start, $start->copy()->endOfWeek()))
                    ->count();
            }
        }

        $trainer = $plan ? User::find($plan['trainer_id']) : null;

        return view('dashboard.member', compact('membership', 'daysLeft', 'plan', 'trainer', 'visits', 'balance', 'visitsPerWeek'));
    }
}
