<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MockClickSignApiController extends Controller
{
    private static array $documents = [];
    private static array $signers = [];
    private static array $links = [];

    public function createDocument(Request $request)
    {
        $key = 'doc_' . Str::random(10);

        $document = [
            'key' => $key,
            'status' => 'running',
            'uploaded_at' => now()->toISOString(),
            'downloads' => [
                'original_file_url' => "http://localhost:8000/mock/download/{$key}"
            ],
        ];

        self::$documents[$key] = $document;

        return response()->json([
            'document' => $document
        ]);
    }

    public function createSigner(Request $request)
    {
        $key = 'signer_' . Str::random(10);

        $signer = [
            'key' => $key,
            'name' => $request->name,
            'email' => $request->email,
            'sign_as' => $request->sign_as,
        ];

        self::$signers[$key] = $signer;

        return response()->json([
            'signer' => $signer
        ]);
    }

    public function linkSignerToDocument(Request $request)
    {
        $requestSignatureKey = 'req_' . Str::random(10);

        $link = [
            'request_signature_key' => $requestSignatureKey,
            'document_key' => $request->list['document_key'],
            'signer_key' => $request->list['signer_key'],
        ];

        self::$links[] = $link;

        return response()->json([
            'list' => [
                'request_signature_key' => $requestSignatureKey
            ]
        ]);
    }

    public function notify(Request $request)
    {
        return response()->json([
            'status' => 'email_sent',
            'request_signature_key' => $request->request_signature_key
        ]);
    }

    public function notifyWhatsapp(Request $request)
    {
        return response()->json([
            'status' => 'whatsapp_sent',
            'request_signature_key' => $request->request_signature_key
        ]);
    }
}