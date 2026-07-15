<?php

namespace App\Support;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public static function notify(User $user, string $type, string $title, string $message, ?string $link = null): void
    {
        Notification::create([
            'company_id' => $user->company_id,
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
        ]);
    }

    public static function notifyAllAdminsAndHR(int $companyId, string $type, string $title, string $message, ?string $link = null): void
    {
        User::where('company_id', $companyId)
            ->whereHas('roles', function ($q) {
                $q->whereIn('name', ['admin', 'hr_manager']);
            })
            ->get()
            ->each(function ($user) use ($type, $title, $message, $link) {
                self::notify($user, $type, $title, $message, $link);
            });
    }
}
