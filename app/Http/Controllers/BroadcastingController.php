<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\PersonalAccessToken;

class BroadcastingController extends Controller
{
    public function authenticate(Request $request)
    {
        // EN BAŞTA LOG - Her zaman çalışmalı
        // Dosyaya direkt yaz (log dosyasına kesin yazılsın)
        file_put_contents(
            storage_path('logs/broadcasting_debug.log'),
            date('Y-m-d H:i:s') . " - BROADCASTING AUTHENTICATE ÇAĞRILDI\n" .
            "Method: " . $request->method() . "\n" .
            "URL: " . $request->fullUrl() . "\n" .
            "Channel: " . $request->input('channel_name') . "\n" .
            "Authorization: " . $request->header('Authorization') . "\n\n",
            FILE_APPEND
        );

        \Log::info('=== BROADCASTING AUTHENTICATE ÇAĞRILDI ===', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'channel' => $request->input('channel_name'),
            'socket_id' => $request->input('socket_id'),
            'authorization_header' => $request->header('Authorization'),
        ]);

        try {
            // Manuel olarak token'ı kontrol et
            $authHeader = $request->header('Authorization');
            
            if (!$authHeader) {
                \Log::warning('Broadcasting authenticate: Authorization header bulunamadı');
                abort(403, 'Unauthorized - No Authorization header');
            }

            // Bearer token'ı çıkar
            $token = null;
            if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
                $token = $matches[1];
            }

            if (!$token) {
                \Log::warning('Broadcasting authenticate: Token bulunamadı', [
                    'auth_header' => $authHeader,
                ]);
                abort(403, 'Unauthorized - No token');
            }

            \Log::info('Broadcasting authenticate: Token bulundu', [
                'token_prefix' => substr($token, 0, 20) . '...',
            ]);

            // Sanctum ile user'ı bul
            $accessToken = PersonalAccessToken::findToken($token);
            
            if (!$accessToken) {
                \Log::warning('Broadcasting authenticate: AccessToken bulunamadı');
                abort(403, 'Unauthorized - Invalid token');
            }

            $user = $accessToken->tokenable;
            
            if (!$user) {
                \Log::warning('Broadcasting authenticate: User bulunamadı');
                abort(403, 'Unauthorized - User not found');
            }

            // Request'e user'ı set et
            $request->setUserResolver(function () use ($user) {
                return $user;
            });

            \Log::info('Broadcasting authenticate: User bulundu', [
                'user_id' => $user->id,
                'userToken' => $user->userToken,
                'channel' => $request->input('channel_name'),
            ]);

            return Broadcast::auth($request);
        } catch (\Exception $e) {
            \Log::error('Broadcasting authenticate: Exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }
}
