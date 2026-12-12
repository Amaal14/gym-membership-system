<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- the page reloads every 5 seconds to show new requests (not while it shows the Membership answer) --}}
    @unless ($member)
        <meta http-equiv="refresh" content="5">
    @endunless
    <title>{{ config('app.name') }}</title>
    <style>
        body { font-family: system-ui, Arial, sans-serif; margin: 0; background: #f4f6f9; color: #212529; }
        header { background: #212529; color: #fff; padding: 16px 24px; }
        header h1 { margin: 0; font-size: 22px; }
        main { padding: 16px 24px; display: grid; gap: 16px; grid-template-columns: 1fr 2fr; }
        section { background: #fff; border: 1px solid #dee2e6; border-radius: 6px; padding: 12px 16px; }
        h2 { font-size: 16px; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 6px; border-bottom: 1px solid #eee; }
        .ok { color: #146c2e; font-weight: bold; }
        .bad { color: #b02a37; font-weight: bold; }
        code { background: #f1f3f5; padding: 1px 4px; border-radius: 3px; }
        .wide { grid-column: 1 / -1; }
        form { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        input { padding: 6px 8px; border: 1px solid #ced4da; border-radius: 4px; width: 110px; }
        button { padding: 6px 12px; border: 0; border-radius: 4px; background: #0d6efd; color: #fff; cursor: pointer; }
        .result { margin-top: 12px; display: grid; gap: 4px; font-size: 14px; }
        pre { background: #f1f3f5; padding: 8px; border-radius: 4px; max-height: 260px; overflow: auto; margin: 0; font-size: 13px; }
    </style>
</head>
<body>
<header>
    <h1>{{ config('app.name') }} - Aryam Jeli</h1>
    <div>{{ __('Running on') }} <strong>{{ request()->getSchemeAndHttpHost() }}</strong> ({{ __('port') }} 8003)</div>
</header>
<main>
    <section>
        <h2>API endpoints</h2>
        <p>All endpoints need the header <code>X-Service-Key</code> (except health and wsdl).</p>
        <ul>
                <li><code>GET /api/payments</code></li>
                <li><code>GET /api/payments/{id}</code></li>
                <li><code>POST /api/payments</code></li>
                <li><code>PUT /api/payments/{id}</code></li>
                <li><code>DELETE /api/payments/{id}</code></li>
                <li><code>GET /api/reports</code></li>
                <li><code>POST /api/soap (SOAP, XML)</code></li>
                <li><code>GET /api/soap/wsdl</code></li>
                <li><code>GET /api/health</code></li>
        </ul>
    </section>
    <section>
        <h2>Last requests that reached this service</h2>
        <table>
            <thead><tr><th>Time</th><th>From IP</th><th>Method</th><th>Path</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('H:i:s') }}</td>
                        <td>{{ $log->ip }}</td>
                        <td>{{ $log->method }}</td>
                        <td><code>{{ $log->path }}</code></td>
                        <td class="{{ $log->status < 400 ? 'ok' : 'bad' }}">{{ $log->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No requests yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
    <section class="wide">
        <h2>Request to the Membership service</h2>
        <p>This service saves only the member's user_id. The button asks the Membership service for the member's data.</p>
        <form method="get" action="/">
            <label for="member_id">Member ID</label>
            <input type="number" id="member_id" name="member_id" min="1" value="{{ request('member_id') }}" placeholder="all">
            <button type="submit">Get member from Membership</button>
        </form>
        @if ($member)
            <div class="result">
                <div><strong>Request:</strong> <code>GET {{ $member['url'] }}</code></div>
                <div><strong>Header:</strong> <code>X-Service-Key</code></div>
                <div><strong>Status:</strong>
                    <span class="{{ $member['status'] && $member['status'] < 400 ? 'ok' : 'bad' }}">{{ $member['status'] ?? 'No answer' }}</span>
                    &nbsp; <strong>Time:</strong> {{ $member['ms'] }} ms
                </div>
                <div><strong>JSON answer:</strong></div>
                <pre>{{ $member['json'] }}</pre>
            </div>
        @endif
    </section>
</main>
</body>
</html>
