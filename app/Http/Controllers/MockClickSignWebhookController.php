<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MockClickSignWebhookController extends Controller
{
    public function sendSign(Request $request)
    {
        $payload = [
            'event' => [
                'name' => 'sign',
                'occurred_at' => now()->toISOString(),
                'data' => [
                    'signer' => [
                        'key' => $request->input('signer_key', 'signer_mock_123')
                    ]
                ]
            ],
            'document' => [
                'key' => $request->input('document_key', 'doc_mock_123'),
                'status' => 'running',
                'finished_at' => null
            ]
        ];

        return $this->dispatchWebhook($payload);
    }

    public function sendAutoClose(Request $request)
    {
        $payload = [
            'event' => [
                'name' => 'auto_close',
                'occurred_at' => now()->toISOString(),
                'data' => []
            ],
            'document' => [
                'key' => $request->input('document_key', 'doc_mock_123'),
                'status' => 'closed',
                'finished_at' => now()->toISOString()
            ]
        ];

        return $this->dispatchWebhook($payload);
    }

    private function dispatchWebhook(array $payload)
    {
        $url = env('CLICKSIGN_WEBHOOK_URL');
        $secret = env('CLICKSIGN_HMAC_SECRET');

        $body = json_encode($payload);

        $hash = hash_hmac('sha256', $body, $secret);
        $header = "sha256={$hash}";

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Content-Hmac' => $header,
        ])->withBody($body, 'application/json')->post($url);

        return response()->json([
            'sent_payload' => $payload,
            'hmac' => $header,
            'target_url' => $url,
            'response_status' => $response->status(),
            'response_body' => $response->json(),
        ]);
    }

    public function generateSignWebhookPayload(Request $request)
    {
        $payload = $request['payload'];

        $secret = env('CLICKSIGN_HMAC_SECRET');

        $body = json_encode($payload);

        $hash = hash_hmac('sha256', $body, $secret);
        $header = "sha256={$hash}";

        return response()->json([
            'sent_payload' => $payload,
            'hmac' => $header,
            'using secret' => $secret
        ]);
    }
}