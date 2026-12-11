<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkoutPlan;

class StatsController extends Controller
{
    // GET /api/stats  -> numbers for the dashboard
    public function index()
    {
        return [
            'total_plans' => WorkoutPlan::count(),
            'plans_this_month' => WorkoutPlan::whereDate('start_date', '>=', now()->startOfMonth())->count(),
            // how many plans each trainer created: [trainer_id => count]
            'plans_per_trainer' => WorkoutPlan::selectRaw('trainer_id, count(*) as total')
                ->groupBy('trainer_id')
                ->pluck('total', 'trainer_id'),
        ];
    }
}
