<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

// Call 4 in the report: this service asks the Membership Service for a member's data.
// We only save member_id in our own database, because the users belong to the Membership Service.
// GET {MEMBERSHIP_SERVICE_URL}/api/members/{id} with the shared X-Service-Key -> JSON (user_id, name, email, phone)
class MembershipApi
{
    // returns the request and the answer, so the status page can show both
    public static function member($id)
    {
        $url = rtrim(config('services.membership.url'), '/').'/api/members/'.$id;

        try {
            $response = Http::withHeaders(['X-Service-Key' => config('services.key')])
                ->acceptJson()
                ->timeout(3)
                ->get($url);

            // the answer also has the member's memberships, we only keep her own data
            $json = $response->json();
            if ($response->successful() && is_array($json)) {
                $json = Arr::only($json, ['user_id', 'name', 'email', 'phone']);
            }

            return ['id' => $id, 'url' => $url, 'status' => $response->status(), 'json' => $json];
        } catch (ConnectionException $e) {
            // no answer: wrong IP, the Membership laptop is off, or the firewall blocks PHP
            return ['id' => $id, 'url' => $url, 'status' => null, 'json' => null];
        }
    }
}
