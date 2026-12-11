<?php

namespace App\Http\Controllers;

use App\Models\RequestLog;

// the page that each student opens on her laptop during the demo
class StatusController extends Controller
{
    public function index()
    {
        $logs = RequestLog::latest('log_id')->take(30)->get();

        return view('status', compact('logs'));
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
