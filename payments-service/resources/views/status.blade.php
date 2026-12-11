<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- the page reloads every 5 seconds to show new requests --}}
    <meta http-equiv="refresh" content="5">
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
</main>
</body>
</html>
