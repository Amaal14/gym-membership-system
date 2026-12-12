<?php

namespace App\Http\Controllers;

use App\Models\RequestLog;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

// the page that each student opens on her laptop during the demo
class StatusController extends Controller
{
    public function index(Request $request)
    {
        $logs = RequestLog::latest('log_id')->take(30)->get();

        // the button on the page asks the Membership service for the member data
        $member = null;
        if ($request->has('member_id')) {
            $member = $this->askMembership($request->input('member_id'));
        }

        return view('status', compact('logs', 'member'));
    }

    // GET /api/members/{id} (or GET /api/members) on the Membership service
    private function askMembership($id)
    {
        $id = trim((string) $id);
        $url = rtrim(config('services.membership.url'), '/').'/api/members'.($id !== '' ? '/'.(int) $id : '');
        $start = microtime(true);

        try {
            $response = Http::withHeaders([
                'X-Service-Key' => config('services.key'),
                'Accept' => 'application/json',
            ])->timeout(5)->get($url);
        } catch (ConnectionException $e) {
            return [
                'url' => $url,
                'status' => null,
                'ms' => round((microtime(true) - $start) * 1000),
                'json' => 'No answer. Check that the Membership service is running and that MEMBERSHIP_SERVICE_URL in .env has its IP address.',
            ];
        }

        $data = $response->json();

        return [
            'url' => $url,
            'status' => $response->status(),
            'ms' => round((microtime(true) - $start) * 1000),
            'json' => $data === null
                ? $response->body()
                : json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ];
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
