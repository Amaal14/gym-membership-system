<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;

class StatsController extends Controller
{
    // GET /api/stats  -> numbers for the dashboard
    public function index()
    {
        // visits in each of the last 7 days
        $lastDays = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i)->toDateString();
            $lastDays[$day] = AttendanceRecord::whereDate('check_in', $day)->count();
        }

        return [
            'visits_today' => AttendanceRecord::whereDate('check_in', today())->count(),
            'inside_now' => AttendanceRecord::whereNull('check_out')->count(),
            'visits_this_week' => AttendanceRecord::whereDate('check_in', '>=', now()->subDays(6))->count(),
            'visits_last_7_days' => $lastDays,
        ];
    }
}
