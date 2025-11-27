<?php

namespace App\Helpers;

use App\Models\Notification;
use Illuminate\Support\Str;

class NotificationHelper
{
    /**
     * Generic bildirim oluşturma metodu
     * 
     * @param string $userToken Bildirimin gönderileceği kullanıcının token'ı
     * @param string $title Bildirim başlığı
     * @param string $content Bildirim içeriği
     * @param string $type Bildirim tipi (örn: 'comment.created', 'comment.approved')
     * @return Notification|null
     */
    public static function createNotification(
        string $userToken,
        string $title,
        string $content,
        string $type
    ): ?Notification {
        try {
            $notification = Notification::create([
                'notificationToken' => Str::uuid(),
                'userToken' => $userToken,
                'title' => $title,
                'content' => $content,
                'type' => $type,
                'status' => 0, // 0: Unread
            ]);

            return $notification;
        } catch (\Exception $e) {
            \Log::error('Bildirim oluşturulamadı: ' . $e->getMessage());
            return null;
        }
    }
}
