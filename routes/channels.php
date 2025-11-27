<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;

Broadcast::channel('user.{userToken}', function ($user, $userToken) {
    // Her zaman log yaz (debug için) - EN BAŞTA
    \Log::info('=== CHANNEL AUTHORIZATION BAŞLADI ===', [
        'user_exists' => $user ? 'yes' : 'no',
        'requestedToken' => $userToken,
        'user_class' => $user ? get_class($user) : 'null',
        'timestamp' => now()->toDateTimeString(),
    ]);
    
    try {
        // Kullanıcı giriş yapmamışsa erişim yok
        if (!$user) {
            Log::warning('Channel authorization: Kullanıcı bulunamadı - auth:sanctum çalışmıyor olabilir');
            return false;
        }

        // User model'den userToken'ı al
        $userTokenValue = $user->userToken ?? null;
        
        Log::info('Channel authorization: User bilgileri', [
            'user_id' => $user->id ?? null,
            'user_class' => get_class($user),
            'userToken_from_model' => $userTokenValue,
            'requestedToken' => $userToken,
        ]);
        
        if (!$userTokenValue) {
            Log::warning('Channel authorization: userToken değeri bulunamadı', [
                'user_id' => $user->id ?? null,
                'user_class' => get_class($user),
                'user_attributes' => $user->getAttributes(),
            ]);
            return false;
        }

        // Debug için log
        $isAuthorized = (string) $userTokenValue === (string) $userToken;
        
        Log::info('Channel authorization kontrolü', [
            'userToken' => $userTokenValue,
            'requestedToken' => $userToken,
            'match' => $isAuthorized,
            'user_id' => $user->id ?? null,
            'token_types' => [
                'userToken_type' => gettype($userTokenValue),
                'requestedToken_type' => gettype($userToken),
            ],
        ]);
        
        // Kullanıcı kendi kanalına erişebilir
        return $isAuthorized;
    } catch (\Exception $e) {
        Log::error('Channel authorization hatası', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        return false;
    }
});

