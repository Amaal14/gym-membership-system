<?php

namespace App\Services;

use App\Models\ApiLog;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

// Small helper to call the other microservices.
// $service is training, attendance or payments (their urls are in config/services.php and .env).
// Every request is saved in the api_logs table, so we can show it on the API Monitor page.
class Api
{
    // returns the data as an array, or null if the service is not working
    public static function get($service, $url, $params = [])
    {
        $response = self::send('GET', $service, $url, $params);

        return $response && $response->successful() ? $response->json() : null;
    }

    // returns the full response (so we can read validation errors), or null if the service is down
    public static function post($service, $url, $data = [])
    {
        return self::send('POST', $service, $url, $data);
    }

    public static function put($service, $url, $data = [])
    {
        return self::send('PUT', $service, $url, $data);
    }

    public static function delete($service, $url)
    {
        return self::send('DELETE', $service, $url);
    }

    // calls a SOAP operation: sends an XML envelope and reads the XML answer.
    // returns the values of the answer as an array, or null
    public static function soap($service, $operation, $params = [])
    {
        $body = '';
        foreach ($params as $name => $value) {
            $body .= "<gym:$name>".e($value)."</gym:$name>";
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/" xmlns:gym="http://gym.local/payments">'
            ."<soap:Body><gym:$operation>$body</gym:$operation></soap:Body>"
            .'</soap:Envelope>';

        $url = config("services.$service.url").'/api/soap';
        $start = microtime(true);

        try {
            $response = Http::withHeaders([
                'X-Service-Key' => config('services.key'),
                'SOAPAction' => $operation,
            ])->withBody($xml, 'text/xml; charset=utf-8')->timeout(5)->post($url);
        } catch (ConnectionException $e) {
            self::log($service, 'SOAP', $url, $xml, null, $start);

            return null;
        }

        self::log($service, 'SOAP', $url, $xml, $response, $start);

        if (! $response->successful()) {
            return null;
        }

        // read the values inside <...Response> from the answer
        $answer = simplexml_load_string($response->body());
        $result = $answer->children('http://schemas.xmlsoap.org/soap/envelope/')->Body
            ->children('http://gym.local/payments')->{$operation.'Response'};

        return json_decode(json_encode($result), true);
    }

    private static function send($method, $service, $url, $data = [])
    {
        $fullUrl = config("services.$service.url").'/api/'.$url;
        $start = microtime(true);
        // the user's language is sent too, so the other service answers with messages in the same language
        $request = Http::withHeaders([
            'X-Service-Key' => config('services.key'),
            'Accept-Language' => app()->getLocale(),
        ])->acceptJson()->timeout(5);

        try {
            $response = match ($method) {
                'GET' => $request->get($fullUrl, $data),
                'POST' => $request->post($fullUrl, $data),
                'PUT' => $request->put($fullUrl, $data),
                'DELETE' => $request->delete($fullUrl),
            };
        } catch (ConnectionException $e) {
            $response = null;
        }

        if ($method == 'GET' && $data) {
            $fullUrl .= '?'.http_build_query($data);
        }
        self::log($service, $method, $fullUrl, $method == 'GET' ? null : json_encode($data), $response, $start);

        return $response;
    }

    private static function log($service, $method, $url, $requestBody, $response, $start)
    {
        ApiLog::create([
            'service' => $service,
            'method' => $method,
            'url' => $url,
            'status' => $response ? $response->status() : 0,
            'request_body' => $requestBody,
            'response_body' => $response ? mb_substr($response->body(), 0, 3000) : 'Connection failed',
            'duration_ms' => (int) ((microtime(true) - $start) * 1000),
        ]);
    }
}
