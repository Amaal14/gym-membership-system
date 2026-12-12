<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\RequestLog;
use App\Services\MembershipApi;
use Illuminate\Http\Request;

// the page that each student opens on her laptop during the demo
class StatusController extends Controller
{
    public function index(Request $request)
    {
        $logs = RequestLog::latest('log_id')->take(30)->get();

        // call 4: ask the Membership Service for the members of the last visits.
        // It only runs when the student presses the button (?lookup=1),
        // so the page does not call the Membership Service every 5 seconds.
        $lookups = [];
        if ($request->boolean('lookup')) {
            $memberIds = AttendanceRecord::latest('attendance_id')->take(5)->pluck('member_id')->unique();
            foreach ($memberIds as $id) {
                $lookups[] = MembershipApi::member($id);
            }
        }

        return view('status', compact('logs', 'lookups'));
    }

    // GET /api/health -> used to check the network between the laptops
    public function health()
    {
        return [
            'service' => config('app.name'),
            'status' => 'ok',
            'time' => now()->toDateTimeString(),
        ];
    }
}
