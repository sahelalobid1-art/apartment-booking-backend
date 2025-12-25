<?php

namespace App\Services;

// ============================================
// NotificationService - app/Services/NotificationService.php
// ============================================

use App\Models\Notification;
use App\Models\User;
use App\Models\Booking;

class NotificationService
{
    public function sendBookingNotification(User $user, Booking $booking, string $type)
    {
        $titles = [
            'new' => 'New Booking Request',
            'approved' => 'Booking Approved',
            'rejected' => 'Booking Rejected',
            'cancelled' => 'Booking Cancelled',
            'updated' => 'Booking Updated',
        ];

        $bodies = [
            'new' => 'You have a new booking request for ' . $booking->apartment->title,
            'approved' => 'Your booking for ' . $booking->apartment->title . ' has been approved',
            'rejected' => 'Your booking for ' . $booking->apartment->title . ' has been rejected',
            'cancelled' => 'Booking for ' . $booking->apartment->title . ' has been cancelled',
            'updated' => 'Booking for ' . $booking->apartment->title . ' has been updated',
        ];

        $notification = Notification::create([
            'user_id' => $user->id,
            'type' => 'booking_' . $type,
            'title' => $titles[$type] ?? 'Booking Update',
            'body' => $bodies[$type] ?? 'Your booking has been updated',
            'data' => [
                'booking_id' => $booking->id,
                'apartment_id' => $booking->apartment_id,
            ],
        ]);

        // Send push notification if FCM token exists
        if ($user->fcm_token) {
            $this->sendPushNotification($user->fcm_token, $notification->title, $notification->body, $notification->data);
        }

        return $notification;
    }

    private function sendPushNotification(string $token, string $title, string $body, array $data = [])
    {
        // Implement FCM push notification
        // This is a placeholder - implement using Firebase Cloud Messaging
        // Example using Google's FCM library:

        /*
        $firebaseMessaging = app('firebase.messaging');

        $message = CloudMessage::withTarget('token', $token)
            ->withNotification(Notification::create($title, $body))
            ->withData($data);

        $firebaseMessaging->send($message);
        */
    }

    public function sendMessageNotification(User $user, $message)
    {
        $notification = Notification::create([
            'user_id' => $user->id,
            'type' => 'new_message',
            'title' => 'New Message',
            'body' => 'You have a new message from ' . $message->sender->first_name,
            'data' => [
                'message_id' => $message->id,
                'sender_id' => $message->sender_id,
            ],
        ]);

        if ($user->fcm_token) {
            $this->sendPushNotification($user->fcm_token, $notification->title, $notification->body, $notification->data);
        }

        return $notification;
    }
}
