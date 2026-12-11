<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

// A small SOAP web service. The request and the answer are XML (not JSON like the REST API).
// Operation: GetMemberBalance(memberId) -> totalPaid, totalPending, paymentsCount, lastPaymentDate
class SoapController extends Controller
{
    const SOAP_NS = 'http://schemas.xmlsoap.org/soap/envelope/';
    const GYM_NS = 'http://gym.local/payments';

    // POST /api/soap
    public function handle(Request $request)
    {
        $xml = @simplexml_load_string($request->getContent());

        // note: use === false, because an XML with only namespaced children also counts as "false"
        if ($xml === false) {
            return $this->fault('Client', 'The request is not valid XML');
        }

        $body = $xml->children(self::SOAP_NS)->Body;
        $operation = $body ? $body->children(self::GYM_NS) : null;

        if (! $operation || $operation->getName() != 'GetMemberBalance') {
            return $this->fault('Client', 'Unknown operation');
        }

        // the value can be sent with the gym: prefix or without it
        $memberId = (int) ($operation->children(self::GYM_NS)->memberId ?? $operation->children()->memberId);
        $payments = Payment::where('member_id', $memberId);

        return $this->answer('GetMemberBalanceResponse', [
            'memberId' => $memberId,
            'totalPaid' => (clone $payments)->where('status', 'paid')->sum('amount'),
            'totalPending' => (clone $payments)->where('status', 'pending')->sum('amount'),
            'paymentsCount' => (clone $payments)->count(),
            'lastPaymentDate' => (clone $payments)->max('payment_date') ?? '',
        ]);
    }

    // GET /api/soap/wsdl -> describes the service (operations, inputs and outputs)
    public function wsdl()
    {
        $url = url('/api/soap');

        return response(view('soap.wsdl', compact('url'))->render(), 200, ['Content-Type' => 'text/xml']);
    }

    private function answer($name, $values)
    {
        $fields = '';
        foreach ($values as $key => $value) {
            $fields .= "<gym:$key>".e($value)."</gym:$key>";
        }

        return $this->envelope("<gym:$name>$fields</gym:$name>", 200);
    }

    private function fault($code, $message)
    {
        return $this->envelope('<soap:Fault><faultcode>soap:'.$code.'</faultcode><faultstring>'.e($message).'</faultstring></soap:Fault>', 500);
    }

    private function envelope($content, $status)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<soap:Envelope xmlns:soap="'.self::SOAP_NS.'" xmlns:gym="'.self::GYM_NS.'">'
            ."<soap:Body>$content</soap:Body></soap:Envelope>";

        return response($xml, $status, ['Content-Type' => 'text/xml; charset=utf-8']);
    }
}
