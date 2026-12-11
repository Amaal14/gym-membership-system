<?php

namespace App\Http\Controllers;

use App\Models\ApiLog;
use App\Services\Api;

// For the demo: is every service reachable on its laptop, and which requests were sent to it
class MonitorController extends Controller
{
    public function index()
    {
        $services = [];
        foreach (['training', 'attendance', 'payments'] as $name) {
            $services[$name] = [
                'url' => config("services.$name.url"),
                'health' => Api::get($name, 'health'),
            ];
        }

        $logs = ApiLog::latest('log_id')->take(25)->get();

        return view('monitor.index', compact('services', 'logs'));
    }
}
