<?php

namespace App\View\Composers;

use App\Models\Message;
use App\Services\NotificationService;
use Illuminate\View\View;

class AppNavbarComposer
{
    public function compose(View $view): void
    {
        $user = auth()->user();

        if (! $user) {
            $view->with([
                'unreadCount' => 0,
                'notificationCount' => 0,
            ]);

            return;
        }

        if ($user->isClient()) {
            $unreadCount = Message::whereHas('event', fn ($q) => $q->where('id_client', $user->id))
                ->where('id_pengirim', '!=', $user->id)
                ->whereNull('read_at')
                ->whereNull('deleted_at')
                ->count();
        } else {
            $unreadCount = Message::where('id_pengirim', '!=', $user->id)
                ->whereNull('read_at')
                ->whereNull('deleted_at')
                ->count();
        }

        $notificationCount = NotificationService::unreadCountFor($user);

        $view->with([
            'unreadCount' => $unreadCount,
            'notificationCount' => $notificationCount,
        ]);
    }
}
