<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\Event;
use App\Models\User;

class NotificationService
{
    public static function notifyEOStaff(string $type, Event $event, string $pesan): void
    {
        $eoUsers = User::where('role', 'EO')->where('status_akun', 'Aktif')->get();

        foreach ($eoUsers as $eo) {
            AppNotification::create([
                'user_id'  => $eo->id,
                'type'     => $type,
                'id_event' => $event->id,
                'pesan'    => $pesan,
            ]);
        }
    }

    public static function notifyClient(string $type, Event $event, string $pesan): void
    {
        if (! $event->id_client) {
            return;
        }

        AppNotification::create([
            'user_id'  => $event->id_client,
            'type'     => $type,
            'id_event' => $event->id,
            'pesan'    => $pesan,
        ]);
    }

    public static function unreadCountFor(User $user): int
    {
        return AppNotification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();
    }
}
