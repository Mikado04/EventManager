<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Kkiapay\Kkiapay;

class KkiapayService
{

public static function verifyTransaction(string $transactionId): array
    {
        $kkiapay = new Kkiapay(
            config('services.kkiapay.public_key'),
            config('services.kkiapay.private_key'),
            config('services.kkiapay.secret'),
            config('services.kkiapay.sandbox', true)
        );

        $transaction = $kkiapay->verifyTransaction($transactionId);
        
        return (array) $transaction;
    }
//     public static function verifyTransaction(string $transactionId): array
// {
//     $apiKey = config('services.kkiapay.private_key');
//     $baseUrl = config('services.kkiapay.base_url');
    
//     // Essayons sans le /api/v1 au début
//     $url = "https://api-sandbox.kkiapay.me/api/v1/transactions/{$transactionId}";
    
//     Log::info('Calling KKiaPay API', [
//         'url' => $url,
//         'api_key' => substr($apiKey, 0, 10) . '...',
//     ]);
    
//     /** @var Response $response */
//     $response = Http::withHeaders([
//         'X-API-KEY' => $apiKey,
//         'Accept' => 'application/json',
//     ])->get($url);
    
//     Log::info('KKiaPay Response', [
//         'status' => $response->status(),
//         'body' => $response->body(),
//     ]);

//     if ($response->failed()) {
//         throw new \Exception('Kkiapay API error: ' . $response->body());
//     }
    
//     return $response->json();
// }
}

