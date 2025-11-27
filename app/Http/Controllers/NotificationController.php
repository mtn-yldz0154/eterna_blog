<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Kullanıcının tüm bildirimlerini getir
     */
    public function getNotifications(Request $request)
    {
        try {
            $user = $request->user();
            $userToken = $user->userToken;

            $notifications = Notification::where('userToken', $userToken)
                ->where('status', '!=', 2) // Silinmiş bildirimleri getirme
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function($notification) {
                    return [
                        'notificationToken' => $notification->notificationToken,
                        'title' => $notification->title,
                        'content' => $notification->content,
                        'type' => $notification->type,
                        'status' => $notification->status,
                        'createdAt' => $notification->created_at,
                    ];
                })
                ->values()
                ->toArray();

            return ResponseHelper::successResponse($notifications, 'Bildirimler başarıyla getirildi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Bildirimler getirilemedi');
        }
    }

    /**
     * Okunmamış bildirim sayısını getir
     */
    public function getUnreadCount(Request $request)
    {
        try {
            $user = $request->user();
            $userToken = $user->userToken;

            $count = Notification::where('userToken', $userToken)
                ->where('status', 0) // 0: Unread
                ->count();

            return ResponseHelper::successResponse([
                'unreadCount' => $count,
            ], 'Okunmamış bildirim sayısı başarıyla getirildi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Okunmamış bildirim sayısı getirilemedi');
        }
    }

    /**
     * Bildirimi okundu olarak işaretle
     */
    public function markAsRead(Request $request, string $notificationToken)
    {
        try {
            $user = $request->user();
            $userToken = $user->userToken;

            $notification = Notification::where('notificationToken', $notificationToken)
                ->where('userToken', $userToken)
                ->first();

            if (!$notification) {
                return ResponseHelper::errorResponse('Bildirim bulunamadı', 404);
            }

            $notification->status = 1; // 1: Read
            $notification->save();

            return ResponseHelper::successResponse(null, 'Bildirim okundu olarak işaretlendi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Bildirim güncellenemedi');
        }
    }

    /**
     * Bildirimi sil
     */
    public function deleteNotification(Request $request, string $notificationToken)
    {
        try {
            $user = $request->user();
            $userToken = $user->userToken;

            $notification = Notification::where('notificationToken', $notificationToken)
                ->where('userToken', $userToken)
                ->first();

            if (!$notification) {
                return ResponseHelper::errorResponse('Bildirim bulunamadı', 404);
            }

            $notification->status = 2; // 2: Deleted
            $notification->save();

            return ResponseHelper::successResponse(null, 'Bildirim başarıyla silindi', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Bildirim silinemedi');
        }
    }
}
